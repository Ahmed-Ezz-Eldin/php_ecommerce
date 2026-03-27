
<?php 
include "layout/sidebar.php";
require 'functions/connection.php';
$query = "select * from messages order by `id` desc";
$run = mysqli_query($conn, $query);
$messages = mysqli_fetch_all($run, MYSQLI_ASSOC);

?>


<div class="admin-main">
    <header class="admin-topbar d-flex justify-content-between align-items-center">
        <button class="btn btn-sm btn-outline-secondary admin-sidebar-toggle" type="button">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-sm-inline">Users Management</span>
            <div class="user-pill d-flex align-items-center">
                <span class="badge bg-primary-subtle text-primary me-2">BA</span>
                <span>Admin User</span>
            </div>
        </div>
    </header>

          <main class="admin-content">

                <!-- Recent orders table -->
                <div class="card admin-table-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h6 mb-0">Recent Orders</h2>
                            <small class="text-muted">Static sample orders &mdash; for layout only</small>
                        </div>
                        <a href="orders.html" class="btn btn-sm btn-outline-primary">View all</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Message</th>
                                        <th scope="col" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  <?php foreach($messages as $k => $val){?>
                                    <tr>
                                        <td><?= ++$k?></td>
                                        <td><?= $val['name'] ?></td>
                                        <td><?= $val['email'] ?></td>
                                        <td><span class="badge badge-soft-success"><?= $val['phone'] ?></span></td>
                                       <td class="td-msg">
                                        <span class="badge <?= $val['view'] == 1 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                                            <?= $val['view'] == 1 ? "Read" : "Unread" ?>
                                        </span>
                                        </td>
                                    <td>
    <?php 
        $words = explode(" ", $val['message']); 
        if (count($words) > 4) {
            echo implode(" ", array_slice($words, 0, 4)) . " ...";
        } else {
            echo $val['message'];
        }
    ?>
</td>

                                        <td class="text-end">
                                            <?php include "./views/messages/modal.php" ?>
                                            <!-- <button class="btn btn-sm btn-outline-secondary">View</button> -->
                                        </td>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
</div>

<?php include "layout/footer.php" ?>
