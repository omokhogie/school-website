<?php
$word = 'SELECT profile FROM kins WHERE mat_no =$1';
// $word = 'SELECT profile FROM kins WHERE mat_no = $1';
$result = pg_query_params($connection, $word, array($mat_no));


if ($result) {
    while ($row = pg_fetch_assoc($result)) {
        $filePath = pg_unescape_bytea($row["departmment2"]);
        if (file_exists($filePath)) {
            echo "<img src='$filePath' alt='Uploaded Image' width='200' style='margin: 10px;'><br>";
        } else {
            echo "File not found: $filePath<br>";
        }
       
    }
} else {
    echo "Error fetching data.";
}



$school='SELECT school1 FROM school WHERE mat_no =$1';
$result = pg_query_params($connection, $school, array($mat_no));
if ($result) {
    while ($row = pg_fetch_assoc($result)) {
        $filePath = pg_unescape_bytea($row["school1"]);
        if (file_exists($filePath)) {
            echo "<embed src='$filePath' type='application/pdf' width='600' height='400'>";;
        } else {
            echo "File not found: $filePath<br>";
        }
       
    }
} else {
    echo "Error fetching data.";
}
// "<p class="text20">Date and Time: <?php echo date("Y-m-d H:i:s"); ?></p>"