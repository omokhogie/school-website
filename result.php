<?php require "function.php" ?>
<?php
session_start();
$connection = pg_connect("host=localhost dbname=mawale user=postgres password='velocity 9'");
if (!$connection) {
    // echo "An error occurred while connecting to the database.";
} else {
    // echo "Connected to the database successfully yyyy.";
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // result section
    $result1 = $_FILES["result1"];
    $result2 = $_FILES["result2"];
    $result3 = $_FILES["result3"];
    $result4 = $_FILES["result4"];
    $result5 = $_FILES["result5"];
    $rei1 = path($result1);
    $rei2 = path($result2);
    $rei3 = path($result3);
    $rei4 = path($result4);
    $rei5 = path($result5);
    $result = 'INSERT INTO result (mat_no, result1, resultt2, result3, result4, result5)
    VALUES ($1, $2, $3, $4, $5, $6)';
    $re3 = pg_query_params($connection, $result, array($_SESSION["mname"]["mat_no"] ?? "", $rei1, $rei2, $rei3, $rei4, $rei5));
    if ($re3) {

        header("location:course.php");
    } else {
        $error = "not succfull result please try again";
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
    <link rel="stylesheet" href="mobiledes.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="name">
                <h4 id="name"> student e-clearance</h4>
            </div>
            <div class="log">
            </div>
        </div>
        <?php
        echo $_SESSION["tap"] ?? "";
        ?>
        <form action="result.php" method="post" enctype="multipart/form-data" class="form">
            <!-- document  -->
            <div class="column">

                <p style="color:rgb(94, 150, 227); font-size:25px;"> please input your result</p>
                <!--///////////////  -->

                
                <?php
                for ($i = 1; $i <= 5; $i++): ?>
                    <h3 class="h1">result <?php echo $i ?>00 level</h3>
                    <input type="file" name="result<?php echo $i ?>" class="half">
                <?php endfor ?>
                <!-- ///////////////// -->

                <div class="center">
                    <input type="submit" value="submit" class="submit" name="submit">
                </div>
        </form>

    </div>
    <div class="footer"></div>
</body>

</html>