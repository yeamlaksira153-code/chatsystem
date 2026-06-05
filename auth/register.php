<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['user_name'] = trim($_POST['user_name'] ?? 'Guest');
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register |YOYO Chat</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body>
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand-block">
                <div class="brand-mark"><i class="fa-solid fa-user-plus"></i></div>
                <div>
                    <p class="eyebrow">Join now</p>
                    <h1>Create account</h1>
                </div>
            </div>
        </aside>
        <main class="content-area">
            <section class="hero-card">
                <div>
                    <p class="eyebrow">New account</p>
                    <h2>Register for the chat system</h2>
                    <p class="hero-copy" style="color: #6f5a5f;">Keep the same simple entry flow and move directly into the home page.</p>
                </div>
            </section>

            <section class="panel" style="background:#fff; color:#2d1419;">
                <form method="post" class="chat-window-panel" style="background:transparent; box-shadow:none; border:none; padding:0;">
                    <label class="panel-label" for="user_name" style="color:#6f5a5f; opacity:1;">Display name</label>
                    <input id="user_name" name="user_name" type="text" placeholder="Choose a display name" style="width:100%;height:54px;border-radius:16px;border:1px solid rgba(111,29,42,0.16);padding:0 16px;margin:10px 0 18px;">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-plus"></i><span>Register</span></button>
                    <a class="btn btn-secondary" href="login.php" style="margin-left:10px;"><i class="fa-solid fa-right-to-bracket"></i><span>Login instead</span></a>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
