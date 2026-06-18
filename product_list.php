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
        $products = $conn->query("SELECT * FROM products");
        $counter = 1
    ?>

    <div class="container py-5">
        <a href="product_create.php" class="btn btn-outline-success mb-5">Product Create</a>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Price</th>
                    <th scope="col">Date</th>
                     <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = $products->fetch_assoc()): ?>
                <tr>
                    <th scope="row"><?php echo $counter ?></th>
                    <td><?php echo $item['title']?></td>
                    <td><?php echo $item['price']?></td>
                    <td><?php echo $item['created_at']?></td>
                    <td>
                        <a href="product_update.php?id=<?php echo $item ['id']?>" class="btn btn-warning">Update</a>
                       <a href="product_delete.php?id=<?php  echo $item['id'] ?>"class="btn btn-outline-danger">Delete</a>
                </tr>
                    <?php $counter++ ?>
                    <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>