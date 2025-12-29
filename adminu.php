<?php
session_start();
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $connection = pg_connect("host=localhost dbname=mawale user=postgres password='1975'");
    //  if (!$connection) {
    //      echo "An error occurred while connecting to the database.";
    //  } else {
    //      echo "Connected to the database successfully yyyy.";
    //  }
    $position = $_POST["position"] ?? null;
    $department = $_POST["department"] ?? null;
    $password = $_POST["password"] ?? null;
    // echo $password;
    if (empty($position)) {
        $_SESSION["positon"]="Position is required.";
    }elseif (empty($department)) {
       $_SESSION["positon"]="Department is required.";
    } elseif (empty($password)) {
        $_SESSION["positon"]="Password is required.";
    } else {
        $search= 'SELECT position FROM adim WHERE position=$1 ';
        $sear=pg_query_params($connection, $search, array($position));
        if (pg_num_rows($sear)) {
            $_SESSION["positon"]="admin already register";
        }else {
            $insert="INSERT INTO adim (position,dapartment,password) VALUES ($1,$2,$3)";
            $enter= pg_query_params($connection,$insert, array($position,$department,$password));
            if ($enter) {
                $_SESSION["positon"]="successfull";
            }
            else{
                $_SESSION["positon"]="error occur please try again....";
            }
        }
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
        <!-- header -->
        <div class="header1">
            <h1 class="adtext">admin registion page</h1>
        </div>
        <div class="body">
            <?php
            echo $_SESSION["positon"]??"";
            ?>
            <form action="adminu.php" method="post" class="for" >
                <input type="text" name="position" class="in" placeholder="position">
                <input type="text" name="department" class="in" placeholder="department">
                <input type="password" name="password" class="in" placeholder="password">
                <input type="submit" value="sumbit" class="submit" style="margin-top: 10px;">
            </form>
        </div>
        <div class="footer"></div>

    </div>

</body>

</html>