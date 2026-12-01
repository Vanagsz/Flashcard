<?php
    session_start();
    if(!isset($_SESSION['user'])){
        header("location: login.php"); exit();
    }
    if(isset($_GET['logout'])){
        unset($_SESSION['user']);
        header("location: login.php"); exit();
    }   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlashDuel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="topbar">
        <img src="images/FlashCardd.png" alt="FlashDuel" class="logo">
        <div class="topbar-right">
            <img src="images/profile.png" alt="Your profile" class="profile-pic">
            <a href="?logout" class="btn">Logout</a>
        </div>
    </header>

    <main class="main">
        <section class="card hero">
            <h1>Welcome back!</h1>
            <p>Study smarter and challenge your friends with flashcards.</p>
        </section>

        <section class="card recents">
            <h2>Recent flashcards</h2>
            <div class="card-container"></div>
        </section>

        <section class="create-card">
            <button class="add-btn" onclick="window.location.href='create.php'" aria-label="Create a new project">+</button>
            <h3>Create a new project</h3>
            <p>Start by adding your first set of flashcards!</p>
        </section>
    </main>

</body>
</html>