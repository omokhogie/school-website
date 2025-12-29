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
    $schoolfees1 = $_FILES["schoolfees1"];
    $schoolfees2 = $_FILES["schoolfees2"];
    $schoolfees3 = $_FILES["schoolfees3"];
    $schoolfees4 = $_FILES["schoolfees4"];
    $schoolfees5 = $_FILES["schoolfees5"];
    // print_r($schoolfees1);
    $school_p1 = path($schoolfees1);
    $school_p2 = path($schoolfees2);
    $school_p3 = path($schoolfees3);
    $school_p4 = path($schoolfees4);
    $school_p5 = path($schoolfees5);
    $school = 'INSERT INTO school (mat_no, school1, school2, school3, school4, school5) 
    VALUES ($1, $2, $3, $4, $5, $6)';
    $re2 = pg_query_params($connection, $school, array($_SESSION["mname"]["mat_no"] ?? "", $school_p1, $school_p2, $school_p3, $school_p4, $school_p5));
    if ($re2) {
        header("location:result.php");
    } else {
        $error = "something went wrong";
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
        <form action="schoolfees.php" method="post" enctype="multipart/form-data" class="form">

            <!-- document  -->
            <div class="column">

                <p style="color:rgb(94, 150, 227); font-size:25px;">please input your schoolfees</p>
                <!--///////////////  -->


                <?php
                for ($i = 1; $i <= 5; $i++): ?>
                    <h3 class="h1">
                        school fees for <?php echo $i ?>00 level</h3>
                    <input type="file" name="schoolfees<?php echo $i ?>" class="half">

                <?php endfor ?>

            </div>

            <div class="center">
                <input type="submit" value="submit" class="submit" name="submit">
            </div>
        </form>
    </div>
    <div class="footer"></div>
</body>

</html>