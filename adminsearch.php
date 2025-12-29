<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["search"])) {
        header("Location: admin.php");
        exit();
    } else {
        $search = $_POST["search"];
        // 
        $connection = pg_connect("host=localhost dbname=mawale user=postgres password='1975'");
        $query = "SELECT * FROM info WHERE mat_no = $1 ";
        $result = pg_query_params($connection, $query, array($search));

        if (pg_num_rows($result) > 0) {
            echo "<h2>Search Results:</h2>";
            echo "<ul>";
            while ($row = pg_fetch_assoc($result)) {
                echo "<li>";
                echo "Mat No: " . htmlspecialchars($row["mat_no"]) . "<br>";
                echo "Full Name: " . htmlspecialchars($row["fullname"]) . "<br>";
                echo "Email: " . htmlspecialchars($row["email"]) . "<br>";
                echo "Phone: " . htmlspecialchars($row["phone"]) . "<br>";
                echo "Faculty: " . htmlspecialchars($row["faculty"]) . "<br>";
                echo "Department: " . htmlspecialchars($row["department"]) . "<br>";
                echo "</li><hr>";
            }
        }else{
            echo"mat_no found meaning the student have yet to submit";
            echo "</li><hr>";
        }
    }
}
