<?php 
    include('connection.php');
    error_reporting(1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php include('header.php') ?>

    <?php 

        $media = "uploads/";
        if(!is_dir($media)){ 
            mkdir($media);}

        if(isset($_POST['submit'])) {
            $title = $_POST['title'];
            $price = $_POST['price'];
            $image = null;
            if(!empty($_FILES['image']['name'])) {
                $image = time()."_".basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'],$media.$image);
            }

            $conn->query("INSERT INTO products(title,price,image) VALUES ('$title','$price','$image')");
            header("location:product_list.php");
        }
    ?>

    <div class="container py-5">
        <h3 class="text-center mb-5">Product Create</h3>

        <form method="post" style="max-width: 500px;" class="mx-auto" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-lable">Product title</label>
                <input type="text" class="form-control" name="title">
            </div>

            <div class="mb-3">
                <label class="form-lable">Product price</label>
                <input type="number" class="form-control" name="price">
            </div>
            <div class="mb-3">
                <label class="form-lable">Product image</label>
                <input type="file" class="form-control" name="image">
            </div>

            <button class="btn btn-success w-100" type="submit" name="submit">Save</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>