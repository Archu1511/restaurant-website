<!-- app/views/about/index.php -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h1 class="display-4 fw-bold text-primary">About Us</h1>
                <p class="lead text-muted">A taste of tradition, served with love</p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            
            <div class="col-lg-6">
                <h2 class="fw-bold text-accent">Our Story</h2>
                <p class="text-muted fs-5">
                    Founded in <strong>2015</strong>, <em><?= Config::get('site_name', 'Spice Haven') ?></em> began as a small family kitchen with a dream to bring authentic Indian flavors to every table.
                </p>
                <p class="text-muted">
                    Today, we serve over <strong>500 happy customers daily</strong>, blending rich heritage recipes with modern culinary artistry.
                </p>
                <ul class="list-unstyled">
                    <li>Fresh ingredients daily</li>
                    <li>100% vegetarian & vegan options</li>
                    <li>Hand-crafted spices</li>
                    <li>Eco-friendly packaging</li>
                </ul>
            </div>
        </div>

        <div class="row text-center my-5">
            <div class="col-md-3">
                <div class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-primary">500+</h3>
                    <p class="text-muted">Happy Customers Daily</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-primary">50+</h3>
                    <p class="text-muted">Menu Items</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-primary">10</h3>
                    <p class="text-muted">Years of Excellence</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-primary">4.8</h3>
                    <p class="text-muted">Customer Rating</p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="<?= Utility::pathToQuery('/menu') ?>" class="btn btn-primary btn-lg px-5">
                Explore Our Menu
            </a>
        </div>
    </div>
</section>