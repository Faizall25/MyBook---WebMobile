<?php
// app/books.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function getAllBooks()
{
    global $pdo;
    $stmt = $pdo->query('SELECT * FROM books ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function getBookById($id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int)$id]);
    return $stmt->fetch();
}

function createBook($data, $file = null)
{
    global $pdo;

    $imageName = null;
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            throw new Exception('Invalid image format');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception('Image too large');
        }
        $imageName = randomFilename($file['name']);
        $dest = __DIR__ . '/../public/uploads/' . $imageName;
        move_uploaded_file($file['tmp_name'], $dest);
    }

    $sql = "INSERT INTO books (title, author, description, stock, image) VALUES (:title, :author, :description, :stock, :image)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':title' => clean($data['title']),
        ':author' => clean($data['author']),
        ':description' => clean($data['description'] ?? ''),
        ':stock' => (int)($data['stock'] ?? 0),
        ':image' => $imageName
    ]);
}

function updateBook($id, $data, $file = null)
{
    global $pdo;

    $book = getBookById($id);
    if (!$book) return false;

    $imageName = $book['image'];
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            throw new Exception('Invalid image format');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception('Image too large');
        }
        $imageName = randomFilename($file['name']);
        $dest = __DIR__ . '/../public/uploads/' . $imageName;
        move_uploaded_file($file['tmp_name'], $dest);
        // delete old if exists
        if ($book['image']) {
            @unlink(__DIR__ . '/../public/uploads/' . $book['image']);
        }
    }

    $sql = "UPDATE books SET title = :title, author = :author, description = :description, stock = :stock, image = :image, updated_at = NOW() WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':title' => clean($data['title']),
        ':author' => clean($data['author']),
        ':description' => clean($data['description'] ?? ''),
        ':stock' => (int)($data['stock'] ?? 0),
        ':image' => $imageName,
        ':id' => (int)$id
    ]);
}

function deleteBook($id)
{
    global $pdo;
    $book = getBookById($id);
    if (!$book) return false;

    if ($book['image']) {
        @unlink(__DIR__ . '/../public/uploads/' . $book['image']);
    }

    $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
    return $stmt->execute([':id' => (int)$id]);
}
