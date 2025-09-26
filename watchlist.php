<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Watchlist | Flicks Cinema</title>
    <link rel="stylesheet" href="styles.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .movie-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }
        .movie-item {
            text-align: center;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 10px;
            background-color: #fff;
            width: 200px;
        }
        .movie-item img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }
        .remove-btn {
            margin-top: 10px;
            background-color: #e50914;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .remove-btn:hover {
            background-color: #c40812;
        }
        header, footer {
            padding: 20px;
        }
        footer {
            padding: 20px;
            background-color: #333;
            color: white;
            text-align: center;
            margin-top: auto;
        }
        
        body, html {
            height: 100%;
            margin: 0;
        }
        main {
            min-height: 80vh; 
            display: flex;
            flex-direction: column;
        }
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>

<header>
    <nav>
        <div class="nav-left">
            <img src="flogo.png" alt="Flicks Cinema Logo" class="logo">
            <ul>
                <li><a href="flicks.php#home">Home</a></li>
                <li><a href="flicks.php#rooms">Rooms</a></li>
                <li><a href="watchlist.php">Watchlist</a></li>
                <li><a href="flicks.php#contact">Contact</a></li>
                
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
    <section class="latest-movies">
        <h2>Your Watchlist</h2>
        <div class="movie-gallery" id="watchlistContainer"></div>
    </section>
</main>

<footer>
    <p>Flicks Cinema | Address: La Purisima St. 2nd Floor</p>
    <div class="contact">
        <p>Phone: 0917 723 0890</p>
        <a href="https://www.facebook.com/search/top?q=flicks%20cinema" class="fa fa-facebook"></a>
    </div>
</footer>

<script>
    const container = document.getElementById("watchlistContainer");
    let watchlist = JSON.parse(localStorage.getItem("watchlist")) || [];

    function renderWatchlist() {
        container.innerHTML = "";
        if (watchlist.length === 0) {
            container.innerHTML = "<p>Your watchlist is empty.</p>";
            return;
        }

        watchlist.forEach((movie, index) => {
            const div = document.createElement("div");
            div.className = "movie-item";
            div.innerHTML = `
                <img src="${movie.image}" alt="${movie.title}">
                <p>${movie.title}</p>
                <button class="remove-btn" onclick="removeFromWatchlist(${index})">Remove</button>
            `;
            container.appendChild(div);
        });
    }

    function removeFromWatchlist(index) {
        watchlist.splice(index, 1);
        localStorage.setItem("watchlist", JSON.stringify(watchlist));
        renderWatchlist();
    }

    function toggleDropdown() {
        const dropdown = document.getElementById("dropdownMenu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    renderWatchlist();
</script>

</body>
</html>
