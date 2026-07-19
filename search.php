<?php
$city = strtolower($_GET['city']); // get city from search bar

if ($city == "delhi") {
    header("Location: delhi.php");
    exit();
} elseif ($city == "mumbai") {
    header("Location:http://127.0.0.1/PGLife/property_list.php");
    exit();
} else {
    echo "<h2>No results found for '$city'</h2>";
}
?>
