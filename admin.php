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
    <div class="container1">
        <div class="header1">
            <a href="adminu.php" class="class"> <h1 class="adtext">admin</h1></a>
        </div>
        <div class="aboutsearch">
            <form action="adminsearch.php" method="post" class="form">
                <input type="text" name="search" class="search" placeholder="mat_no">
                <input type="submit" value="submit " class="submit">
            </form>
        </div>
        <?php
            if (empty($_SESSION["mat_no"])):?>
            <p class="name"> please login</p>
        <?php else:?>
            <?php foreach ($_SESSION["mat_no"]??"" as $mat => $mats) : ?>

                <div class="list">

                    <p class="name">mat_no: <?php echo  $mats ??"" ?></p>
                    <p class="name">name: <?php echo $_SESSION["fullname"][$mat]??"" ?></p>
                    <p class="name">email: <?php echo  $_SESSION["email"][$mat]??"" ?></p>
                    <p class="name">phone: <?php echo  $_SESSION["phone"][$mat]??"" ?></p>
                    <p class="name">faculty: <?php echo  $_SESSION["faculty"][$mat]??"" ?></p>
                    <p class="name">department: <?php echo  $_SESSION["department"][$mat]??"" ?></p>



                </div>

            <?php endforeach; ?>
        <?php endif;?>
    </div>
    <div class="footer"></div>
</body>

</html>