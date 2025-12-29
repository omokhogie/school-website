<?php
session_start()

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
    <div class="container3">
    <div class="header1">
            <h1 class="adtext">login</h1>
        </div>
        <?php
        echo $_SESSION["found"]??"";
        ?>
        <form action="database.php" method="post" class="form1">
            <input class="inp" type="text" name="mat_no"  placeholder="mat_no">
            <input class="inp" type="text" name="name"  placeholder="fullname">
            <input class="inp" type="email" name="email"  placeholder="email">
            <input class="inp" type="text" name="phone"  placeholder="phone number">
            <input class="inp" type="text" name="faculty"  placeholder="faculty">
            <input class="inp" type="text" name="department"  placeholder="department">
            <input class="inp" type="text" name="sex"  placeholder="sex"> 
            <input class="inp" type="date" name="bdate"  placeholder="birth date">
            <input class="inp" type="text" name="state" placeholder="state">
            <input class="inp" type="text" name="lga"  placeholder="LGA">
            <input class="inp" type="text" name="address"  placeholder="address">
            <input class="inp" type="password" name="password"  placeholder="password">
            <input class="inp" type="password" name="conpassword"  placeholder="confirm password">
            <input class="submit1" type="submit" value="login">
        </form>
    </div>
</body>
</html>