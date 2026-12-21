<?php
require_once __DIR__ . '/db.php';

$conn = databaseConnection();
$result = $conn->query('SELECT name, comment FROM comments ORDER BY id DESC');

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='comment'>";
        echo '<p><strong>' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') .
            ':</strong> ' . nl2br(htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8')) . '</p>';
        echo '</div>';
    }
} else {
    echo '<p>No comments yet. Be the first to comment!</p>';
}

$result->free();
$conn->close();
