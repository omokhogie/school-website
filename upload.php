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
    $mat_no =$_SESSION["mname"]["mat_no"]??"";
    $kname = $_POST["kname"];
    $kadd = $_POST["kaddress"];
    $kemail = $_POST["kemail"];
    $knum = $_POST["knumber"];
    $rel = $_POST["relationship"];
    $kstate = $_POST["kstate"];
    $profile = $_FILES["profile"];
    $profile_path = image($profile);
    // print_r($profile_path);
    if (empty($mat_no)||empty($kname)||empty($kemail)||empty($knum)
    ||empty($kstate)||empty($profile_path)) {
        echo"uuuuu";
    }else{
        $word = 'INSERT INTO kins (mat_no, kfullname, kadd, kemail, kphone, krela, kstate, profile) 
        VALUES ($1, $2, $3, $4, $5, $6, $7, $8)';
        $re1 = pg_query_params($connection, $word, array($_SESSION["mname"]["mat_no"], $kname, $kadd, $kemail, $knum, $rel, $kstate, $profile_path));
        if ($re1) {
            header("location:schoolfees.php");
        } else {
            $error="not succfull kins please try again";
            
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
    <link rel="stylesheet" href="mobiledes.css">
</head>
<body style="color:black;">
    <div class="container">
        <div class="header">
        <div class="name">
                <h4 id="name"> student e-clearance</h4>
            </div>
            <div class="log">
            </div>
        </div>
        <?php
            echo $_SESSION["tap"]??"";
        ?>
    <form action="upload.php" method="post" enctype="multipart/form-data" class="form">
                <h3 class="h1">profile </h3>
                <input type="file" name="profile" class="half">
                <div class="flex">
                    <input type="text" name="kname" class="half" placeholder="next of kin fullname">
                    <input type="email" name="kemail" class="half" placeholder="kin email">
                </div>
                <div class="flex">
                    <input type="text" name="knumber" class="half" placeholder="their phonenumber">
                    <input type="text" name="kaddress" class="half" placeholder="their address">
                </div>
                <div class="flex">
                    <input type="text" name="relationship" class="half" placeholder="their relationship">
                    <input type="text" name="kstate" class="half" placeholder="their state/LGA">
                </div>
                    
                <div class="center">
                    <input type="submit" value="submit" class="submit" name="submit" >
                </div>
                
            </form>
            <div class="footer"></div>
    </div>
</body>
</html>