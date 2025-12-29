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

    // faculty and department
    $faculty1 = $_FILES["faculty1"];
    $department1 = $_FILES["department1"];
    $faculty2 = $_FILES["faculty2"];
    $department2 = $_FILES["department2"];
    $faculty3 = $_FILES["faculty3"];
    $department3 = $_FILES["department3"];
    $faculty4 = $_FILES["faculty4"];
    $department4 = $_FILES["department4"];
    $faculty5 = $_FILES["faculty5"];
    $department5 = $_FILES["department5"];
    // ==============
    $dues1 = image($faculty1);
    $dues2 = image($department1);
    $dues3 = image($faculty2);
    $dues4 = image($department2);
    $dues5 = image($faculty3);
    $dues6 = image($department3);
    $dues7 = image($faculty4);
    $dues8 = image($department4);
    $dues9 = image($faculty5);
    $dues10 = image($department5);
    $dues = 'INSERT INTO tea(mat_no,faculty1,facultyt2,faculty3,faculty4,faculty5,
department1,department2,department3,department4,department5) 
VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11)';
    // echo $dues1;
    $re5 = pg_query_params($connection, $dues, array(
        $_SESSION["mname"]["mat_no"],
        $dues1,
        $dues3,
        $dues5,
        $dues7,
        $dues9,
        $dues2,
        $dues4,
        $dues6,
        $dues8,
        $dues10
    ));
    if ($re5) {
        $_SESSION["tap"] = "succfull";
        $statu = 'INSERT INTO status (mat_no, status) VALUES ($1, $2)';
        $statu1 = pg_query_params($connection, $statu, array($_SESSION["mname"]["mat_no"], "cleared"));
        if ($statu1) {
            header("location:homepage.php");
        }
    } else {
        $error = "not succfull tea please try again";
        // header("location:upload.php");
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
        <form action="dues.php" method="post" enctype="multipart/form-data" class="form">
            <div class="column">
                <?php
                for ($i = 1; $i <= 5; $i++): ?>
                    <h3 class="h1">faculty due <?php echo $i ?>00 level</h3>
                    <input type="file" name="faculty<?php echo $i ?>" class="half">
                    <h3 class="h1">deprtment due <?php echo $i ?>00 level</h3>
                    <input type="file" name="department<?php echo $i ?>" class="half">

                <?php endfor ?>
                <!-- ////////////////)) -->

                <!-- ////////////////// -->


            </div>
            <div class="center">
                <input type="submit" value="submit" class="submit" name="submit">
            </div>
        </form>
    </div>
</body>

</html>