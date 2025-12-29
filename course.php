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
    // course
    $course1 = $_FILES["course1"];
    $course2 = $_FILES["course2"];
    $course3 = $_FILES["course3"];
    $course4 = $_FILES["course4"];
    $course5 = $_FILES["course5"];
    $cor1 = path($course1);
    $cor2 = path($course2);
    $cor3 = path($course3);
    $cor4 = path($course4);
    $cor5 = path($course5);
    $course = 'INSERT INTO course (mat_no, course1, courset2, course3, course4, course5) 
    VALUES ($1, $2, $3, $4, $5, $6)';
    $re4 = pg_query_params($connection, $course, array($_SESSION["mname"]["mat_no"], $cor1, $cor2, $cor3, $cor4, $cor5));
    if ($re4) {
        $_SESSION["tap"] = "succfull";
        header("location:dues.php");
    } else {
        $error = "not succfull course please try again";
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
        <form action="course.php" method="post" enctype="multipart/form-data" class="form">

            <!-- document  -->
            <div class="column">
            <p style="color:rgb(94, 150, 227); font-size:25px;"> please input your course</p>
                <?php
                for ($i = 1; $i <= 5; $i++): ?>
                    <h3 class="h1">course registration <?php echo $i ?>00 level</h3>
                    <input type="file" name="course<?php echo $i ?>" class="half">

                <?php endfor ?>

            </div>
            <!-- document -->

            <!-- signature -->
            <!-- <div class="column">
                    <p class="stu">student signature:</p>
                    signature
                    <img src="image/download (1).png" alt="signature" class="signature">
                    <div class="sline"></div>
                    <p class="stu">date:</p>
                    <p>3:50am</p>
                    <div class="sline"></div>
                </div> -->
            <!-- signature -->
            <div class="center">
                <input type="submit" value="submit" class="submit" name="submit">
            </div>
        </form>
    </div>
    <div class="footer"></div>
</body>

</html>