
<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

$name = trim($_POST['name'] ?? '');
$comment = trim($_POST['comment'] ?? '');

if ($name === '' || $comment === '') {
    http_response_code(422);
    exit('Name and comment are required.');
}

if (mb_strlen($name) > 100) {
    http_response_code(422);
    exit('Name must be 100 characters or fewer.');
}

if (mb_strlen($comment) > 10000) {
    http_response_code(422);
    exit('Comment is too long.');
}

$conn = databaseConnection();
$stmt = $conn->prepare('INSERT INTO comments (name, comment) VALUES (?, ?)');
$stmt->bind_param('ss', $name, $comment);
$stmt->execute();
$stmt->close();
$conn->close();

header('Location: index.php');
exit();
