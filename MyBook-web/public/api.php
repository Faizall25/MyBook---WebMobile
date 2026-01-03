<?php
// public/api.php
require_once __DIR__ . '/../app/api_helpers.php'; // harus menyediakan: json_response(), get_bearer_token_from_header(), generate_token(), store_token(), revoke_token(), get_user_by_token()
require_once __DIR__ . '/../app/users.php';       // harus menyediakan user functions (findUserByUsernameOrEmail, registerUser, etc)
require_once __DIR__ . '/../app/books.php';       // harus menyediakan book CRUD functions

// Basic CORS for local testing - ubah/dibatasi sesuai produksi
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$route = $_GET['r'] ?? null;

// read raw JSON body helper
function get_json_body()
{
    $raw = file_get_contents('php://input');
    if (empty($raw)) return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

// Authentication helper: return user array or null
function auth_user_or_null()
{
    $token = get_bearer_token_from_header();
    if (!$token) return null;
    return get_user_by_token($token);
}

// ROUTING
try {
    // ---- AUTH: register ----
    if ($route === 'register' && $method === 'POST') {
        $input = get_json_body();
        // fallback to form POST fields (if sent via form-data)
        if (empty($input) && !empty($_POST)) $input = $_POST;

        $required = ['name', 'username', 'email', 'password'];
        foreach ($required as $r) {
            if (empty($input[$r])) json_response(['error' => "$r is required"], 422);
        }
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) json_response(['error' => 'Invalid email'], 422);
        if (strlen($input['password']) < 6) json_response(['error' => 'Password min 6 chars'], 422);

        // uniqueness check (username or email)
        $existing = findUserByUsernameOrEmail($input['username']);
        if ($existing) json_response(['error' => 'Username or email already exists'], 409);

        // call registerUser (some implementations return boolean). After insert, fetch user to return id.
        $ok = registerUser($input);
        if (!$ok) json_response(['error' => 'Registration failed'], 500);

        // get the created user (by username or email)
        $user = findUserByUsernameOrEmail($input['username']);
        if (!$user) json_response(['error' => 'User created but cannot fetch record'], 500);

        // hide password
        unset($user['password']);
        json_response(['message' => 'Registered', 'user' => $user], 201);
    }

    // ---- AUTH: login ----
    if ($route === 'login' && $method === 'POST') {
        $input = get_json_body();
        if (empty($input) && !empty($_POST)) $input = $_POST;

        $u = $input['username'] ?? '';
        $pw = $input['password'] ?? '';
        if (!$u || !$pw) json_response(['error' => 'username and password required'], 422);

        $user = findUserByUsernameOrEmail($u);
        if (!$user || !password_verify($pw, $user['password'])) {
            json_response(['error' => 'Invalid credentials'], 401);
        }

        // generate and persist token (api_helpers should implement)
        $token = generate_token();
        store_token($user['id'], $token);

        // prepare response without password
        unset($user['password']);
        json_response(['message' => 'ok', 'token' => $token, 'user' => $user]);
    }

    // ---- AUTH: logout ----
    if ($route === 'logout' && $method === 'POST') {
        $token = get_bearer_token_from_header();
        if (!$token) json_response(['error' => 'Missing token'], 401);
        revoke_token($token);
        json_response(['message' => 'Logged out']);
    }

    // ---- AUTH: me ----
    if ($route === 'me' && $method === 'GET') {
        $user = auth_user_or_null();
        if (!$user) json_response(['error' => 'Invalid token or not authenticated'], 401);
        unset($user['password']);
        json_response(['user' => $user]);
    }

    // -------------------- BOOKS CRUD (protected for mutating ops) --------------------

    // GET list
    if ($route === 'books.index' && $method === 'GET') {
        $rows = getAllBooks();
        json_response(['data' => $rows, 'total' => count($rows)]);
    }

    // GET show
    if ($route === 'books.show' && $method === 'GET') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id) json_response(['error' => 'Missing id'], 400);
        $book = getBookById($id);
        if (!$book) json_response(['error' => 'Not found'], 404);
        json_response(['data' => $book]);
    }

    // CREATE book (supports JSON or multipart/form-data)
    if ($route === 'books.create' && $method === 'POST') {
        // require auth
        $user = auth_user_or_null();
        if (!$user) json_response(['error' => 'Authentication required'], 401);

        // get data
        if (!empty($_POST) || !empty($_FILES)) {
            $data = $_POST;
            $file = $_FILES['image'] ?? null;
        } else {
            $data = get_json_body();
            $file = null;
        }

        // validation
        if (empty($data['title']) || empty($data['author'])) json_response(['error' => 'title and author required'], 422);

        $ok = createBook($data, $file);
        if ($ok) {
            json_response(['message' => 'Book created'], 201);
        } else {
            json_response(['error' => 'Create failed'], 500);
        }
    }

    // UPDATE book
    // accept: PUT with raw JSON, or POST multipart with ?r=books.update&id=...
    if ($route === 'books.update' && in_array($method, ['PUT', 'POST'])) {
        $user = auth_user_or_null();
        if (!$user) json_response(['error' => 'Authentication required'], 401);

        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id) json_response(['error' => 'Missing id'], 400);

        if ($method === 'POST' && (!empty($_FILES) || !empty($_POST))) {
            $data = $_POST;
            $file = $_FILES['image'] ?? null;
        } else {
            // PUT/JSON
            $data = get_json_body();
            $file = null;
        }

        $ok = updateBook($id, $data, $file);
        if ($ok) {
            json_response(['message' => 'Book updated']);
        } else {
            json_response(['error' => 'Update failed (maybe id not found)'], 404);
        }
    }

    // DELETE book
    if ($route === 'books.delete' && $method === 'DELETE') {
        $user = auth_user_or_null();
        if (!$user) json_response(['error' => 'Authentication required'], 401);

        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id) json_response(['error' => 'Missing id'], 400);

        $ok = deleteBook($id);
        if ($ok) {
            json_response(['message' => 'Book deleted']);
        } else {
            json_response(['error' => 'Delete failed (maybe id not found)'], 404);
        }
    }

    // fallback
    json_response(['error' => 'Route not found'], 404);
} catch (Exception $e) {
    json_response(['error' => $e->getMessage()], 500);
}
