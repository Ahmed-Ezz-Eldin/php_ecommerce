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
                        <form>
                            <div class="row g-3">


                            <!-- name -->
                                <div class="col-md-6">
                                    <label for="userName" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="userName" placeholder="Product Name">
                                </div>

                                <!-- price  -->
                                <div class="col-md-6">
                                    <label for="price" class="form-label">Product Price</label>
                                    <input type="number" class="form-control" id="price" placeholder="Product Price">
                                </div>



                                                                <!-- Sale  -->
                                <div class="col-md-6">
                                    <label for="Sale" class="form-label">Product Sale</label>
                                    <input type="number" class="form-control" id="Sale" placeholder="Product Sale">
                                </div>



                                                                <!-- Count  -->
                                <div class="col-md-6">
                                    <label for="Count" class="form-label">Product Count</label>
                                    <input type="number" class="form-control" id="Count" placeholder="Product Count">
                                </div>




                                <!-- role  -->

                                <!-- <div class="col-md-4">
                                    <label for="userRole" class="form-label">Role</label>
                                    <select id="userRole" class="form-select">
                                        <option >User</option>
                                        <option>Admin</option>
                                        <option>Owner</option>
                                    </select>
                                </div> -->


                                <!-- phone -->
                                <div class="col-md-4">
                                    <label for="image" class="form-label">Image (Images)</label>
                                    <input type="file" class="form-control" id="image" >
                                </div>
                            
                            </div>
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button type="button" class="btn btn-primary">Save (UI only)</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>