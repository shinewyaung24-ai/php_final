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
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $product = $conn->query("SELECT * FROM products WHERE id=$id");
            $item = $product->fetch_assoc();
        }

    ?>

    <?php 
    $media ="uploads/";
    if(!is_dir($media)) {
        mkdir($media);
    }

    if(isset($_POST['submit'])) {
        $id = $_POST['id'];
        $title =$_POST['title'];
        $price =$_POST['price'];
        $image =$_POST['old_image'];
        if(isset($_FILES['image']['name']) && ($_FILES['image']['name'] !="")){
            $image =time()."_".basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'],$media.$image);

        }

        $conn->query("UPDATE products SET title='$title',price='$price', image='$image' WHERE id=$id");
    }
    ?>
    <div class="container py-5">
        <h3 class="text-center mb-5">Product Update</h3>

        <form method="post" style="max-width: 500px;" class="mx-auto" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $item ['id'];?>">
             <input type="hidden" name="old_image" value="<?php echo $item ['image'];?>">
            
            <div class="mb-3">
                <label class="form-lable">Product title</label>
                <input type="text" class="form-control" name="title" value="<?php echo $item['title'];?>">
            </div>

            <div class="mb-3">
                <label class="form-lable">Product price</label>
                <input type="text" class="form-control" name="price" value="<?php echo $item['price'];?>">
            </div>
            <div class="mb-3">
                <label class="form-lable">Product image</label>
                <input type="file" class="form-control" name="image" value="<?php echo $item['image'];?>">
            </div>

            <button class="btn btn-success w-100" type="submit" name="submit">Save</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>