<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}

function chat_default_conversations(): array
{
	return [
		[
			'name' => 'Ava Martin',
			'status' => 'Online',
			'message' => 'Sent a project update and a file preview.',
			'time' => '2m ago',
			'unread' => 2,
		],
		[
			'name' => 'Noah Brown',
			'status' => 'Away',
			'message' => 'Asked about the meeting schedule.',
			'time' => '18m ago',
			'unread' => 0,
		],
		[
			'name' => 'Support Team',
			'status' => 'Active',
			'message' => 'Confirmed your account settings.',
			'time' => '1h ago',
			'unread' => 4,
		],
	];
}

function chat_default_messages(): array
{
	return [
		[
			'sender' => 'Ava Martin',
			'time' => '10:12',
			'body' => 'I shared the latest notes in the shared workspace.',
			'mine' => false,
		],
		[
			'sender' => 'You',
			'time' => '10:14',
			'body' => 'I checked them. The layout looks clean and ready.',
			'mine' => true,
		],
		[
			'sender' => 'Ava Martin',
			'time' => '10:16',
			'body' => 'Great. Let us keep the same color system across the app.',
			'mine' => false,
		],
	];
}

function chat_messages(): array
{
	if (!isset($_SESSION['chat_messages']) || !is_array($_SESSION['chat_messages'])) {
		$_SESSION['chat_messages'] = chat_default_messages();
	}

	return $_SESSION['chat_messages'];
}

function chat_conversations(): array
{
	if (!isset($_SESSION['chat_conversations']) || !is_array($_SESSION['chat_conversations'])) {
		$_SESSION['chat_conversations'] = chat_default_conversations();
	}

	return $_SESSION['chat_conversations'];
}

function chat_add_message(string $body, ?string $sender = null): void
{
	$body = trim($body);

	if ($body === '') {
		return;
	}

	if (!isset($_SESSION['chat_messages']) || !is_array($_SESSION['chat_messages'])) {
		$_SESSION['chat_messages'] = chat_default_messages();
	}

	$senderName = $sender !== null && trim($sender) !== '' ? trim($sender) : 'You';

	$_SESSION['chat_messages'][] = [
		'sender' => $senderName,
		'time' => date('H:i'),
		'body' => $body,
		'mine' => true,
	];
}
