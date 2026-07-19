<!DOCTYPE html>
<hmtl lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> PGLife | Dashboard </title>

        
        <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&display=swap" rel="stylesheet" />
        <link href="css/common.css" rel="stylesheet" />
        <link href="css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="css/dashboard.css"/>
    </head>
    <body>
        
    <?php
    include "includes/header.php";
    ?>

    <?php
    include "logout.php";
    ?>
   <nav aria-label="breadcrumb">
        <ol class="breadcrumb py-2">
            <li class="breadcrumb-item">
                <a href="index.html">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.html">Dashboard</a>
            </li>
        </ol>
    </nav>
    <div class="profile-inline">
        <div class="profile-start">
            <h1>My Profile</h1>
            <div class="ml-09">
            <div class="profile-pic">
                <a href="img/profile-pic.png">
                    <img src="img/profile-pic.png" />
                </a>
            </div>
            </div>
        </div>
    
        <div class="ml-09">
            <div class="profile-details">
            <p> <b>Namya Chauhan</b> <br/> namya@sm.com <br/> 879845XXXX <br/> Internshala </p>
        </div></div>

        <div class="ml-09">
            <div class="edit-profile">
                <a href="#">Edit profile </a>
            </div>
        </div>
    </div>



    <div class="footer">
        <div class="page-container footer-container">
            <div class="footer-cities">
                <div class="footer-city">
                    <a href="property_list.html">PG in Delhi</a>
                </div>
                <div class="footer-city">
                    <a href="property_list.html">PG in Mumbai</a>
                </div>
                <div class="footer-city">
                    <a href="property_list.html">PG in Bangalore</a>
                </div>
                <div class="footer-city">
                    <a href="property_list.html">PG in Hyderabad</a>
                </div>
            </div>
            <div class="footer-copyright">© 2020 Copyright PG Life </div>
        </div>
    </div>



    </body>
</hmtl>