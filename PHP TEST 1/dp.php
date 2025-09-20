<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "organization_db";
$conn = "";
// Creating a database connection
try{
    $conn = mysqli_connect($servername, $username, $password, $dbname);
}
catch(mysqli_sql_exception){
    echo "Could not connect to the database";

}
if($conn){
    echo "Connected Successfully";
}