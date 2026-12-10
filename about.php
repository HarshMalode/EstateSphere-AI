
<?php
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();

include("config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="Discover trusted real estate solutions for buying, selling and investing in properties.">
    <meta name="keywords" content="Real Estate, Properties, Buy Property, Sell Property, Property Investment">
    <meta name="author" content="Real Estate">

    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-slider.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/layerslider.css">
    <link rel="stylesheet" href="css/color.css" id="color-change">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="fonts/flaticon/flaticon.css">
    <link rel="stylesheet" href="css/style.css">

    <title>About Us | Real Estate</title>
</head>

<body>

<div id="page-wrapper">
    <div class="row">

        <!-- Header -->
        <?php include("include/header.php"); ?>

        <!-- About Us Section -->
        <div class="full-row">
            <div class="container">

                <?php
                $query = mysqli_query($con, "SELECT * FROM about");

                while ($row = mysqli_fetch_array($query)) {
                ?>

                <!-- Section Heading -->
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="double-down-line-left text-secondary position-relative pb-4 mb-4">
                            <?php echo htmlspecialchars($row['1']); ?>
                        </h3>
                    </div>
                </div>

                <!-- About Content -->
                <div class="row about-company align-items-center">

                    <div class="col-md-12 col-lg-7">
                        <div class="about-content">

                            <h4 class="mb-3">
                                Discover a Better Way to Find Your Property
                            </h4>

                            <p>
                                At <strong>Real Estate</strong>, we are committed to making
                                your property journey simple, transparent, and rewarding.
                                We provide a trusted platform for discovering residential
                                and commercial properties that match your needs,
                                preferences, and budget.
                            </p>

                            <p>
                                Whether you are looking to buy your dream home, sell your
                                property, or explore valuable investment opportunities,
                                our goal is to connect you with the right opportunities.
                                We believe in building lasting relationships through
                                reliability, professional service, and customer satisfaction.
                            </p>

                            <p>
                                Our mission is to simplify every step of the real estate
                                journey by providing a seamless experience, valuable
                                property information, and solutions that help you make
                                confident and informed decisions.
                            </p>

                            <h5 class="mt-4 text-secondary">
                                Your Vision, Our Expertise, Your Perfect Property.
                            </h5>

                        </div>
                    </div>

                    <!-- About Image -->
                    <div class="col-md-12 col-lg-5 mt-0">
                        <div class="about-img" style="margin-top: -20px;">
                            <img src="admin/upload/estate.jpeg"
                                style="border-radius: 10px; width: 100%; height: 500px; object-fit: cover;"
                                alt="About Our Real Estate Company"
                                class="img-fluid">
                        </div>
                    </div>

                </div>

                <?php } ?>

            </div>
        </div>

        <!-- Footer -->
        <?php include("include/footer.php"); ?>

        <!-- Scroll to Top -->
        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll">
            <i class="fas fa-angle-up"></i>
        </a>

    </div>
</div>

<!-- JavaScript Files -->
<script src="js/jquery.min.js"></script>
<script src="js/greensock.js"></script>
<script src="js/layerslider.transitions.js"></script>
<script src="js/layerslider.kreaturamedia.jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/tmpl.js"></script>
<script src="js/jquery.dependClass-0.1.js"></script>
<script src="js/draggable-0.1.js"></script>
<script src="js/jquery.slider.js"></script>
<script src="js/wow.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="js/custom.js"></script>

</body>
</html>
