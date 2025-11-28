<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/media.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Saarthi</title>
</head>
<body>
    <?php
session_start();
?>
<header>
    <nav>
        <h2>Ai Trip Planner</h2>
        <ul>
            <li><a href="#">Discover</a></li>
            <li><a href="#">Community</a></li>
            <li><a href="#">Special Deals</a></li>
            <li><a href="#">About Us</a></li>
            <?php if (isset($_SESSION['username'])) { ?>
                <li><a href="profile.php"><?php echo $_SESSION['username']; ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php } else { ?>
                <li><a href="register.php">Register</a></li>
            <?php } ?>
        </ul>
        <i class="bi bi-three-dots"></i>
    </nav>
        <div class="content">
            <div class="cont-box">
                <h1>The right destination for you and your family</h1>
                <p>Creative taglines have the capability of capturing the attention of potential customers.</p>
                <button>Start your search</button>
            </div>
            <div class="trip-box">
            <form id="tripForm" action="process.php" method="POST">
    <div class="search-box">
        <div class="card">
            <h4>Location <i class="bi bi-caret-down-fill"></i></h4>
            <input type="text" id="locationInput" name="location" placeholder="Enter your destination" autocomplete="off" required>
            <div class="suggestions" id="suggestionsBox"></div>
        </div>
        <div class="card">
            <h4>Date <i class="bi bi-caret-down-fill"></i></h4>
            <input type="date" name="date" required>
        </div>
        <div class="card">
            <h4>Number of Days <i class="bi bi-caret-down-fill"></i></h4>
            <input type="number" name="days" placeholder="Enter number of days" required>
        </div>
        <div class="card">
            <h4>People <i class="bi bi-caret-down-fill"></i></h4>
            <input type="number" name="people" placeholder="How many people?" required>
        </div>
        <div class="card">
            <h4>Budget <i class="bi bi-caret-down-fill"></i></h4>
            <input type="number" name="budget" placeholder="Enter your budget" required>
        </div>

        <!-- Conditionally display the Explore button based on login -->
        <?php if (isset($_SESSION['username'])) { ?>
            <input type="submit" value="Explore now">
        <?php } else { ?>
            <button type="button" onclick="alert('Please login to explore trips. Redirecting...'); window.location.href='register.php';">
                Explore now
            </button>
        <?php } ?>
    </div>
