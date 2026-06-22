<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlobeTrek Adventures</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'includes/navbar.php'; ?>

<!-- HERO SECTION-->

<section class="hero-section">
    

    <!-- Carousel -->
    <div id="heroCarousel"
         class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-interval="4000">

        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">

                <img src="images/hero01.jpg"
                     class="d-block w-100 hero-img"
                     alt="Hero Image">

                <div class="overlay"></div>

                <div class="carousel-caption custom-caption">

                    <h1 class="hero-title">
                        Explore The World <br>
                        With GlobeTrek
                    </h1>

                    <p class="hero-text">
                        Discover unforgettable travel experiences
                        and beautiful destinations.
                    </p>

                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">

                <img src="images/hero02.jpg"
                     class="d-block w-100 hero-img"
                     alt="Hero Image">

                <div class="overlay"></div>

                <div class="carousel-caption custom-caption">

                    <h1 class="hero-title">
                        Luxury Travel <br>
                        Experiences
                    </h1>

                    <p class="hero-text">
                        Enjoy premium vacations and world-class destinations.
                    </p>

                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">

                <img src="images/hero03.jpg"
                     class="d-block w-100 hero-img"
                     alt="Hero Image">

                <div class="overlay"></div>

                <div class="carousel-caption custom-caption">

                    <h1 class="hero-title">
                        Adventure Starts <br>
                        Here
                    </h1>

                    <p class="hero-text">
                        Discover hidden gems around the globe.
                    </p>

                </div>
            </div>

            <!-- Slide 4 -->
            <div class="carousel-item">

                <img src="images/hero04.jpg"
                     class="d-block w-100 hero-img"
                     alt="Hero Image">

                <div class="overlay"></div>

                <div class="carousel-caption custom-caption">

                    <h1 class="hero-title">
                        Travel Beyond <br>
                        Limits
                    </h1>

                    <p class="hero-text">
                        Make unforgettable memories with GlobeTrek Adventures.
                    </p>

                </div>
            </div>

        </div>

        <!-- Previous Button -->
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#heroCarousel"
                data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>

        <!-- Next Button -->
        <button class="carousel-control-next"
                type="button"
                data-bs-target="#heroCarousel"
                data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

    </div>

</section>

<!--BOOKING BOX-->
<section class="booking-section">
    <div class="container site-container">

        <div class="booking-box">
        
        <div class="row g-3">

            <div class="col-md-3">

                <input type="text"
                       class="form-control"
                       placeholder="Destination">
            </div>

            <div class="col-md-3">
                <input type="date"
                       class="form-control">
            </div>

            <div class="col-md-3">
                <select class="form-select">

                    <option>Guests</option>
                    <option>1 Guest</option>
                    <option>2 Guests</option>
                    <option>3 Guests</option>
                </select>
            </div>

            <div class="col-md-3">
                <button class="search-btn">
                    Search
                </button>
            </div>
        </div>
    </div>
</section>


<!-- WHY CHOOSE US -->
<section class="why-choose-us">
     <div class="container site-container">

        <div class="row align-items-center">

            <!-- Left Side -->
            <div class="col-lg-6">
                <div class="why-content">

                    <h2>Why Travelers Choose <br>
                        GlobeTrek Adventures</h2>

                    <p>
                        From tropical beaches to mountain escapes, we make travel <br>
                        easier, safer, and more exciting with carefully crafted <br>
                        itineraries and dedicated customer support.
                    </p>
                    <br>

                    <div class="why-social-icons">
                        <a href="https://www.instagram.com/icbtsrilanka/?hl=en"><i class="bi bi-instagram"></i></a>
                        <a href="https://twitter.com/icbtsrilanka"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://www.facebook.com/icbtsrilanka"><i class="bi bi-facebook"></i></a>
                    </div>

                    <div class="stats-row">

                        <div class="stat-box">
                            <i class="bi bi-people-fill"></i>
                            <h3>12K+</h3>
                            <p>Happy Travelers</p>
                        </div>

                        <div class="stat-box">
                            <i class="bi bi-award-fill"></i>
                            <h3>10+</h3>
                            <p>Years Experience</p>
                        </div>

                        <div class="stat-box">
                            <i class="bi bi-geo-alt-fill"></i>
                            <h3>50+</h3>
                            <p>Destinations</p>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Right Side -->
            <div class="col-lg-6">

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-map"></i>
                    </div>

                    <div>
                        <h5>Local Expertise</h5>
                        <p>
                            Our travel experts craft unique experiences with
                            insider knowledge of every destination.
                        </p>
                    </div>
                </div>

                <div class="feature-card2">
                    <div class="feature-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <h5>All-in-One Booking</h5>
                        <p>
                            Book flights, hotels, and tours in one place
                            with a simple booking process.
                        </p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <div>
                        <h5>24/7 Support</h5>
                        <p>
                            Our team is available anytime to help before,
                            during, and after your trip.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!--DESTINATION SECTION -->

