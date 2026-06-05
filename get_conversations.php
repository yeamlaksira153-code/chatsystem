<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
	'conversations' => chat_conversations(),
], JSON_UNESCAPED_SLASHES);
