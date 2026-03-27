<?php

require "./functions/connection.php";
require "./functions/error.php";

$query = "select * from cats";
$run = mysqli_query($conn, $query);
$cats = mysqli_fetch_all($run, MYSQLI_ASSOC);
?>
        
        
        <main class="admin-content">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Create New Product</h1>
                        <small class="text-muted">Static form to demonstrate how a user creation flow would look.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset (UI)
                        </button>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body">
                        <form method="POST" action="./functions/products/insert.php" enctype="multipart/form-data">
                            <div class="row g-3">


                            <!-- name -->
                                <div class="col-md-6">
                                    <label for="userName" class="form-label">Product Name</label>
                                    <input name="name" type="text" class="form-control" id="userName" placeholder="Product Name">
                                    <?php displayError('name') ?>
                                </div>

                                <!-- price  -->
                                <div class="col-md-6">
                                    <label for="price" class="form-label">Product Price</label>
                                    <input name="price" type="number" class="form-control" id="price" placeholder="Product Price">
                                 <?php displayError('price') ?>
                                </div>



                                                                <!-- Sale  -->
                                <div class="col-md-6">
                                    <label for="Sale" class="form-label">Product Sale</label>
                                    <input name="sale"  type="number" class="form-control" id="Sale" placeholder="Product Sale">
                                 <?php displayError('sale') ?>
                                </div>



                                                                <!-- Count  -->
                                <div class="col-md-6">
                                    <label for="Count" class="form-label">Product Count</label>
                                    <input name="count" type="number" class="form-control" id="Count" placeholder="Product Count">
                                     <?php displayError('count') ?>
                                </div>




                                <!-- category  -->

                                <div class="col-md-4">
                                    <label for="userRole" class="form-label">Role</label>
                                    <select id="userRole" class="form-select" name="cat_id">
                                    <?php foreach($cats as $key => $value) { ?> 
                                    <option value="<?= $value['id'] ?>"><?= $value['name'] ?></option>
                             <?php } ?>
                                    </select>
                                     <?php displayError('cat_id') ?>
                                </div>


                                <!-- phone -->
                                <div class="col-md-4">
                                    <label for="image" class="form-label">Image (Images)</label>
                                    <input multiple name="img[]" type="file" class="form-control" id="image" >
                               <?php displayError('img'); unset($_SESSION['errors']) ?>
                                </div>
                            
                            </div>
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button  class="btn btn-primary">Create Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>