
</main>

<footer class="site-footer">
    <div class="container footer-grid">

        <div>
            <a class="brand footer-brand" href="index.php">
                <span class="brand-mark">N</span>
                <span>Nexa<span class="brand-blue">Soft</span>
                    <small>TECHNOLOGIES</small>
                </span>
            </a>

            <p>
                Engineering digital solutions that help
                businesses innovate, operate and grow.
            </p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="services.php">Services</a>
            <a href="portfolio.php">Portfolio</a>
            <a href="contact.php">Contact</a>
        </div>

        <div>
            <h3>Our Services</h3>
            <a href="services.php">Software Development</a>
            <a href="services.php">Web Development</a>
            <a href="services.php">Mobile Apps</a>
            <a href="services.php">IT Consulting</a>
        </div>

        <div>
            <h3>Contact</h3>
            <p><?= htmlspecialchars(CONTACT_EMAIL) ?></p>
            <p><?= htmlspecialchars(CONTACT_PHONE) ?></p>
            <a href="contact.php">Send an enquiry ↗</a>
        </div>

    </div>

    <div class="container footer-bottom">
        <p>
            © <?= date('Y') ?> NexaSoft Technologies.
            All rights reserved.
        </p>
        <p>Designed for digital innovation.</p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
