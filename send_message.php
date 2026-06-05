<?php
require_once __DIR__ . '/db.php';

$message = trim($_POST['message'] ?? '');
$sender = $_SESSION['user_name'] ?? 'You';

if ($message !== '') {
	chat_add_message($message, $sender);
}

header('Location: index.php');
exit;
