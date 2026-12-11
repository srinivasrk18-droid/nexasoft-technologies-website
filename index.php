
<?php
$pageTitle = 'Home';
$activePage = 'index.php';
$metaDescription = 'NexaSoft Technologies delivers custom software, web development, mobile applications and IT consulting.';
include 'includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="eyebrow">INNOVATION • TECHNOLOGY • GROWTH</span>

            <h1>
                Building Digital
                <span>Solutions</span>
                For Tomorrow.
            </h1>

            <p>
                We transform business ideas into powerful digital
                experiences through innovative software,
                web and mobile technologies.
            </p>

            <div class="hero-actions">
                <a href="services.php" class="button">
                    Explore Our Services ↗
                </a>
                <a href="contact.php" class="text-link">
                    Start a Project →
                </a>
            </div>

            <div class="hero-trust">
                <span>✓ Business-focused solutions</span>
                <span>✓ Modern technology</span>
                <span>✓ Scalable architecture</span>
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-card">
                <div class="visual-top">
                    <span>✦ DIGITAL INNOVATION</span>
                    <span class="status-dot">●</span>
                </div>

                <div class="code-window">
                    <span class="code-purple">const</span>
                    <span class="code-white"> innovation = {</span>
                    <p> &nbsp; technology: <span>modern</span>,</p>
                    <p> &nbsp; strategy: <span>smart</span>,</p>
                    <p> &nbsp; future: <span>scalable</span></p>
                    <span class="code-white">};</span>
                </div>

                <div class="visual-stats">
                    <div>
                        <strong>01</strong>
                        <small>Innovate</small>
                    </div>
                    <div>
                        <strong>02</strong>
                        <small>Develop</small>
                    </div>
                    <div>
                        <strong>03</strong>
                        <small>Deliver</small>
                    </div>
                </div>
            </div>
            <div class="floating-badge">✦ Built for growth</div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">WHAT WE DO</span>
            <h2>Technology That Moves Your Business Forward</h2>
            <p>Comprehensive technology services for modern businesses.</p>
        </div>

        <div class="service-grid">
            <?php foreach ($services as $service): ?>
                <article class="service-card">
                    <span class="service-number">
                        <?= htmlspecialchars($service['icon']) ?>
                    </span>
                    <h3><?= htmlspecialchars($service['title']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <a href="services.php">Discover More ↗</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container split-section">
        <div>
            <span class="eyebrow">WHY NEXASOFT</span>
            <h2>Your Technology Partner From Idea To Implementation</h2>
            <p>
                We combine business understanding with technical
                expertise to deliver solutions that create lasting value.
            </p>
            <a href="about.php" class="button">Discover Our Company ↗</a>
        </div>

        <div class="benefit-list">
            <div><strong>01</strong><span>Business-oriented development</span></div>
            <div><strong>02</strong><span>Reliable engineering practices</span></div>
            <div><strong>03</strong><span>Scalable digital architecture</span></div>
            <div><strong>04</strong><span>Collaborative delivery approach</span></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <span class="eyebrow">LET'S WORK TOGETHER</span>
        <h2>Have a Great Idea? Let's Build It.</h2>
        <p>Tell us about your business goals and technology requirements.</p>
        <a href="contact.php" class="button button-light">
            Talk to Our Team ↗
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
