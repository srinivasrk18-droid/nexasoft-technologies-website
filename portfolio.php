
<?php
$pageTitle = 'Portfolio';
$activePage = 'portfolio.php';
$metaDescription = 'Explore illustrative solution concepts from NexaSoft Technologies.';
include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">OUR WORK</span>
        <h1>Ideas Into <span>Digital Experiences.</span></h1>
        <p>Explore examples of the types of solutions we can build.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="portfolio-grid">
            <article class="portfolio-card">
                <div class="portfolio-art art-one">
                    <span>BUSINESS</span>
                    <strong>01</strong>
                </div>
                <div class="portfolio-info">
                    <span class="eyebrow">SOFTWARE DEVELOPMENT</span>
                    <h3>Business Management Platform</h3>
                    <p>A concept for streamlining business operations and workflows.</p>
                    <small>PHP · MySQL · JavaScript</small>
                </div>
            </article>

            <article class="portfolio-card">
                <div class="portfolio-art art-two">
                    <span>DIGITAL COMMERCE</span>
                    <strong>02</strong>
                </div>
                <div class="portfolio-info">
                    <span class="eyebrow">WEB DEVELOPMENT</span>
                    <h3>E-commerce Experience</h3>
                    <p>A concept for a modern digital shopping platform.</p>
                    <small>HTML · CSS · JavaScript</small>
                </div>
            </article>

            <article class="portfolio-card">
                <div class="portfolio-art art-three">
                    <span>MOBILE</span>
                    <strong>03</strong>
                </div>
                <div class="portfolio-info">
                    <span class="eyebrow">MOBILE APPLICATION</span>
                    <h3>Customer Mobile Application</h3>
                    <p>A concept for customer engagement and mobile services.</p>
                    <small>Mobile · API · Cloud</small>
                </div>
            </article>
        </div>

        <p class="portfolio-note">
            Note: These are illustrative portfolio concepts,
            not representations of completed client projects.
        </p>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Let's Create Your Next Digital Solution.</h2>
        <a href="contact.php" class="button button-light">Start a Conversation ↗</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
