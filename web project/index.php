<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
  header("Location: login.php");
  exit;
}
?>
<!-- নিচে তোমার index.html-এর সম্পূর্ণ কোড অপরিবর্তিত অবস্থায় বসাও -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
  <title>HOTEL CAMELLIA</title>
</head>

<body>

  <!-- Navigation Bar -->
  <nav>
    <div class="nav__bar">
      <div class="nav__header">
        <div class="logo nav__logo">
          <div>H</div>
          <span>HOTEL<br />CAMELLIA</span>
        </div>
        <div class="nav__menu__btn" id="menu-btn">
          <i class="ri-menu-line"></i>
        </div>
      </div>
      <ul class="nav__links">
  <li><a href="index.php">Home</a></li>
  <li><a href="index.php#about">About</a></li>
  <li><a href="rooms.php" class="active">Room</a></li>
  <li><a href="index.php#feature">Feature</a></li>
  <li><a href="index.php#menu">Menu</a></li>
  <li><a href="index.php#news">News</a></li>
</ul>
    </div>
  </nav>

  <!-- Header -->
  <header class="header" id="home">
    <div class="section__container header__container">
      <p class="section__subheader">ABOUT US</p>
      <h1>The Perfect<br />Hotel For You</h1>
      <button class="btn">Take A Tour</button>
    </div>
  </header>

  <!-- Booking -->
  <section class="booking">
    <div class="section__container booking__container">
      <form action="/">
        <div class="input__group">
          <label for="arrival">Arrival Date</label>
          <input type="text" placeholder="Your Arrival Date" />
        </div>
        <div class="input__group">
          <label for="departure">Departure Date</label>
          <input type="text" placeholder="Your Departure Date" />
        </div>
        <div class="input__group">
          <label for="guests">Guests</label>
          <input type="text" placeholder="No Of Guests" />
        </div>
        <button class="btn">Check Availability</button>
      </form>
    </div>
  </section>

  <main>
    <!-- About Section -->
    <section class="about" id="about">
      <div class="section__container about__container">
        <div class="about__grid">
          <div class="about__image">
            <img src="assets/about-1.jpg" alt="about" />
          </div>
          <div class="about__card">
            <span><i class="ri-user-line"></i></span>
            <h4>Strong Team</h4>
            <p>
              Unlocking Hospitality Excellence And Ensures Your Perfect Stay
            </p>
          </div>
          <div class="about__image">
            <img src="assets/about-2.jpg" alt="about" />
          </div>
          <div class="about__card">
            <span><i class="ri-calendar-check-line"></i></span>
            <h4>Luxury Room</h4>
            <p>Experience Unrivaled Luxury at Our Exquisite Luxury Rooms</p>
          </div>
        </div>
        <div class="about__content">
          <p class="section__subheader">ABOUT US</p>
          <h2 class="section__header">Discover Our Underground</h2>
          <p class="section__description">
            Welcome to a hidden realm of extraordinary accommodations where
            luxury, comfort, and adventure converge. Our underground hotels
            offer an unparalleled escape from the ordinary, inviting you to
            explore a subterranean world of wonders.
          </p>
          <button class="btn">Book Now</button>
        </div>
      </div>
    </section>

    <!-- Intro Section -->
    <section class="intro">
      <div class="section__container intro__container">
        <div class="intro__cotent">
          <p class="section__subheader">INTRO VIDEO</p>
          <h2 class="section__header">Meet With Our Luxury Place</h2>
          <p class="section__description">
            Whether you're seeking a cozy and exclusive hideaway or an immersive
            journey beneath the surface, Hotel Camellia promises to be an
            unforgettable stay.
          </p>
          <button class="btn">Book Now</button>
        </div>
        <div class="intro__video">
          <video src="assets/luxury.mp4" autoplay muted loop></video>
        </div>
      </div>
    </section>

    <!-- Feature Section -->
    <section class="section__container feature__container" id="feature">
      <p class="section__subheader">FACILITIES</p>
      <h2 class="section__header">Core Features</h2>
      <div class="feature__grid">
        <div class="feature__card">
          <span><i class="ri-thumb-up-line"></i></span>
          <h4>Have High Rating</h4>
          <p>We take pride in curating hotels with high ratings and positive reviews.</p>
        </div>
        <div class="feature__card">
          <span><i class="ri-time-line"></i></span>
          <h4>Quiet Hours</h4>
          <p>Peaceful atmosphere for a rejuvenating experience.</p>
        </div>
        <div class="feature__card">
          <span><i class="ri-map-pin-line"></i></span>
          <h4>Best Location</h4>
          <p>Prime locations close to major attractions and facilities.</p>
        </div>
        <div class="feature__card">
          <span><i class="ri-close-circle-line"></i></span>
          <h4>Free Cancellation</h4>
          <p>Flexibility to cancel bookings at no cost.</p>
        </div>
        <div class="feature__card">
          <span><i class="ri-wallet-line"></i></span>
          <h4>Payment Options</h4>
          <p>Multiple payment methods to suit your needs.</p>
        </div>
        <div class="feature__card">
          <span><i class="ri-coupon-line"></i></span>
          <h4>Special Offers</h4>
          <p>Exclusive discounts and deals for guests.</p>
        </div>
      </div>
    </section>

    <!-- Menu Section -->
    <section class="menu" id="menu">
      <div class="section__container menu__container">
        <div class="menu__header">
          <div>
            <p class="section__subheader">MENU</p>
            <h2 class="section__header">Our Food Menu</h2>
          </div>
          <div class="section__nav">
            <span><i class="ri-arrow-left-line"></i></span>
            <span><i class="ri-arrow-right-line"></i></span>
          </div>
        </div>
        <ul class="menu__items">
          <li>
            <img src="assets/menu-1.jpg" alt="menu" />
            <div class="menu__details">
              <h4>Eggs & Bacon</h4>
              <p>A delicious start to your day.</p>
            </div>
          </li>
          <li>
            <img src="assets/menu-2.jpg" alt="menu" />
            <div class="menu__details">
              <h4>Tea or Coffee</h4>
              <p>Classic beverages to refresh you.</p>
            </div>
          </li>
          <li>
            <img src="assets/menu-3.jpg" alt="menu" />
            <div class="menu__details">
              <h4>Chia Oatmeal</h4>
              <p>Nutritious breakfast choice.</p>
            </div>
          </li>
          <li>
            <img src="assets/menu-4.jpg" alt="menu" />
            <div class="menu__details">
              <h4>Fruit Parfait</h4>
              <p>Fresh fruits layered with yogurt.</p>
            </div>
          </li>
          <li>
            <img src="assets/menu-5.jpg" alt="menu" />
            <div class="menu__details">
              <h4>Marmalade Selection</h4>
              <p>Citrus preserves to accompany your meal.</p>
            </div>
          </li>
          <li>
            <img src="assets/menu-6.jpg" alt="menu" />
            <div class="menu__details">
              <h4>Cheese Plate</h4>
              <p>Selection of delicious cheeses.</p>
            </div>
          </li>
        </ul>
        <div class="menu__images">
          <img src="assets/menu-7.jpg" alt="menu" />
          <img src="assets/menu-8.jpg" alt="menu" />
          <img src="assets/menu-9.jpg" alt="menu" />
        </div>
        <ul class="menu__banner">
          <li>
            <span><i class="ri-file-text-line"></i></span>
            <h4>2k</h4>
            <p>Projects Completed</p>
          </li>
          <li>
            <span><i class="ri-user-line"></i></span>
            <h4>10K</h4>
            <p>Active Around World</p>
          </li>
          <li>
            <span><i class="ri-function-line"></i></span>
            <h4>2k</h4>
            <p>Categories Served</p>
          </li>
          <li>
            <span><i class="ri-lightbulb-flash-line"></i></span>
            <h4>20M</h4>
            <p>Ideas Raised Funds</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- News Section -->
    <section class="section__container news__container" id="news">
      <div class="news__header">
        <div>
          <p class="section__subheader">BLOG</p>
          <h2 class="section__header">News Feeds</h2>
        </div>
        <div class="section__nav">
          <span><i class="ri-arrow-left-line"></i></span>
          <span><i class="ri-arrow-right-line"></i></span>
        </div>
      </div>
      <div class="news__grid">
        <div class="news__card">
          <img src="assets/news-1.jpg" alt="news" />
          <div class="news__card__title">
            <p>10th May 2024</p>
            <p>By Munna</p>
          </div>
          <h4>Exploring Local Culinary Gems</h4>
          <p>Discover hidden food treasures near our hotel.</p>
        </div>
        <div class="news__card">
          <img src="assets/news-2.jpg" alt="news" />
          <div class="news__card__title">
            <p>11th May 2024</p>
            <p>By Munna</p>
          </div>
          <h4>Balancing Mind, Body, and Soul</h4>
          <p>Experience spa treatments and mindfulness sessions.</p>
        </div>
        <div class="news__card">
          <img src="assets/news-3.jpg" alt="news" />
          <div class="news__card__title">
            <p>17 th August 2025</p>
            <p>By Sajjad</p>
          </div>
          <h4>Outdoor Activities</h4>
          <p>Enjoy hiking, water sports, and nature adventures.</p>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="section__container footer__container">
      <div class="footer__col">
        <div class="logo footer__logo">
          <div>H</div>
          <span>HOTEL<br />CAMELLIA</span>
        </div>
        <p class="section__description">
          Discover luxury and comfort at Hotel Camellia. Enjoy exceptional service, elegant accommodations, and
          top-notch amenities for a memorable stay.
        </p>
        <ul class="footer__socials">
          <li><a href="#"><i class="ri-youtube-fill"></i></a></li>
          <li><a href="#"><i class="ri-instagram-line"></i></a></li>
          <li><a href="#"><i class="ri-facebook-fill"></i></a></li>
          <li><a href="#"><i class="ri-linkedin-fill"></i></a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>Services</h4>
        <div class="footer__links">
          <li><a href="#">Online Booking</a></li>
          <li><a href="#">Room Customization</a></li>
          <li><a href="#">Virtual Tours</a></li>
          <li><a href="#">Special Offers</a></li>
          <li><a href="#">Concierge Services</a></li>
          <li><a href="#">Customer Support</a></li>
        </div>
      </div>
      <div class="footer__col">
        <h4>Contact Us</h4>
        <div class="footer__links">
          <li><span><i class="ri-phone-fill"></i></span>
            <div><h5>Phone</h5><p>01757811428</p></div>
          </li>
          <li><span><i class="ri-record-mail-line"></i></span>
            <div><h5>Email</h5><p>info@hotelcamellia.com</p></div>
          </li>
          <li><span><i class="ri-map-pin-2-fill"></i></span>
            <div><h5>Location</h5><p>Dhaka</p></div>
          </li>
        </div>
      </div>
    </div>
    <div class="footer__bar">
      Copyright © 2025. All rights reserved.
    </div>
  </footer>

  <script src="script.js" defer></script>
</body>
</html>