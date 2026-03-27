<?php
include "layout/sidebar.php";
require "functions/error.php";
require "functions/connection.php";

$query = "select * from cats";
$run = mysqli_query($conn, $query);
$cats = mysqli_fetch_all($run, MYSQLI_ASSOC);

$category = null;

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "SELECT * FROM cats WHERE id = $id";
    $run = mysqli_query($conn,$query);

    $category = mysqli_fetch_assoc($run);
}

$isEdit = isset($category);




?>

<div class="admin-main">
    <header class="admin-topbar d-flex justify-content-between align-items-center">
        <button class="btn btn-sm btn-outline-secondary admin-sidebar-toggle" type="button">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-sm-inline">Categories Management</span>
            <div class="user-pill d-flex align-items-center">
                <span class="badge bg-primary-subtle text-primary me-2">BA</span>
                <span>Admin User</span>
            </div>
        </div>
    </header>

    <main class="admin-content">

        <form class="p-4 bg-white mb-2" method="POST" action="<?= $isEdit ? 'functions/cats/update.php' : 'functions/cats/insert.php' ?>">

        <?php if($isEdit) {?>
        <input type="hidden" name="id" value="<?= $category['id'] ?>">
    <?php } ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <?php displayError('name');
                    unset($_SESSION['errors']) ?>
                    <label for="userName" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="userName" placeholder="Enter category name" name="name" value="<?= $isEdit ? htmlspecialchars($category['name']) : '' ?>">
                </div>

            </div>
            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <button class="btn btn-outline-secondary">Cancel</button>
                <button class="btn btn-primary">
        <?= $isEdit ? 'Update Category' : 'Create Category' ?>
    </button>
            </div>
        </form>


        <div class="card admin-table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">

                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Category</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php foreach ($cats as $key => $value) { ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold small"><?= ++$key ?></div>

                                    </td>
                                    <td><?= $value["name"] ?></td>

                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-secondary me-1"
                                            href="?id=<?= $value['id'] ?>">Edit</a>
<?php @include "./cateModal.php"; ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer small d-flex justify-content-between">
                <span>5 categories configured (static demo).</span>
                <span class="text-muted">Hierarchy &amp; SEO controls placeholder.</span>
            </div>
        </div>
    </main>
</div>
</div>



<?php
include "layout/footer.php";
?>