<section class="destination-section">

     <div class="container site-container">

        <div class="destination-wrapper">

            <!-- CARD 1 -->
            <div class="modern-card card-small">

                <img src="images/swissalps.jpg" alt="Swiss Alps">

                <div class="modern-overlay">

                    <span class="card-tag">
                        Newly Listed
                    </span>

                    <div class="modern-content">

                        <h3>
                            Swiss Alps<br>
                            Highland
                        </h3>

                        <p>
                            Winter Chalets
                        </p>

                        <div class="card-bottom">

                            <h4>$1200</h4>

                            <a href="#" class="reserve-btn">
                                Reserve
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="modern-card card-large">

                <img src="images/maldives.jpg" alt="Maldives">

                <div class="modern-overlay">

                    <span class="card-tag">
                        Prime Pick
                    </span>

                    <div class="modern-content">

                        <h3>
                            Maldives<br>
                            Escape
                        </h3>

                        <p>
                            Luxury Villa
                        </p>

                        <div class="card-bottom">

                            <h4>$1500</h4>

                            <a href="#" class="reserve-btn">
                                Reserve
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="modern-card card-small">

                <img src="images/paris.jpg" alt="Paris">

                <div class="modern-overlay">

                    <span class="card-tag">
                        Luxury
                    </span>

                    <div class="modern-content">

                        <h3>
                            The Hill<br>
                            Guest House
                        </h3>

                        <p>
                            Paris, France
                        </p>

                        <div class="card-bottom">

                            <h4>$620</h4>

                            <a href="#"
                               class="reserve-btn white-btn">

                                Book Now

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CARD 4 -->
            <div class="modern-card card-small">

                <img src="images/bali.jpg" alt="Bali">

                <div class="modern-overlay">

                    <span class="card-tag">
                        Trending
                    </span>

                    <div class="modern-content">

                        <h3>
                            Bali<br>
                            Paradise
                        </h3>

                        <p>
                            Lake Bratan
                        </p>

                        <div class="card-bottom">

                            <h4>$950</h4>

                            <a href="#" class="reserve-btn">
                                Reserve
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CARD 5 -->
            <div class="modern-card card-large">

                <img src="images/Greece.jpg" alt="Greece">

                <div class="modern-overlay">

                    <span class="card-tag">
                        Popular
                    </span>

                    <div class="modern-content">

                        <h3>
                            Greece<br>
                            Premium Stay
                        </h3>

                        <p>
                            Sea View Resort
                        </p>

                        <div class="card-bottom">

                            <h4>$1800</h4>

                            <a href="#" class="reserve-btn">
                                Reserve
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CARD 6 -->
            <div class="modern-card card-small">

                <img src="images/japan.jpg" alt="Japan">

                <div class="modern-overlay">

                    <span class="card-tag">
                        Top Rated
                    </span>

                    <div class="modern-content">

                        <h3>
                            Tokyo<br>
                            Experience
                        </h3>

                        <p>
                            Tokyo, Japan
                        </p>

                        <div class="card-bottom">

                            <h4>$1100</h4>

                            <a href="#"
                               class="reserve-btn white-btn">

                                Book Now

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

<!-- WHATSAPP BUTTON -->

<a href="https://wa.me/94776844243"
   class="whatsapp-float"
   target="_blank">

    <i class="bi bi-whatsapp"></i>
        <span class="whatsapp-text">
          How can I help you?
        </span>
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

