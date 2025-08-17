<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
  header("Location: login.php");
  exit;
}
?>
<!-- নিচে rooms.html-এর পূর্ণ html codes 그대로 বসাও -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hand Picked Rooms - Hotel Camellia</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

<nav>
  <div class="nav__bar">
    <div class="nav__header">
      <div class="logo nav__logo">
        <div>H</div>
        <span>HOTEL<br>CAMELLIA</span>
      </div>
      <div class="nav__menu__btn" id="menu-btn">
        <i class="ri-menu-line"></i>
      </div>
    <ul class="nav__links">
  <li><a href="index.php">Home</a></li>
  <li><a href="index.php#about">About</a></li>
  <li><a href="rooms.php" class="active">Room</a></li>
  <li><a href="index.php#feature">Feature</a></li>
  <li><a href="index.php#menu">Menu</a></li>
  <li><a href="index.php#news">News</a></li>
</ul>
    <div class="nav__btns">
      <a href="logout.php" class="nav__btn">Logout</a>
    </div>  
  </div>
</nav>

<!-- Rooms Section -->
<section class="room__container">
  <p class="section__subheader">ROOMS</p>
  <h2 class="section__header">Hand Picked Rooms in Bangladesh</h2>
  <div class="room__grid" id="rooms-list">
    <!-- JavaScript দিয়ে কার্ড আসবে -->
  </div>
</section>

<script src="script.js"></script>
</body>
</html>