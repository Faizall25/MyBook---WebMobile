<?php
// compute route BEFORE including helpers (so helpers can reference $route safely if they do)
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$route = $_GET['r'] ?? ltrim(str_replace('/api.php', '', $path), '/');

// then include helpers & domain logic
require_once __DIR__ . '/../app/api_helpers.php';
require_once __DIR__ . '/../app/users.php';
require_once __DIR__ . '/../app/books.php';

/**
 * JSON response helper
 */
function json_response($data, $status = 200)
{
    // pastikan belum ada output sebelumnya
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Generate random token
 */
function generate_token()
{
    return bin2hex(random_bytes(32));
}

/**
 * Store token to DB
 * Returns true on success, false on failure.
 */
function store_token($userId, $token)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO api_tokens (user_id, token, created_at) VALUES (:uid, :token, NOW())");
        return $stmt->execute([':uid' => (int)$userId, ':token' => $token]);
    } catch (PDOException $e) {
        // log error if you have logger, for now return false
        return false;
    }
}

/**
 * Revoke (delete) token
 */
function revoke_token($token)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM api_tokens WHERE token = :t");
        return $stmt->execute([':t' => $token]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get user row by token (assoc) or null
 */
function get_user_by_token($token)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT u.* FROM users u JOIN api_tokens t ON u.id = t.user_id WHERE t.token = :t LIMIT 1");
        $stmt->execute([':t' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Safely retrieve Bearer token from Authorization header.
 */
function get_bearer_token_from_header()
{
    // 1) common $_SERVER keys
    $candidates = [
        $_SERVER['HTTP_AUTHORIZATION'] ?? null,
        $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null,
        getenv('HTTP_AUTHORIZATION') ?: null,
        getenv('REDIRECT_HTTP_AUTHORIZATION') ?: null,
    ];

    // 2) try apache_request_headers if available (preserve case-insensitive)
    if (function_exists('apache_request_headers')) {
        $arh = apache_request_headers();
        if ($arh !== false) {
            foreach ($arh as $k => $v) {
                if (strtolower($k) === 'authorization') {
                    $candidates[] = $v;
                }
            }
        }
    }

    // 3) try getallheaders fallback
    if (function_exists('getallheaders')) {
        $h = getallheaders();
        if (is_array($h)) {
            foreach ($h as $k => $v) {
                if (strtolower($k) === 'authorization') {
                    $candidates[] = $v;
                }
            }
        }
    }

    // check candidates for Bearer token
    foreach ($candidates as $h) {
        if (!$h) continue;
        if (preg_match('/Bearer\s+(\S+)/i', trim($h), $m)) {
            return $m[1];
        }
    }

    return null;
}


/**
 * Enforce auth and return user or respond 401
 */
function require_auth()
{
    $token = get_bearer_token_from_header();
    if (!$token) {
        json_response(['error' => 'Missing token'], 401);
    }
    $user = get_user_by_token($token);
    if (!$user) {
        json_response(['error' => 'Invalid token'], 401);
    }
    return $user;
}

// ---- add after your existing auth routes in public/api.php ----

/**
 * BOOKS API
 * - GET  ?r=books                -> list books (public)
 * - GET  ?r=books&id=1           -> detail book (public)
 * - POST ?r=books.create         -> create book (multipart/form-data) -> requires token
 * - POST ?r=books.update&id=1    -> update book (multipart/form-data) -> requires token
 * - POST ?r=books.delete&id=1    -> delete book -> requires token
 *
 * NOTE: create/update expect form-data fields: title, author, stock, description and optional file 'image'.
 */

if ($route === 'books' && $method === 'GET') {
    // list or single
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    if ($id) {
        $book = getBookById($id);
        if (!$book) json_response(['error' => 'Not found'], 404);
        json_response(['book' => $book]);
    } else {
        $all = getAllBooks();
        json_response(['data' => $all]);
    }
}

// handle create book multipart (form-data)
if ($route === 'books.create' && $method === 'POST') {
    // auth
    $token = get_bearer_token_from_header();
    if (!$token) json_response(['error' => 'Missing token'], 401);
    $user = get_user_by_token($token);
    if (!$user) json_response(['error' => 'Invalid token'], 401);

    // Accept both JSON and form-data; if JSON then $input already set above
    $data = $_POST ?: $input; // if form-data, data in $_POST
    $file = $_FILES['image'] ?? null;

    // basic validation
    if (empty($data['title']) || empty($data['author'])) {
        json_response(['error' => 'title and author required'], 422);
    }

    try {
        $ok = createBook($data, $file);
        if ($ok) {
            json_response(['message' => 'Book created']);
        } else {
            json_response(['error' => 'Create failed'], 500);
        }
    } catch (Exception $e) {
        json_response(['error' => $e->getMessage()], 500);
    }
}


/* Update book (form-data OR json); using POST ?r=books.update&id={id} */
if ($route === 'books.update' && $method === 'POST') {
    $user = require_auth();
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    if (!$id) json_response(['error' => 'id required'], 422);
    $book = getBookById($id);
    if (!$book) json_response(['error' => 'Not found'], 404);

    $isJson = strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false;
    if ($isJson) {
        $payload = $input;
        $file = null;
    } else {
        $payload = $_POST;
        $file = $_FILES['image'] ?? null;
    }

    try {
        $ok = updateBook($id, $payload, $file);
        if ($ok) json_response(['message' => 'Updated']);
        else json_response(['error' => 'Update failed'], 500);
    } catch (Exception $e) {
        json_response(['error' => $e->getMessage()], 500);
    }
}

/* Delete book (POST) */
if ($route === 'books.delete' && $method === 'POST') {
    $user = require_auth();
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    if (!$id) json_response(['error' => 'id required'], 422);
    try {
        $ok = deleteBook($id);
        if ($ok) json_response(['message' => 'Deleted']);
        else json_response(['error' => 'Delete failed or not found'], 404);
    } catch (Exception $e) {
        json_response(['error' => $e->getMessage()], 500);
    }
}
