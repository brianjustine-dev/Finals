<?php

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$show_cookie_notice = !isset($_COOKIE['accept_cookies']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept_cookies'])) {
    setcookie('accept_cookies', 'yes', time() + 36000, "/");
    $show_cookie_notice = false;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (!isset($_SESSION['watchlist'])) {
    $_SESSION['watchlist'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_watchlist'])) {
    $movie = $_POST['add_to_watchlist'];
    if (!in_array($movie, $_SESSION['watchlist'])) {
        $_SESSION['watchlist'][] = $movie;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flicks Cinema</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   
    <style>
.cookie-notice {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  background-color: #111;
  color: #f1f1f1;
  padding: 1rem 2rem;
  box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: space-between;
  align-items: center;
  z-index: 9999;
  font-family: 'Arial', sans-serif;
}

.cookie-notice p {
  margin: 0;
  font-size: 1rem;
}

.cookie-notice form {
  margin: 0;
}

.cookie-notice button {
  background-color: #e50914;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s ease;
}

.cookie-notice button:hover {
  background-color: #ff1e27;
}
</style>

</head>
<body>

<header>
    <nav>
        <div class="nav-left">
            <img src="flogo.png" alt="Flicks Cinema Logo" class="logo">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#rooms">Rooms</a></li>
                <li><a href="watchlist.php">Watchlist</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <div class="nav-right">
            <div class="hamburger" onclick="toggleDropdown()">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="dropdown" id="dropdownMenu">
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<main>
    <section class="intro" id="home">
        <h1>Welcome to Flicks Cinema</h1>
        <p>Rent a room and enjoy streaming services, games, and karaoke in a fun and vibrant environment!</p>
        <a href="#rooms" class="cta-button">Book Your Room</a>
    </section>

    <section class="rooms" id="rooms">
        <h2>Available Rooms</h2>
        <div class="room-item" onclick="showRoomInfo(1)">
            <img src="room1.jpg" alt="Room 1">
            <div class="room-info">
                <h3>Room 1</h3>
                <p>Rent our fully-equipped rooms for an unforgettable experience! (1–3 pax)</p>
            </div>
        </div>

        <div class="room-item" onclick="showRoomInfo(2)">
            <img src="room2.jpg" alt="Room 2">
            <div class="room-info">
                <h3>Room 2</h3>
                <p>Spacious rooms for fun with movies, karaoke, and games! (3–4 pax)</p>
            </div>
        </div>

        <div class="room-item" onclick="showRoomInfo(3)">
            <img src="room3.jpg" alt="Room 3">
            <div class="room-info">
                <h3>Room 3</h3>
                <p>Roomy spaces for an exciting experience! (6–7 pax)</p>
            </div>
        </div>
    </section>

    <section class="latest-movies" id="movies">
        <h2>Now Showing</h2>
        <div class="movie-gallery">
        <?php
            $movies = [
                ["title" => "TEST", "img" => "1st movie.jpg"],
                ["title" => "YOU", "img" => "2nd movie.jpg"],
                ["title" => "AD VITAM", "img" => "3rd movie.jpg"],
                ["title" => "FOXX (Back in Action)", "img" => "4th movie.jpg"],
                ["title" => "MELO MOVIE", "img" => "5th movie.jpg"],
                ["title" => "THE MOTHER", "img" => "6th movie.jpg"],
                ["title" => "HAVOC", "img" => "7th movie.webp"],
                ["title" => "ADOLESCENCE", "img" => "8th movie.jpg"],
                ["title" => "MEA CULPA", "img" => "9th movie.jpg"],
                ["title" => "BEAUTY IN BLACK", "img" => "10th movie.jpg"],
                ["title" => "JAANE JAAN", "img" => "11th movie.jpg"], 
                ["title" => "LOBOLA MAN", "img" => "12th movie.jpg"],
                ["title" => "FAMILY PACK", "img" => "13th movie.jpg"],
                ["title" => "CARRY-ON", "img" => "14th movie.jpg"],
                ["title" => "DAMSEL", "img" => "15th movie.jpg"],
                ["title" => "ATLAS", "img" => "16th movie.jpg"],
                ["title" => "INCOMING", "img" => "17th movie.jpg"],
                ["title" => "UNDER PARIS", "img" => "18th movie.jpg"],
            ];
            
            foreach ($movies as $movie) {
                echo '<div class="movie-item">';
                echo "<img src='{$movie['img']}' alt='{$movie['title']}'>";
                echo "<p>{$movie['title']}</p>";
                echo "<button class='add-watchlist' onclick='addToWatchlist(\"{$movie['title']}\", \"{$movie['img']}\")'>Add to Watchlist</button>";
                echo '</div>';
            }
            ?>
        </div>
    </section>

   
</main>

<div id="roomModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalRoomTitle">Room Info</h2>
        <form id="bookingForm">
            <input type="hidden" id="roomName" name="roomName">
            <div id="rateDetails"></div>

            <label for="userName">Name:</label>
            <input type="text" id="userName" name="userName" required>

            <label for="bookingDate">Date:</label>
            <input type="date" id="bookingDate" name="bookingDate" required>

            <label for="bookingTime">Available Time Slots:</label>
            <select id="bookingTime" name="bookingTime" required></select>

            <label for="serviceType">Service:</label>
            <select id="serviceType" name="serviceType" required>
                <option value="movie">Movie</option>
                <option value="karaoke">Karaoke</option>
                <option value="gaming">Gaming</option>
            </select>

            <button type="submit" class="cta-button" onclick="submitBooking()">Confirm Booking</button>
        </form>
    </div>
</div>


<footer id="contact">
    <p>Flicks Cinema | Address: La Purisima St. 2nd Floor</p>
    <div class="contact">
        <p>Phone: 0917 723 0890</p>
        <a href="https://www.facebook.com/search/top?q=flicks%20cinema" class="fa fa-facebook"></a>
    </div>
</footer>




<script>
    function toggleDropdown() {
        var dropdown = document.getElementById("dropdownMenu");
        dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
    }

    function addToWatchlist(title, image) {
        let watchlist = JSON.parse(localStorage.getItem("watchlist")) || [];
        if (!watchlist.some(item => item.title === title)) {
            watchlist.push({ title, image });
            localStorage.setItem("watchlist", JSON.stringify(watchlist));
            alert("Added to Watchlist!");
        } else {
            alert("Movie already in Watchlist!");
        }
    }
    
</script>



<script src="script.js"></script>
<?php if ($show_cookie_notice): ?>
  <div class="cookie-notice">
    <div class="cookie-wrapper">
      <h2 class="cookie-header">We Use Cookies</h2>
      <div class="cookie-body">
        <p>
          In addition to the cookies that are strictly necessary for the operation of this website, we use cookies and other tracking tools to remember your preference and propose additional services, to measure our website performance, to improve our understanding of your interests, and to send you cart notifications. Our partners use trackers to deliver personalized advertising based on your browsing habits and your profile, including by using profiling, or to allow you to share our content on your social networks.
        </p>
        <p>
        You can click on 'Accept all cookies' to consent to these uses. You may change your preferences or withdraw your consent on our website at any time.
        <p>
          For more information about these technologies and their use on this website.

        </p>
      </div>
      <div class="cookie-actions">
        <form method="post">
          <button type="submit" name="accept_cookies" class="cookie-btn accept-btn">
            Accept All Cookies
          </button>
        </form>
      </div>
    </div>
  </div>
<?php endif; ?>
</body>
</html>
