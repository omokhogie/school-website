<?php require "function.php" ?>

<?php


session_start();
// print_r($_SERVER);
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $mat_no = $_POST["kaddress"];
    $kname = $_POST["kname"];
    $kadd = $_POST["kaddress"];
    $kemail = $_POST["kemail"];
    $knum = $_POST["knumber"];
    $rel = $_POST["relationship"];
    $kstate = $_POST["kstate"];
    $profile = $_FILES["profile"];
    $profile_path = image($profile);

    // fujhniijopopo

    // school fees section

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
    // echo $dues1;
    $connection = pg_connect("host=localhost dbname=mawale user=postgres password='velocity 9'");
if (!$connection) {
    echo "An error occurred while connecting to the database.";
} else {
    echo "Connected to the database successfully yyyy.";
}

$word = 'INSERT INTO kins (mat_no, kfullname, kadd, kemail, kphone, krela, kstate, profile) 
VALUES ($1, $2, $3, $4, $5, $6, $7, $8)';
$re1 = pg_query_params($connection, $word, array($_SESSION["mname"]["mat_no"], $kname, $kadd, $kemail, $knum, $rel, $kstate, $profile_path));
if ($re1) {
    $_SESSION["tap"]="succfull";
    header("location:upload.php");
} else {
    $_SESSION["tap"]="not succfull kins please try again";
    header("location:upload.php");
}
// ...................................

$school = 'INSERT INTO school (mat_no, school1, school2, school3, school4, school5) 
VALUES ($1, $2, $3, $4, $5, $6)';
$re2 = pg_query_params($connection, $school, array($_SESSION["mname"]["mat_no"], $school_p1, $school_p2, $school_p3, $school_p4, $school_p5));
if ($re2) {
    $_SESSION["tap"]="succfull";
    header("location:upload.php");
} else {
    $_SESSION["tap"]="not succfull school please try again";
    header("location:upload.php");
}
// ....................
$result = 'INSERT INTO result (mat_no, result1, resultt2, result3, result4, result5)
VALUES ($1, $2, $3, $4, $5, $6)';
$re3 = pg_query_params($connection, $result, array($_SESSION["mname"]["mat_no"], $rei1, $rei2, $rei3, $rei4, $rei5));
if ($re3) {
    $_SESSION["tap"]="succfull";
    header("location:upload.php");
} else {
    $_SESSION["tap"]="not succfull result please try again";
    header("location:upload.php");
}
// ..............................
$course = 'INSERT INTO course (mat_no, course1, courset2, course3, course4, course5) 
VALUES ($1, $2, $3, $4, $5, $6)';
$re4 = pg_query_params($connection, $course, array($_SESSION["mname"]["mat_no"], $cor1, $cor2, $cor3, $cor4, $cor5));
if ($re4) {
    $_SESSION["tap"]="succfull";
    header("location:upload.php");
} else {
    $_SESSION["tap"]="not succfull course please try again";
    header("location:upload.php");
}
// ...................................

$dues = 'INSERT INTO tea(mat_no,faculty1,facultyt2,faculty3,faculty4,faculty5,
department1,department2,department3,department4,department5) 
VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11)';
echo $dues1;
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
    $_SESSION["tap"]="succfull";
    header("location:upload.php");
} else {
    $_SESSION["tap"]="not succfull tea please try again";
    header("location:upload.php");
}
$statu='INSERT INTO status (mat_no, status) VALUES ($1, $2)';
$statu1=pg_query_params($connection,$statu,array($_SESSION["mname"]["mat_no"],"cleared"));
if($statu1){
    echo "succfull7";
}

   
   
}


?>
