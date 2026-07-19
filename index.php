<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> PGLife | Home </title>

       <?php
       include "includes/head_links.php";
       ?>
        <link rel="stylesheet" href="css/home.css"/>


    </head>
    <body>

    <?php
    include "includes/header.php";
    ?>


    <div id="home-images" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#home-images" data-slide-to="0" class="active"></li>
            <li data-target="#home-images" data-slide-to="1" class=""></li>
            <li data-target="#home-images" data-slide-to="2" class=""></li>
        </ol>

        <div class="carousel-inner">
            <div class="carousel-item active">
                 <img class="img1" src="img/bg.png" alt="slide">
            </div>
            <div class="carousel-item">
                 <img class="img2" src="img/bg2.png" alt="slide">
            </div>
            <div class="carousel-item">
                 <img class="img3" src="img/bg3.png" alt="slide">
            </div>
           
        </div>
       
        <a class="carousel-control-prev" href="#home-images" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#home-images" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>

        <div class="carousel-overlay">
            <h2>Happiness per Square Foot</h2>
            <div class="find-city">
                <form action="search.php" method="GET">
                <input type="text" placeholder="Enter your city to search for PGs" name="city" />
                 <button type="submit">
                    <i class="fas fa-search"></i>
                </button>
</form>
            </div>    
        </div>
    </div>
    
    <div class="major-cities">
        <h2><b>Major Cities</b></h2>
    </div>

    <div class="city-icons">
        <div class="city">
            <a href="http://127.0.0.1/PGLife/property_list.php">
                <img src="img/mumbai.png"/>
            </a>
        </div>
        <div class="city">
            <a href="http://127.0.0.1/PGLife/property_list.php">
                <img src="img/delhi.png"/>
            </a>
        </div>
        <div class="city">
            <a href="http://127.0.0.1/PGLife/property_list.php">
                <img src="img/bangalore.png"/>
            </a>
        </div>
        <div class="city">
            <a href="http://127.0.0.1/PGLife/property_list.php">
                <img src="img/hyderabad.png"/>
            </a>
        </div>
        

    </div>


    <?php
    include "includes/signup.php";
    include "includes/login.php";
    include "includes/footer.php";
    ?>

    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>

    </body>
</html>