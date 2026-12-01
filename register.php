<?php
require("register.class.php");

if (isset($_POST['submit'])) {
    $user = new RegisterUser($_POST['username'], $_POST['password']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up | FlashDuel</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="container">
        <form class="login-container" method="post" autocomplete="off">

            <div class="info">
                <img src="images/FlashCardd.png" alt="FlashDuel" class="logo">
                <div class="desc">
                    <h3>Create your account</h3>
                    <p>Start building flashcards and challenge your friends.</p>
                </div>
            </div>

            <div class="forms">
                <label for="username" class="label">Username</label>
                <div class="icons">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"></path>
                    </svg>
                    <input type="text" id="username" name="username" class="input" placeholder="Choose a unique username" required>
                </div>

                <label for="password" class="label">Password</label>
                <div class="icons">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"></rect>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                    </svg>
                    <input type="password" id="password" name="password" class="input" placeholder="Choose a password" required>
                </div>
            </div>

            <div class="submit">
                <button type="submit" name="submit" class="btn-design">Sign up</button>
                <p>Already have an account? <a href="login.php" class="log-in-btn">Log in</a></p>
            </div>

            <p class="error"><?php echo $user->error ?? ''; ?></p>
            <p class="success"><?php echo $user->success ?? ''; ?></p>

        </form>
    </div>
</body>
</html>