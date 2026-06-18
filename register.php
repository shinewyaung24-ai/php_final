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
    if(isset($_POST['submit'])) {
        $username = $_POST['username'];
        $password =password_hash( $_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->query("SELECT * FROM users WHERE usernames='$username'");
        if($stmt->num_rows>0) {
            echo "user already exist";
        } else {
            $user = $conn->prepare("INSERT INTO users(usernames, password) VALUES (? , ?)");
            $user->bind_param("ss", $username, $password);

                 if($user->execute()) {
           $_SESSION['msg'] = "Register successfully";
        }else {
            echo "Register fail;";
        }
        header("location:login.php");
        }

    }
    ?>

    <div class="container py-5">
        <h3 class="text-center mb-5">Register</h3>

        <form method="post" style="max-width: 500px;" class="mx-auto">
            
            <div class="mb-3">
                <label class="form-lable">Username</label>
                <input type="text" class="form-control" name="username">
            </div>

            <div class="mb-3">
                <label class="form-lable">Password</label>
                <input type="password" class="form-control" name="password">
            </div>
            <button class="btn btn-success w-100" type="submit" name="submit">Register</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>