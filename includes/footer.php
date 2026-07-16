    </div>

    <footer class="bg-dark text-white mt-5">

        <div class="container py-5">

            <div class="row">

                <div class="col-md-4">

                    <h5><?= SITE_NAME ?></h5>

                    <p>
                        Find trusted local businesses across Kenya.
                    </p>

                </div>

                <div class="col-md-4">

                    <h5>Quick Links</h5>

                    <ul class="list-unstyled">

                        <li>
                            <a href="<?= url(); ?>" class="text-white text-decoration-none">
                                Home
                            </a>
                        </li>

                        <li>
                            <a href="<?= url('search.php'); ?>" class="text-white text-decoration-none">
                                Businesses
                            </a>
                        </li>

                        <li>
                            <a href="<?= url('categories.php'); ?>" class="text-white text-decoration-none">
                                Categories
                            </a>
                        </li>

                    </ul>

                </div>

                <div class="col-md-4">

                    <h5>Contact</h5>

                    <p>
    Email:
    <a href="mailto:info@mtaa.co.ke" class="text-white text-decoration-none">
        info@mtaa.co.ke
    </a>
</p>

                    <p>
    Phone:
    <a href="tel:+254700000000" class="text-white text-decoration-none">
        +254 700 000000
    </a>
</p>

                </div>

            </div>

            <hr>

            <div class="text-center">

                &copy; <?= date('Y'); ?>

                <?= SITE_NAME ?>

                All Rights Reserved.

            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
	<script src="<?= url('assets/js/main.js'); ?>"></script>
	<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</body>
</html>