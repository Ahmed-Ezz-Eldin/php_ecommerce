
<?php
session_start();
require "admin/functions/connection.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bravo - Modern E-Commerce</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
   <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top bravo-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">Bravo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>

<?php 
if(isset($_SESSION['user'])) {
$user_id = $_SESSION['user']['id'];
$query_cart = "select * from cart where `user_id` = $user_id";  
$run_cart = mysqli_query($conn, $query_cart);
$cart = mysqli_fetch_all($run_cart, MYSQLI_ASSOC);
$cart_count = count($cart);
?>
              <li class="nav-item dropdown ms-lg-3 me-lg-2">
        <button class="nav-link position-relative cart-btn border-0 bg-transparent" id="cartDropdown" data-bs-toggle="dropdown">
            <i class="bi bi-cart3 fs-5"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= $cart_count ?>
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow p-3" aria-labelledby="cartDropdown" style="width: 300px;">
            <?php if($cart_count > 0): ?>
                <?php foreach($cart as $item):
                    $pro_id = $item['product_id'];
                    $query_pro = "select * from products where id = $pro_id";
                    $run_pro = mysqli_query($conn, $query_pro);
                    $pro_cart = mysqli_fetch_assoc($run_pro);
                    $img_arr = explode("+", $pro_cart['img']);
                    ?>
                    <li class="mb-2 border-bottom pb-2">
                
<div class="d-flex align-items-center py-2 border-bottom">
    <div class="flex-shrink-0">
        <img src="admin/images/<?= $img_arr[0] ?>" 
             alt="<?= $pro_cart['name'] ?>" 
             class="img-fluid rounded shadow-sm cart-item-img" style="width=50px; height=50px">
    </div>

    <div class="flex-grow-1 ms-3">
        <h6 class="mb-0 text-truncate fw-semibold" style="max-width: 140px;">
            <?= $pro_cart['name'] ?>
        </h6>
        <small class="text-muted d-block">
            <?= $item['count'] ?> × $<?= number_format($pro_cart['price'], 2) ?>
        </small>
    </div>

    <div class="text-end">
        <span class="fw-bold text-primary small">
            $<?= number_format($pro_cart['price'] * $item['count'], 2) ?>
        </span>
    </div>
</div>

                    </li>
                <?php endforeach; ?>
                <li><a href="cart.php" class="btn btn-primary btn-sm w-100 mt-2">View Full Cart</a></li>
            <?php else: ?>
                <li class="text-center py-2">Your cart is empty</li>
            <?php endif; ?>
        </ul>
    </li>
<?php } ?>
                    <li class="nav-item">
                        <?php
                            if(!isset($_SESSION['user'])) {
                        ?>
                        <a href="login.php" class="btn btn-outline-primary ms-lg-2">Login</a>
                        <?php } else { ?>
                            <a href="admin/functions/auth/logoutUser.php" class="btn btn-outline-danger ms-lg-2">Logout</a>
                            <?php } ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>