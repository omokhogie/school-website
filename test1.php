<?php
// $email=$_POST["email"];
// $name=$_POST["name"];

$connection = pg_connect("host=localhost dbname=awela user=postgres password='velocity 9'");
if (!$connection) {
    echo "An error occurred while connecting to the database.";
} else {
    echo "Connected to the database successfully.";
}
$qeury2='INSERT INTO awelad ( name, id)VALUES ($1, $2)';
$result= pg_query_params($connection,$qeury2,array("gggg","yyyytt"));
if(!$result){
    echo"not";
}
else{
    echo"enter";
}