<?php
require_once __DIR__ . '/db.php';

$isLoggedIn = isset($_SESSION['user_name']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : 'Guest';
$recentChats = chat_conversations();
$messages = chat_messages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOYO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-GbQ3X4V9m8t0tq0xY4eF8G3Hj6cY6R3mQ5Q0J1FfXlD+f6J0fKQwG4s8p5G8V6xG0x3P0G7Q0z4mP8Q8g6Q0vQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand-block">
                <div class="brand-mark">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <div>
                    <p class="eyebrow">YOYO</p>
                    <h1>YOYO Chat</h1>
                </div>
            </div>

            <div class="panel user-panel">
                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <p class="panel-label">Welcome</p>
                    <strong><?php echo htmlspecialchars($userName); ?></strong>
                    <span><?php echo $isLoggedIn ? 'Your secure chat space is ready.' : 'Sign in to continue.'; ?></span>
                </div>
            </div>

            <nav class="nav-links">
                <a href="index.php" class="nav-link active"><i class="fa-solid fa-house"></i><span>Home</span></a>
                <a href="auth/login.php" class="nav-link"><i class="fa-solid fa-right-to-bracket"></i><span>Login</span></a>
                <a href="auth/register.php" class="nav-link"><i class="fa-solid fa-user-plus"></i><span>Register</span></a>
                <a href="auth/logout.php" class="nav-link"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span></a>
            </nav>
        </aside>

        <main class="content-area">
            <section class="hero-card">
                <div>
                    <h2>YOYO</h2>
                </div>
                <div class="hero-actions">
                    <a href="auth/register.php" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i><span>Create account</span></a>
                    <a href="auth/login.php" class="btn btn-secondary"><i class="fa-solid fa-right-to-bracket"></i><span>Sign in</span></a>
                </div>
            </section>

            <section class="dashboard-grid">
                <div class="panel chat-list-panel">
                    <div class="panel-heading">
                        <div>
                            <p class="panel-label">Conversations</p>
                            <h3>Recent chats</h3>
                        </div>
                        <i class="fa-solid fa-sliders"></i>
                    </div>

                    <div class="chat-list">
                        <?php foreach ($recentChats as $chat): ?>
                            <article class="chat-item">
                                <div class="chat-avatar"><?php echo strtoupper(substr($chat['name'], 0, 1)); ?></div>
                                <div class="chat-body">
                                    <div class="chat-topline">
                                        <strong><?php echo htmlspecialchars($chat['name']); ?></strong>
                                        <span><?php echo htmlspecialchars($chat['time']); ?></span>
                                    </div>
                                    <p><?php echo htmlspecialchars($chat['message']); ?></p>
                                    <div class="chat-meta">
                                        <span><i class="fa-solid fa-circle"></i><?php echo htmlspecialchars($chat['status']); ?></span>
                                        <?php if ($chat['unread'] > 0): ?>
                                            <span class="badge"><?php echo (int) $chat['unread']; ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="panel chat-window-panel">
                    <div class="panel-heading">
                        <div>
                            <p class="panel-label">Chat window</p>
                            <h3>Team room</h3>
                        </div>
                        <div class="status-pill"><i class="fa-solid fa-shield-halved"></i><span>Secure</span></div>
                    </div>

                    <div class="messages" id="messages">
                        <?php foreach ($messages as $message): ?>
                            <div class="message <?php echo $message['mine'] ? 'mine' : 'theirs'; ?>">
                                <div class="message-head">
                                    <strong><?php echo htmlspecialchars($message['sender']); ?></strong>
                                    <span><?php echo htmlspecialchars($message['time']); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($message['body']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <form class="composer" action="send_message.php" method="post">
                        <button type="button" class="icon-btn" aria-label="Attach file"><i class="fa-solid fa-paperclip"></i></button>
                        <label class="composer-input-wrap" for="message">
                            <span class="sr-only">Message</span>
                            <input type="text" id="message" name="message" placeholder="Write your message" autocomplete="off">
                        </label>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Send</span>
                        </button>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script src="js/chat.js"></script>
</body>
</html>
