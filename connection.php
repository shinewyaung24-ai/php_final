<?php 
    $conn = new mysqli('localhost', 'root', '', 'final_db');

    if($conn->connect_error) {
        die("Connection Error: ". $conn->connect_error);
    }
?>