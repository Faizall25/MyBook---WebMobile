<?php
// app/helpers.php


function clean($string)
{
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}


function redirect($path = '')
{
    $url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    header('Location: ' . $url);
    exit;
}


function isPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}


function randomFilename($original)
{
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    return uniqid('', true) . '.' . $ext;
}
