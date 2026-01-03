<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/books.php';

requireLogin();
$id = $_GET['id'] ?? null;
if ($id) {
    deleteBook($id);
}
redirect('books/index.php');
