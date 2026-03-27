<?php

require "functions/connection.php";
$query = "select * from products";
$run = mysqli_query($conn, $query);
$products = mysqli_fetch_all($run, MYSQLI_ASSOC);


?>
         
         
         
         
         
         <main class="admin-content">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Products</h1>
                        <small class="text-muted">Static listing of products with mock actions.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-sliders me-1"></i> Filters
                        </button>
                        <a href="?product=add" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add Product
                        </a>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Count</th>
                                        <th scope="col">Sale</th>
                                        <th scope="col" class="text-end">Actions</th>
                                    </tr>
                                </thead>
<tbody>
    <?php foreach($products as $product) { 
        // Split the image string into an array
        $imageArray = explode('+', $product['img']);
        $cat_id = $product['cat_id'];
        $select = "select * from cats where id=$cat_id";
        $res = mysqli_query($conn, $select);
        $cat = mysqli_fetch_assoc($res);
   ?>
    <tr>
        <td>
            <div class="d-flex align-items-center">
                <div class="me-2 d-flex">
                    <?php foreach($imageArray as $imgName) { ?>
                        <img src="images/<?= $imgName ?>" alt="Product" class="rounded me-1" style="width: 44px; height: 44px; object-fit: cover;">
                    <?php } ?>
                </div>
                <div>
                    <div class="fw-semibold small"><?= htmlspecialchars($product['name']) ?></div>
                </div>
            </div>
        </td>
        <td><?= $cat['name'] ?></td>
        <td><?= $product['price'] ?></td>
        <td><?= $product['count'] ?></td>
        <td><span class="badge bg-success"><?= $product['sale'] ?></span></td>
        <td class="text-end">
            <a href="?product=edit&id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
            <a href="./functions/products/delete.php?id=<?= $product['id']?>" class="btn btn-sm btn-outline-danger">Delete</a>
        </td>
    </tr>
    <?php } ?>
</tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center small">
                        <span>Showing 5 of 128 products (static)</span>
                        <span class="text-muted">Pagination placeholder</span>
                    </div>
                </div>
        </main>