<?php 

require "./admin/functions/connection.php";

// pagination
if(isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1;
}

$limit = 4;
$offset = ($page - 1) * $limit;

$allProductsQuery = "select id from products"; 
$allProductsRun = mysqli_query($conn, $allProductsQuery);
$totalProductsCount = mysqli_num_rows($allProductsRun);
$lastPage = ceil($totalProductsCount / $limit);
if($page < 1) {
    header("location:index.php?page=1");
    exit();
} elseif($page > $lastPage && $lastPage > 0) {
    header("location:index.php?page=$lastPage");
    exit();
}

$offset = ($page - 1) * $limit;
$query = "select * from products limit $limit offset $offset";
$run = mysqli_query($conn, $query);
$products = mysqli_fetch_all($run, MYSQLI_ASSOC);

?>



    <!-- Navbar -->
<?php include "./layout/navbar.php" ?>

    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Shop Smart. Shop <span class="text-primary">Bravo</span>.</h1>
                    <p class="lead text-muted mb-4">
                        Discover a curated selection of premium electronics, fashion, and lifestyle products in a clean, professional shopping experience.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="products.html" class="btn btn-primary btn-lg px-4">Shop Now</a>
                        <a href="categories.html" class="btn btn-outline-primary btn-lg px-4">Explore Categories</a>
                    </div>
                    <div class="mt-4 d-flex flex-wrap gap-4 hero-stats">
                        <div>
                            <h4 class="fw-bold mb-0">2K+</h4>
                            <small class="text-muted">Premium Products</small>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">4.9/5</h4>
                            <small class="text-muted">Customer Rating</small>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">24/7</h4>
                            <small class="text-muted">Support</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="hero-image-wrapper">
                        <img src="https://images.pexels.com/photos/3945668/pexels-photo-3945668.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Shopping Online" class="img-fluid rounded-4 shadow-lg hero-main-img">
                        <div class="hero-floating-card card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <img src="https://images.pexels.com/photos/404280/pexels-photo-404280.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Headphones" class="rounded me-3 hero-product-thumb">
                                    <div>
                                        <h6 class="mb-1">Wireless Headphones</h6>
                                        <small class="text-muted">Starting at $89.00</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hero-badge card shadow-sm">
                            <div class="card-body py-2 px-3">
                                <small class="text-muted d-block">Secure Checkout</small>
                                <span class="fw-semibold text-success"><i class="bi bi-shield-lock me-1"></i>SSL Encrypted</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 mb-1">Featured Products</h2>
                    <p class="text-muted mb-0">Handpicked products for a premium shopping experience.</p>
                </div>
                <a href="products.html" class="btn btn-outline-primary btn-sm">View All Products</a>
            </div>
            <div class="row g-4">
                <!-- Product Card 1 -->
              <?php foreach($products as $key => $value) { 
                
                $cat_id = $value['cat_id'];
                $select_cat = "select * from cats where id=$cat_id";
                $run_cat = mysqli_query($conn, $select_cat);
                $cat = mysqli_fetch_assoc($run_cat);
                
                $images = explode("+", $value['img']);

                
                ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card product-card h-100">
                        <div class="ratio ratio-4x3">
                            <img src="admin/images/<?=$images[0]?>" class="card-img-top" alt="Premium Laptop">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $value['name'] ?></h5>
                            <p class="card-text text-muted mb-2"><?= $cat['name'] ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold text-primary"><?= $value['price'] ?></span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><?= $value['sale'] ?></span>
                            </div>
                            <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            <?php if(isset($_SESSION['user'])) {?>
    <button product_id="<?= $value["id"]?>" class="btn btn-outline-primary w-100  mt-2 add_cart">Add To Cart</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
              <?php } ?>
    
            </div>

              <!-- Static pagination -->
              <nav class="mt-4" aria-label="Page navigation">
    <ul class="pagination justify-content-center">
        
        <?php if($page > 1): ?>
            <li class="page-item">
                <a href="?page=<?= $page - 1 ?>" class="page-link">Previous</a>
            </li>
        <?php endif; ?>

        <?php 
   
        $start = ($page == 1) ? 1 : $page - 1;
        $end = ($page + 1 > $lastPage) ? $lastPage : $page + 1;

        for($i = $start; $i <= $end; $i++){
        ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a href="?page=<?= $i ?>" class="page-link"><?= $i ?></a>
            </li>
        <?php } ?>

        <?php if($page < $lastPage){?>
            <li class="page-item">
                <a href="?page=<?= $page + 1 ?>" class="page-link">Next</a>
            </li>
        <?php } ?>
        
    </ul>
</nav>
                <!-- end static pagination -->
        </div>
    </section>

    <!-- Promotional Banner -->
    <section class="py-5 promo-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="h3 text-white mb-2">Upgrade Your Workspace</h2>
                    <p class="text-white-50 mb-0">
                        Save up to 30% on premium laptops, monitors, and accessories curated for productivity and comfort.
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <span class="badge bg-light text-primary fw-semibold mb-2">Limited Time Offer</span>
                    <div>
                        <a href="products.html" class="btn btn-light me-2">Browse Deals</a>
                        <a href="contact.html" class="btn btn-outline-light">Talk to Specialist</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- footer -->
<?php include "./layout/footer.php" ?>