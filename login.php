<?php
session_start();
if(!empty($_SESSION["department"])||!empty( $_SESSION["mname"] )||!empty( $_SESSION["mat_no"] )){
    session_unset();
    session_destroy();
}
$mat_no = $_POST["mat_no"];
$password = $_POST["password"];
$connection = pg_connect("host=localhost dbname=mawale user=postgres password='1975'");
if (!$connection) {
    echo "An error occurred while connecting to the database.";
} else {
    echo "Connected to the database successfully.";
}
// $query='SELECT * FROM info WHERE mat_no=$1 AND password=$2';
$query = 'SELECT * FROM info WHERE mat_no=$1 AND password=$2';
$pass = pg_query_params($connection, $query, array($mat_no, $password));
$search = 'SELECT dapartment FROM adim WHERE position=$1 AND password=$2';
$sear = pg_query_params($connection, $search, array($mat_no, $password));
if (!$sear) {
    echo"uuuu";
}
if (!$pass) {
    echo "error";
} else {
    if (pg_num_rows($pass) > 0) {
        // echo "login successful";
        $row = pg_fetch_assoc($pass);
        $_SESSION["mname"] = $row;
        header("location:homepage.php");
    } elseif (pg_num_rows($sear) > 0) {
        echo "login successful";
        $row=pg_fetch_assoc($sear);
        $_SESSION["department"]=$row;
        header("location:own.php");
    } elseif ($mat_no == "admin" && $password == "admin1234") {
        header("location:admin.php");
        $mat = 'SELECT * FROM info';
        $result = pg_query($connection, $mat);
        $listmat = [];
        $listfull = [];
        $listemail = [];
        $listphone = [];
        $listemail = [];
        $listphone = [];
        $listfaculty = [];
        $listdepartmet = [];

        if ($result) {
            while ($fetch = pg_fetch_assoc($result)) {
                $mat_no = $fetch["mat_no"];
                $full = $fetch["fullname"];
                $email = $fetch["email"];
                $phone = $fetch["phone"];
                $faculty = $fetch["faculty"];
                $department = $fetch["department"];
                array_push($listmat, $mat_no);
                array_push($listfull, $full);
                array_push($listemail, $email);
                array_push($listphone, $phone);
                array_push($listfaculty, $faculty);
                array_push($listdepartmet, $department);
                array_push($listphone, $phone);
                array_push($listfaculty, $faculty);
                array_push($listdepartmet, $department);
            }
            $_SESSION["mat_no"] = $listmat;
            $_SESSION["fullname"] = $listfull;
            $_SESSION["email"] = $listemail;
            $_SESSION["phone"] = $listphone;
            $_SESSION["faculty"] = $listfaculty;
            $_SESSION["department"] = $listdepartmet;
        } else {
            echo "Error fetching data.";
        }
    } else {
        header("location:page1.php");
    }
    // print_r($_SESSION["mat_no"]);
    // print_r($_SESSION["fullname"]);
    // print_r( $_SESSION["email"]);
    // print_r($_SESSION["phone"]);
    // print_r( $_SESSION["faculty"]);
    // print_r( $_SESSION["department"]);
    // echo "</pre>";

}
