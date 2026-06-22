<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Packages | GlobeTrek Adventures</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap"
        rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

<!-- Packages Hero -->
<section class="packages-hero">

    <div class="hero-overlay"></div>

    <div class="container packages-hero-content">

        <h1>Explore Travel Packages</h1>

        <p>
             Explore premium destinations and unforgettable adventures worldwide.
        </p>

    </div>

    <!-- SEARCH BOX INSIDE HERO -->

    <div class="package-search-wrapper">

        <div class="container site-container">

            <div class="package-search-box">

                <div class="row g-3 align-items-center">

                    <div class="col-md-6">
                        <input type="text"
                               class="form-control"
                               placeholder="Search Destination">
                    </div>

                    <div class="col-md-4">
                        <select class="form-select">
                            <option selected>Category</option>
                            <option>Beach</option>
                            <option>Mountain</option>
                            <option>Luxury</option>
                            <option>Adventure</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="search-btn">
                            Search
                        </button>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="poster-packages">

    <!-- Paris -->
    <a href="package-details.php?destination=paris" class="poster-card paris-card">
    <div class="card-overlay"></div>
  
    <div class="poster-header">
            <h2>PARIS</h2>
            <p>City of Lights</p>
        </div>

        <img src="images/packages-paris.jpg" alt="Paris">
    </a>

    <!-- Sydney -->
    <a href="package-details.php?destination=sydney" class="poster-card sydney-card">
    <div class="card-overlay"></div>
   
    <div class="poster-header">
            <h2>SYDNEY</h2>
            <p>Adventure & Beaches</p>
        </div>

        <img src="images/packages-sydney.jpg" alt="Sydney">
    </a>

    <!-- Italy -->
    <a href="package-details.php?destination=tokyo" class="poster-card tokyo-card">
    <div class="card-overlay"></div>

    <div class="poster-header">
            <h2>Italy</h2>
            <p>Coastal Village Harbor</p>
        </div>

        <img src="images/japan.jpg" alt="Tokyo">
    </a>

</section>

    <!-- Packages -->
    <section class="packages-section">

         <div class="container site-container">

            <div class="packages-grid">

                <!-- Card 1 -->

                <div class="package-card">

                    <img src="images/maldives.jpg" alt="Maldives">

                    <div class="package-content">

                        <span class="package-tag">Luxury</span>

                        <h3>Maldives Escape</h3>

                        <p>
                            Enjoy crystal clear beaches, luxury villas,
                            and unforgettable island experiences.
                        </p>

                        <div class="package-bottom">

                            <h4>$1500</h4>

                            <a href="booking.php" class="book-btn">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Card 2 -->

                <div class="package-card">

                    <img src="images/swissalps.jpg" alt="Swiss Alps">

                    <div class="package-content">

                        <span class="package-tag">Mountain</span>

                        <h3>Swiss Alps Highland</h3>

                        <p>
                            Experience breathtaking snowy mountains,
                            luxury chalets, and peaceful landscapes.
                        </p>

                        <div class="package-bottom">

                            <h4>$1200</h4>

                            <a href="booking.php" class="book-btn">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Card 3 -->

                <div class="package-card">

                    <img src="images/japan.jpg" alt="Tokyo Japan">

                    <div class="package-content">

                        <span class="package-tag">Popular</span>

                        <h3>Tokyo Adventure</h3>

                        <p>
                            Discover Japan's culture, iconic landmarks,
                            vibrant nightlife, and amazing food.
                        </p>

                        <div class="package-bottom">

                            <h4>$1100</h4>

                            <a href="booking.php" class="book-btn">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Card 4 -->

                <div class="package-card">

                    <img src="images/bali.jpg" alt="Bali">

                    <div class="package-content">

                        <span class="package-tag">Trending</span>

                        <h3>Bali Retreat</h3>

                        <p>
                            Relax among tropical landscapes,
                            beaches, temples, and luxury resorts.
                        </p>

                        <div class="package-bottom">

                            <h4>$950</h4>

                            <a href="booking.php" class="book-btn">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Card 5 -->

                <div class="package-card">

                    <img src="images/greece.jpg" alt="Greece">

                    <div class="package-content">

                        <span class="package-tag">Premium</span>

                        <h3>Greece Premium Stay</h3>

                        <p>
                            Enjoy stunning sea views,
                            luxury accommodation, and island adventures.
                        </p>

                        <div class="package-bottom">

                            <h4>$1800</h4>

                            <a href="booking.php" class="book-btn">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Card 6 -->

                <div class="package-card">

                    <img src="images/paris.jpg" alt="Paris">

                    <div class="package-content">

                        <span class="package-tag">Luxury</span>

                        <h3>Paris Getaway</h3>

                        <p>
                            Explore world-famous attractions,
                            fine dining, and luxury city experiences.
                        </p>

                        <div class="package-bottom">

                            <h4>$1300</h4>

                            <a href="booking.php" class="book-btn">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>