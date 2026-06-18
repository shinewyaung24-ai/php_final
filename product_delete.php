<?php 
    include('connection.php');
    error_reporting(1);

    if(isset($_GET['id'])) {
        $id = $_GET['id'];

        $conn->query("DELETE FROM products WHERE id=$id");
        header("location: product_list.php");
    }
?>