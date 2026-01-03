<?php
// app/users.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function registerUser($data)
{
    global $pdo;

    if (!isset($pdo)) {
        throw new \RuntimeException('Database connection not available ($pdo).');
    }

    $sql = "INSERT INTO users (name, username, email, password, phone, address, gender, university)
            VALUES (:name, :username, :email, :password, :phone, :address, :gender, :university)";

    $stmt = $pdo->prepare($sql);
    if (!$stmt) {
        throw new \RuntimeException('Prepare failed: ' . json_encode($pdo->errorInfo()));
    }

    $params = [
        'name'       => clean($data['name'] ?? ''),
        'username'   => clean($data['username'] ?? ''),
        'email'      => clean($data['email'] ?? ''),
        'password'   => password_hash($data['password'] ?? '', PASSWORD_DEFAULT),
        'phone'      => clean($data['phone'] ?? ''),
        'address'    => clean($data['address'] ?? ''),
        'gender'     => clean($data['gender'] ?? ''),
        'university' => clean($data['university'] ?? '')
    ];

    // execute with keys without colon — kompatibel dengan semua driver
    $ok = $stmt->execute($params);

    if (!$ok) {
        throw new \RuntimeException('Execute failed: ' . json_encode($stmt->errorInfo()));
    }

    return $ok;
}


function findUserByUsernameOrEmail($username)
{
    global $pdo;
    $sql = "SELECT * FROM users WHERE username = :u OR email = :e LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['u' => clean($username), 'e' => clean($username)]);
    return $stmt->fetch();
}


function getUserById($id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, name, username, email, phone, address, gender, university, created_at FROM users WHERE id = :id');
    $stmt->execute([':id' => (int)$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateUserProfile($id, $data)
{
    global $pdo;
    $sql = "UPDATE users SET name = :name, phone = :phone, address = :address, gender = :gender, university = :university, updated_at = NOW() WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':name' => clean($data['name']),
        ':phone' => clean($data['phone'] ?? ''),
        ':address' => clean($data['address'] ?? ''),
        ':gender' => clean($data['gender'] ?? null),
        ':university' => clean($data['university'] ?? ''),
        ':id' => (int)$id
    ]);
}
