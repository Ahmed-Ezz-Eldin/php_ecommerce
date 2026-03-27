<?php
require "./functions/error.php";
require "./functions/connection.php";

$id = $_GET['id'];
$query = "select * from users where id=$id";
$run = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($run);

extract($user);

if ($id == $_SESSION["login"]["id"] || $role === "user" || $_SESSION["login"]["role"] === "owner") {

    ?>


    <main class="admin-content">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h5 mb-1">Update User</h1>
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
                <form method="POST" action="./functions/users/update.php">
                    <div class="row g-3">

                        <input type="hidden" name="id" value="<?= $id ?>">

                        <!-- name -->
                        <div class="col-md-6">
                            <label for="userName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="userName" placeholder="Jane Doe" name="name"
                                value="<?= $name ?>" />
                            <?php displayError("name") ?>
                        </div>

                        <!-- email  -->
                        <div class="col-md-6">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" value="<?= $email ?>"
                                placeholder="jane.cooper@example.com" name="email">
                            <?php displayError("email") ?>
                        </div>


                        <!-- role  -->

                        <div class="col-md-4">
                            <label for="userRole" class="form-label">Role</label>
                            <select id="userRole" class="form-select" name="role">
                                <option value="user" <?= ($role == "user") ? "selected" : "" ?>>User</option>
                                <option value="admin" <?= ($role == "admin") ? "selected" : "" ?>>Admin</option>
                                <option value="owner" <?= ($role == "owner") ? "selected" : "" ?>>Owner</option>
                            </select>
                            <?php displayError(errorName: "role") ?>
                        </div>


                        <!--  gender  -->
                        <div class="col-md-4">
                            <label for="userStatus" class="form-label">Gender</label>
                            <select id="userStatus" class="form-select" name="gender">
                                <option value="male" <?= ($gender == "male") ? "selected" : "" ?>>Male</option>
                                <option value="female" <?= ($gender == "female") ? "selected" : "" ?>>Female</option>
                            </select>
                            <?php displayError("gender") ?>
                        </div>


                        <!-- phone -->
                        <div class="col-md-4">
                            <label for="userPhone" class="form-label">Phone (optional)</label>
                            <input type="tel" class="form-control" id="userPhone" value="<?= $phone ?>"
                                placeholder="+1 (000) 000-0000" name="phone">
                            <?php displayError("phone");  ?>
                        </div>




                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary">Cancel</button>
                            <button class="btn btn-primary">Save (UI only)</button>
                        </div>
                </form>
            </div>
        </div>
    </main>

<?php } ?>