</form>

                <div class="travel-box">
                    <h4>Countries to travel</h4>
                    <div class="cards">
                        <div class="card">
                            <h3>INDIA<img src="flag/in.png" alt=""></h3>
                            <img src="img/mumbai.avif" alt="">
                            <div class="btn-city">
                                <a href="#">Read now</a>
                                <h5>Mumbai Central<br><span>$460</span></h5>
                            </div>
                        </div>
                        <div class="card">
                            <h3>UNITED STATE<img src="flag/us.png" alt=""></h3>
                            <img src="img/newYork.jpg" alt="">
                            <div class="btn-city">
                                <a href="#">Read now</a>
                                <h5>New York<br><span>$870</span></h5>
                            </div>
                        </div>
                        <div class="card">
                            <h3>Russia<img src="flag/ru.png" alt=""></h3>
                            <img src="img/stpeter.jpg" alt="">
                            <div class="btn-city">
                                <a href="#">Read now</a>
                                <h5>St. Petersburg<br><span>$460</span></h5>
                            </div>
                        </div>
                        <div class="card">
                            <h3>SPAIN<img src="flag/es.png" alt=""></h3>
                            <img src="img/barcelona.jpg" alt="">
                            <div class="btn-city">
                                <a href="#">Read now</a>
                                <h5>Barcelona<br><span>$460</span></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="offers">
        <h1>Best tour package offer for you</h1>
        <p>Chose your next destination</p>
        <div class="cards">
            <div class="card">
                <h3>Lotus-Delhi</h3>
                <div class="img-text">
                    <img src="img/Lotus-Tmple-Photo-by-Arpan-Das.jpg" alt="">
                    <h4>Include: Air ticket, Hotel, Breakfast, Tour, Airport Transport</h4>
                </div>
                <div class="cont-box">
                    <div class="price">
                        <div class="heart-chat">
                            <i class="bi bi-heart-fill"><span>19568</span></i>
                            <i class="bi bi-chat-fill"><span>1456</span></i>
                        </div>
                        <div class="info-price">
                            <a href="">More Info</a>
                            <h4>$2648</h4>
                        </div>
                    </div>
                    <div class="days">5 Days <br> India</div>
                </div>
            </div>
            <div class="card">
                <h3>Burj Khalifa-DXB</h3>
                <div class="img-text">
                    <img src="img/burj.jpg" alt="">
                    <h4>Include: Air ticket, Hotel, Breakfast, Tour, Airport Transport</h4>
                </div>
                <div class="cont-box">
                    <div class="price">
                        <div class="heart-chat">
                            <i class="bi bi-heart-fill"><span>21567</span></i>
                            <i class="bi bi-chat-fill"><span>1985</span></i>
                        </div>
                        <div class="info-price">
                            <a href="">More Info</a>
                            <h4>$5478</h4>
                        </div>
                    </div>
                    <div class="days">5 Days <br> Dubai</div>
                </div>
            </div>
            <div class="card">
                <h3>Piramids-Egypt</h3>
                <div class="img-text">
                    <img src="img/egypt.avif" alt="">
                    <h4>Include: Air ticket, Hotel, Breakfast, Tour, Airport Transport</h4>
                </div>
                <div class="cont-box">
                    <div class="price">
                        <div class="heart-chat">
                            <i class="bi bi-heart-fill"><span>5864</span></i>
                            <i class="bi bi-chat-fill"><span>3256</span></i>
                        </div>
                        <div class="info-price">
                            <a href="">More Info</a>
                            <h4>$4572</h4>
                        </div>
                    </div>
                    <div class="days">8 Days <br> Egypt</div>
                </div>
            </div>
            <div class="card">
                <h3>Cloud Gate-Chicago</h3>
                <div class="img-text">
                    <img src="img/chicgo.jpg" alt="">
                    <h4>Include: Air ticket, Hotel, Breakfast, Tour, Airport Transport</h4>
                </div>
                <div class="cont-box">
                    <div class="price">
                        <div class="heart-chat">
                            <i class="bi bi-heart-fill"><span>5958</span></i>
                            <i class="bi bi-chat-fill"><span>4325</span></i>
                        </div>
                        <div class="info-price">
                            <a href="">More Info</a>
                            <h4>$6388</h4>
                        </div>
                    </div>
                    <div class="days">7 Days <br> US</div>
                </div>
            </div>
        </div>
    </div>

    <div class="destination">
        <div class="dest-box">
            <div class="text-box">
                <h4>Explore Our Destinations</h4>
                <p>Find your next adventure with our exclusive packages:</p>
                <ul>
                    <li>India</li>
                    <li>Dubai</li>
                    <li>USA</li>
                    <li>Russia</li>
                    <li>Brazil</li>
                    <li>Vietnam</li>
                </ul>
                <h6>Includes: Airfare, Hotel, Breakfast, Tours, Airport Transfers</h6>
                <button>More Info</button>
            </div>
            <div class="img-box">
                <img src="img/airplane.jpg" alt="Airplane flying over a sunset">
            </div>
        </div>
    </div>
    
    <footer>
        <div class="footer-container">
            <div class="subscribe-section">
                <h2>Subscribe & <br>Get Special Discounts</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Deleniti dolor ex dolorum, perferendis quidem id quod voluptatem maiores.</p>
                <div class="input-container">
                    <input type="email" placeholder="Enter your email" aria-label="Enter your email">
                    <button>Subscribe</button>
                </div>
            </div>
    
            <div class="stats-section">
                <ul>
                    <li>
                        <span class="stat-number">1823</span>
                        <h6>Years Serving the Travel Industry</h6>
                    </li>
                    <li>
                        <span class="stat-number">583</span>
                        <h6>Global Partnerships</h6>
                    </li>
                    <li>
                        <span class="stat-number">723</span>
                        <h6>Since 2024</h6>
                    </li>
                </ul>
            </div>
        </div>
    </footer>
    <script>
    // Wait until the DOM is fully loaded
    document.addEventListener("DOMContentLoaded", function () {
      const locationInput = document.getElementById("locationInput");
      const suggestionsBox = document.getElementById("suggestionsBox");

      locationInput.addEventListener("input", function () {
        const query = this.value.trim();

        // Hide suggestions if the query is too short
        if (query.length < 2) {
          suggestionsBox.style.display = "none";
          return;
        }

        // Build API URL and encode the query
        const apiUrl = `https://nominatim.openstreetmap.org/search?countrycodes=IN&format=json&q=${encodeURIComponent(query)}`;

        // Debug: log the API URL
        console.log("Fetching:", apiUrl);

        fetch(apiUrl, {
          headers: {
            "Accept": "application/json",
            // Adding a custom User-Agent header is not allowed by browsers,
            // but Nominatim should work with the default header from the browser.
          }
        })
          .then((response) => response.json())
          .then((data) => {
            suggestionsBox.innerHTML = "";
            if (data.length === 0) {
              suggestionsBox.style.display = "none";
              return;
            }

            data.forEach((place) => {
              const div = document.createElement("div");
              div.textContent = place.display_name;
              div.addEventListener("click", function () {
                locationInput.value = place.display_name;
                suggestionsBox.style.display = "none";
              });
              suggestionsBox.appendChild(div);
            });

            suggestionsBox.style.display = "block";
          })
          .catch((error) => {
            console.error("Error fetching data:", error);
          });
      });

      // Hide suggestions when clicking outside the search box
      document.addEventListener("click", function (e) {
        if (!document.querySelector(".search-box").contains(e.target)) {
          suggestionsBox.style.display = "none";
        }
      });
    });
  </script>
    <script src="js/script.js"></script>
    </script>
</body>
</html>















