<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
	'messages' => chat_messages(),
], JSON_UNESCAPED_SLASHES);
