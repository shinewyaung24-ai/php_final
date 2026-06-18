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
            $username = $_POST['usernames'];
            $password = $_POST['password'];

            $stmt = $conn->prepare("SELECT * FROM  users WHERE usernames=?");
            $stmt->bind_param("s", $username );

            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result-> fetch_assoc();

            if($user && password_verify($password, $user['password'])) {
                $_SESSION['msg'] = "Login Successful";
                $_SESSION['user'] = $user['usernames'];
                header("location:index.php");
                
            }else {
                echo "Invalid usernames or password"; 
            }

        }
    ?>

    <div class="container">
        <h4 class="text-center my-5">Login</h4>

        <form method="post" style="max-width: 500px; padding: 1rem;" class="mx-auto" ;>
            
            <div class="mb-3">
                <label class="form-lable">Username</label>
                <input type="text" class="form-control" name="usernames" required>
            </div>

            <div class="mb-3">
                <label class="form-lable">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <button class="btn btn-success w-100" type="submit" name="submit" required>Login</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>