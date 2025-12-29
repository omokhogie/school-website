<?php
session_start();
$mat_no = $_POST["mat_no"];
$fullname = $_POST["name"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$faculty = $_POST["faculty"];
$department = $_POST["department"];
$sex = $_POST["sex"];
$bdate = $_POST["bdate"];
$state = $_POST["state"];
$lga = $_POST["lga"];
$address = $_POST["address"];
$password = $_POST["password"];
$conpassword = $_POST["conpassword"];
// .................................
$connection = pg_connect("host=localhost dbname=mawale user=postgres password='1975'");
if (!$connection) {
    echo "An error occurred while connecting to the database.";
} else {
    echo "Connected to the database successfully.";
}
$select = "SELECT * FROM info WHERE mat_no=$1";
$query1 = pg_query_params($connection, $select, array($mat_no));
if (pg_num_rows($query1)) {
    $_SESSION["found"] = "This mat_no is already in the database";
    header("location:page2.php");
} else {
    if( $_POST["password"] == $_POST["conpassword"]){
        $query = 'INSERT INTO info (mat_no, fullname,email,phone,faculty,department,sex, date,state, lga,address,password,conpassword)
    VALUES ($1, $2,$3, $4,$5,$6,$7, $8,$9, $10,$11, $12,$13)';
    $result = pg_query_params($connection, $query, array(
        $mat_no,
        $fullname,
        $email,
        $phone,
        $faculty,
        $department,
        $sex,
        $bdate,
        $state,
        $lga,
        $address,
        $password,
        $conpassword
    ));
    if ($result) {
        $_SESSION["found"]= "successfull";
        header("location:page2.php");
    } else {
        $_SESSION["found"]= "error occur please try again";
        header("location:page2.php");
    }

    }else{
        $_SESSION["found"]= "your password is not the same";
        header("location:page2.php");
    }
    
}
