<?php
 $server = "localhost";
 $username = "root";
 $password = "";
 $database = "db_article";


// Create connection
$con = new mysqli($server, $username, $password, $database);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
} else {
    
}
?>



