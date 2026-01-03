<?php
function loginUser($username, $password)
{
    global $pdo;

    $sql = "SELECT * FROM users WHERE username = :username OR email = :username LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => clean($username)]);

    $user = $stmt->fetch();

    if (!$user) return false;

    if (password_verify($password, $user['password'])) {
        return $user;
    }

    return false;
}
