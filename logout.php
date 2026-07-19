<?php
    session_start();
    session_destroy();
    header("location:index.php");
    ?>

    <?php
    include "includes/signup.php";
    include "includes/login.php";
    include "includes/footer.php";
    ?>