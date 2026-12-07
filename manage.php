<?php
require_once __DIR__ . '/content_store.php';

function contact(): void
{
    header('Content-Type: application/json; charset=utf-8');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
        return;
    }

    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $topic = filter_var($_POST['topic'] ?? null, FILTER_VALIDATE_INT);
    $message = isset($_POST['message']) && is_string($_POST['message']) ? trim($_POST['message']) : '';

    if ($name === '' || strlen($name) > 150 || $topic === false || $topic < 1 || $topic > 5 || $message === '' || strlen($message) > 5000) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Please provide a name, topic, and message within the allowed limits.']);
        return;
    }

    try {
        $connection = app_db();

        $statement = $connection->prepare('INSERT INTO contact (name, topic, message) VALUES (?, ?, ?)');
        $statement->bind_param('sis', $name, $topic, $message);
        $statement->execute();
        $statement->close();
        $connection->close();

        echo json_encode(['success' => true]);
    } catch (mysqli_sql_exception $exception) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Unable to save your message right now.']);
    }
}

contact();