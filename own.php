<?php
session_start();
$_SESSION["department"];
print_r($_SESSION["department"]);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = pg_connect("host=localhost dbname=mawale user=postgres password='velocity 9'");
    if (!$connection) {
        echo "An error occurred while connecting to the database.";
    } else {
        echo "Connected to the database successfully.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="design1.css">
</head>

<body>
    <div class="container">
        <div class="header1">
            <h1 class="adtext">admin</h1>
        </div>
        <div class="aboutsearch">
            <form action="adminsearch.php" method="post" class="form">
                <input type="text" name="search" class="search" placeholder="mat_no">
                <input type="submit" value="submit " class="submit">
            </form>
        </div>
        <div class="view">

        </div>
    </div>
</body>

</html>