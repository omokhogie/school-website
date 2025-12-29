<?php
session_start();
if (empty($_SESSION["mname"])) {
    // header("location:page1.php");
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
        <!-- header -->
        <div class="header">
            <div class="name">
                <h4 id="name"> student e-clearance</h4>
            </div>
            <div class="log">
                <div class="but">
                    <a href="logout.php" class="a1">logout</a>
                </div>
                <div class="but">
                    <a href="upload.php" class="a1">upload</a>
                </div>
            </div>
        </div>
        <!-- header -->
        <!-- status -->
        <div class="status">
            <div class="path">
                <p class="statusname"><?php echo $_SESSION["status"] ?? "not cleared"; ?></p>
            </div>
        </div>
        <!-- status -->
        <!-- logo and profile -->
        <div class="bg">
            <div class="lopro">
                <div class="logo">
                    <img src="image/logo.jpg" alt="logo" id="logo">
                </div>
                <div class="textprofile">
                    <h1 id="h1">student clearance</h1>
                    <h6 id="h6">for</h6>
                    <h2 id="h2">student</h2>
                </div>
                <!-- profile -->
                <?php
                $connetion = pg_connect("host=localhost dbname=mawale user=postgres password='velocity 9'");

                if (empty($_SESSION["mname"])) {
                } else {

                    $profile = 'SELECT profile FROM kins WHERE mat_no =$1';
                    $profile1 = pg_query_params($connetion, $profile, array($_SESSION["mname"]["mat_no"] ?? ""));
                    while ($image = pg_fetch_assoc($profile1)) {
                        $path = pg_unescape_bytea($image["profile"]);
                        if (file_exists($path)) {
                            $_SERVER["profile"] = $path;
                            if ($_SERVER["profile"] == null) {
                                $_SERVER["profile"] = 'image/download.png';
                            }
                        } else {
                            $_SERVER["profile"] = 'image/download.png';
                        }
                    }

                    $statu = 'SELECT status FROM status WHERE mat_no =$1';
                    $statu1 = pg_query_params($connetion, $statu, array($_SESSION["mname"]["mat_no"]));
                    while ($row = pg_fetch_array($statu1)) {
                        $status = $row["status"];

                        $_SESSION["status"] = "apporded";
                    }
                }

                ?>
                <!-- profile -->
                <div class="profile">
                    <div class="square">
                        <img src='<?php echo $_SERVER["profile"] ?? "image/download.png" ?>' alt="profile-pic" id="profile">
                    </div>

                </div>
                <!-- for mobile view only -->
                <div class="grap">
                    <div class="mtextprofile">
                        <p id="h1">student clearance</p>
                        <p id="h6">for</p>
                        <p id="h2">final year student</p>
                    </div>
                    <div class="mprofile">
                        <div class="square">
                            <img src="image/download.png" alt="profile-pic" id="profile">
                        </div>

                    </div>
                </div>
                <!-- for mobile view only -->
            </div>
        </div>

        <!-- logo and profile -->
        <!-- main -->
        <div class="main">

            <!-- <p class="text20">name:</p> -->
             <div class="flex99">
             <div class="half00">
                <p class="text20">mat_no: <?php echo $_SESSION["mname"]["mat_no"] ?? ""; ?></p>
                <p class="text20">name: <?php echo $_SESSION["mname"]["fullname"] ?? ""; ?></p>
                <p class="text20">email: <?php echo $_SESSION["mname"]["email"] ?? ""; ?></p>
                <p class="text20">phone: <?php echo $_SESSION["mname"]["phone"] ?? "" ?></p>
                <p class="text20">state: <?php echo $_SESSION["mname"]["state"] ?? "" ?></p>
            </div>

            <!-- ......................................... -->
            <div class="half00">
                <p class="text20">faculty: <?php echo $_SESSION["mname"]["faculty"] ?? "" ?></p>
                <p class="text20">department: <?php echo $_SESSION["mname"]["department"] ?? "" ?></p>
                <p class="text20">sex: <?php echo $_SESSION["mname"]["sex"] ?? "" ?></p>
                <p class="text20">date of brith: <?php echo $_SESSION["mname"]["date"] ?? "" ?></p>
                <p class="text20">lga: <?php echo $_SESSION["mname"]["lga"] ?? "" ?></p>
            </div>

            <!-- ............................................. -->
             </div>
           
            <div class="full00">
                <p class="text20">address: <?php echo $_SESSION["mname"]["address"] ?? "" ?></p>
            </div>

        </div>
        <!-- main -->
        <!-- office clearance -->
        <table class="table">

            <tr class="tr">
                <th class="th">office</th>
                <th class="th">verification</th>
                <th class="th">date</th>

            </tr>
            <!-- school bursar -->
            <tr class="tr">
                <td class="th">school bursar</td>
                <td class="th"><img src="" alt="" class="msignature">
                    <p>sign</p>
                </td>
                <td class="th">
                    <p>date</p>
                </td>
            </tr>
            <!-- school bursar -->
            <!-- Office of the dean of Students -->
            <tr class="tr">
                <td class="th">Students</td>

                <td class="th"><img src="" alt="" class="msignature">
                    <p>sign</p>
                </td>
                <td class="th">
                    <p>date</p>
                </td>

            </tr>
            <!-- Office of the dean of Students -->

            <!-- department HOD office -->
            <tr class="tr">
                <td class="th">department HOD office</td>
                <td class="th"><img src="" alt="" class="msignature">
                    <p>sign</p>
                </td>
                <td class="th">
                    <p>date</p>
                </td>
            </tr>
            <!-- department HOD office -->
            <!-- department Dean office -->
            <tr class="tr">
                <td class="th">department Dean office</td>

                <td class="th"><img src="" alt="" class="msignature">
                    <p>sign</p>
                </td>
                <td class="th">
                    <p>date</p>
                </td>

            </tr>
            <!-- department Dean office -->

        </table>
        <!-- office clearance -->
        <!-- footer -->
        <div class="footer">

        </div>
        <!-- footer -->
    </div>
</body>
<script src="js1.js"></script>

</html>