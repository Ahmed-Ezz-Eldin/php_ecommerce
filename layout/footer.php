
    <!-- Footer -->
    <footer class="pt-5 pb-3 bg-white border-top">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold text-primary mb-3">Bravo</h5>
                    <p class="text-muted mb-3">
                        Bravo is a modern, design-focused e-commerce experience built for premium brands and thoughtful shoppers.
                    </p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-light text-muted">Secure Payments</span>
                        <span class="badge bg-light text-muted">Fast Shipping</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <h6 class="fw-semibold mb-3">Shop</h6>
                    <ul class="list-unstyled text-muted footer-links">
                        <li><a href="products.html">All Products</a></li>
                        <li><a href="categories.html">Categories</a></li>
                        <li><a href="#">New Arrivals</a></li>
                        <li><a href="#">Best Sellers</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-semibold mb-3">Support</h6>
                    <ul class="list-unstyled text-muted footer-links">
                        <li><a href="contact.html">Contact Us</a></li>
                        <li><a href="#">Shipping &amp; Returns</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-semibold mb-3">Stay Updated</h6>
                    <p class="text-muted mb-3">Get curated product updates and exclusive offers.</p>
                    <form class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email address" aria-label="Email address">
                            <button class="btn btn-primary" type="button">Join</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-3 border-top">
                <p class="text-muted small mb-2 mb-md-0">&copy; 2026 Bravo. All rights reserved.</p>
                <p class="text-muted small mb-0">Designed with passion for modern commerce.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        $(".test").submit(function(e) {
            e.preventDefault();
            let name = $("#contactName").val();
            let email = $("#contactEmail").val();
            let message = $("#contactMessage").val();
            let phone = $("#contactPhone").val();
           
            if(name == ""){
                $("#contactName").attr("placeholder", "Please Enter Your Name");
            }
           
            if(email == ""){
                $("#contactEmail").attr("placeholder", "Please Enter Your Email");
            }
           
            if(phone == ""){
                $("#contactPhone").attr("placeholder", "Please Enter Your Phone");
            }
           
            if(!message){
                $("#contactMessage").attr("placeholder", "Please Enter Your Message");
            }

            if(name && email && phone && message) {
                $.post("./admin/functions/messages/insert.php",
{
                name,
                email,
                phone,
                message
}, function(x) {
    $(".call").html(x);
}
            )
            }

            $(".test")[0].reset();
            setTimeout(() => {
                $(".call").html("");
            }, 2000);
        });
    </script>

    <script>
        $(".add_cart").click(function() {
            let product_id = $(this).attr("product_id");
            $.post("admin/functions/cart/add.php", {
                product_id
            }, function() {
                
            })
        })
    </script>
</body>
</html>


