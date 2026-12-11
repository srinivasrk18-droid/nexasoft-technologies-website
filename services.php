
<?php
$pageTitle = 'Services';
$activePage = 'services.php';
$metaDescription = 'Explore software development, web development, mobile application development and IT consulting services.';
include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">OUR EXPERTISE</span>
        <h1>Technology Services<br><span>Built Around Your Business.</span></h1>
        <p>From initial planning to development and implementation.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="service-grid">
            <?php foreach ($services as $service): ?>
                <article class="service-card service-detail">
                    <span class="service-number">
                        <?= htmlspecialchars($service['icon']) ?>
                    </span>
                    <h3><?= htmlspecialchars($service['title']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <a href="contact.php">Discuss Your Requirements ↗</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">HOW WE WORK</span>
            <h2>From Concept To Completion</h2>
        </div>

        <div class="process-grid">
            <div><strong>01</strong><h3>Discover</h3><p>Understand your goals and requirements.</p></div>
            <div><strong>02</strong><h3>Plan</h3><p>Define the solution and delivery approach.</p></div>
            <div><strong>03</strong><h3>Develop</h3><p>Build and validate the solution.</p></div>
            <div><strong>04</strong><h3>Deliver</h3><p>Deploy and support your solution.</p></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
