<?php
// app/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// lalu kode auth, mis. helper function loginAfterAuth(), isAuthenticated(), dll.



function requireLogin()
{
    if (!isset($_SESSION['user'])) {
        redirect('login.php');
    }
}


function loginAfterAuth($user)
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'name' => $user['name']
    ];
}


function logout()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}
