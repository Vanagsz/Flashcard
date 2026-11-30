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
    <div class="container">
        <div class="topbar">
            <div class="top-bar-left">
                <img src="images/FlashCardd.png" alt="FlashCardd" class="logo">
            </div>
            <div class="top-bar-right">
                <img src="images/profile.png" alt="user-img" class="profile-pic">
                <a href="?logout">
                    Logout
                </a>
            </div>
        </div>
        <div class="main">
           <div class="Container1">
                <h1>Some bs description</h1>
           </div>
           <div class="recents">
                Recent flashcards
                <div class="card-container">
                </div>
           </div>
           <div class="create-card">
                <button onclick="window.location.href='create.php'">+</button>
                <h3>Create a new project</h3>
                <p>Start by adding your first set of flashcards!</p>
           </div>     
        </div>
    </div>
</body>
</html>