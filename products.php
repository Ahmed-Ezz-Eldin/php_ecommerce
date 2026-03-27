<?php include "./layout/navbar.php" ?>
    <main class="page-content">
        <section class="py-4 border-bottom bg-light-subtle">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-1">All Products</h1>
                        <p class="text-muted mb-0">Browse our curated selection of premium products.</p>
                    </div>
                    <div class="mt-3 mt-sm-0">
                        <span class="badge bg-primary-subtle text-primary">Static Demo UI</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <!-- Static filters UI (non-functional) -->
                <div class="row mb-4 g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-start-0" placeholder="Search products (UI only)">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select">
                            <option selected>All Categories</option>
                            <option>Electronics</option>
                            <option>Fashion</option>
                            <option>Accessories</option>
                            <option>Home Office</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select">
                            <option selected>Sort by</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest</option>
                            <option>Popular</option>
                        </select>
                    </div>
                    <div class="col-md-2 text-md-end">
                        <button class="btn btn-outline-secondary w-100 w-md-auto">
                            <i class="bi bi-sliders me-1"></i> Filters
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Product 1 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/18104/pexels-photo.jpg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Laptop">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary-subtle text-primary mb-2">Electronics</span>
                                <h5 class="card-title small-title">Bravo Ultra Laptop 14&quot;</h5>
                                <p class="card-text text-muted mb-2">16GB RAM • 1TB SSD</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$1,499.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.8</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 2 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/788946/pexels-photo-788946.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Camera">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary-subtle text-primary mb-2">Electronics</span>
                                <h5 class="card-title small-title">Mirrorless Camera Pro</h5>
                                <p class="card-text text-muted mb-2">24MP • 4K Video</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$1,099.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.7</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 3 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/845434/pexels-photo-845434.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Phone">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary-subtle text-primary mb-2">Electronics</span>
                                <h5 class="card-title small-title">BravoX Phone 13</h5>
                                <p class="card-text text-muted mb-2">256GB • 5G</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$899.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.9</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 4 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/8454341/pexels-photo-8454341.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Headphones">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary-subtle text-primary mb-2">Accessories</span>
                                <h5 class="card-title small-title">Studio Wireless Headphones</h5>
                                <p class="card-text text-muted mb-2">Active Noise Canceling</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$229.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.6</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 5 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/3739450/pexels-photo-3739450.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Sneakers">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-info-subtle text-info mb-2">Fashion</span>
                                <h5 class="card-title small-title">Bravo Air Sneakers</h5>
                                <p class="card-text text-muted mb-2">Lightweight • Everyday</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$129.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.5</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 6 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/7671166/pexels-photo-7671166.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Smartwatch">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-info-subtle text-info mb-2">Accessories</span>
                                <h5 class="card-title small-title">Bravo Active Watch</h5>
                                <p class="card-text text-muted mb-2">Fitness &amp; Notifications</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$259.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.4</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 7 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/5721906/pexels-photo-5721906.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Backpack">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-info-subtle text-info mb-2">Fashion</span>
                                <h5 class="card-title small-title">Urban Tech Backpack</h5>
                                <p class="card-text text-muted mb-2">Laptop Pocket • Water Resistant</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$89.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.3</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- Product 8 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="https://images.pexels.com/photos/374074/pexels-photo-374074.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="Desk setup">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-success-subtle text-success mb-2">Home Office</span>
                                <h5 class="card-title small-title">Minimal Desk Set</h5>
                                <p class="card-text text-muted mb-2">Keyboard • Mouse • Pad</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$149.00</span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.6</span>
                                </div>
                                <a href="product-details.html" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Static pagination -->
                <nav class="mt-4" aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                        <li class="page-item"><span class="page-link">2</span></li>
                        <li class="page-item"><span class="page-link">3</span></li>
                        <li class="page-item"><span class="page-link">Next</span></li>
                    </ul>
                </nav>
            </div>
        </section>
    </main>

  <?php include "./layout/footer.php" ?>