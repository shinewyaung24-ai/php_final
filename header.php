<?php session_start(); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="product_list.php">Product</a>
                </li>

                <?php if(isset($_SESSION['user'])): ?>
                    <li class="nav-link">
                     <p class="nav-link"><?php echo $_SESSION["user"]?></p>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php?logout" class="nav-link">Logout</a>
                    </li>
                    <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="register.php">Register</a>
                </li> 
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="login.php">Login</a>
                </li>
                <?php endif; ?> 
            </ul>
        </div>
    </div>
</nav>

<?php 
 if(isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
 }
?>