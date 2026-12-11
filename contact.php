
<?php
$pageTitle = 'Contact Us';
$activePage = 'contact.php';
$metaDescription = 'Contact NexaSoft Technologies to discuss your software development requirements.';
include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">GET IN TOUCH</span>
        <h1>Let's Build Something <span>Great Together.</span></h1>
        <p>Tell us about your project, requirements or business goals.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">

        <div class="contact-information">
            <span class="eyebrow">CONTACT OUR TEAM</span>
            <h2>Start A Conversation</h2>
            <p>We would be happy to hear about your technology needs.</p>

            <div class="contact-detail">
                <strong>Email</strong>
                <p><?= htmlspecialchars(CONTACT_EMAIL) ?></p>
            </div>

            <div class="contact-detail">
                <strong>Phone</strong>
                <p><?= htmlspecialchars(CONTACT_PHONE) ?></p>
            </div>
        </div>

        <form class="contact-form" id="contactForm">
            <h2>Send An Enquiry</h2>

            <label for="name">Full Name</label>
            <input id="name" name="name" required
                   placeholder="Enter your name">

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" required
                   placeholder="Enter your email">

            <label for="service">Service Required</label>
            <select id="service" name="service" required>
                <option value="">Select a service</option>
                <option>Custom Software Development</option>
                <option>Web Development</option>
                <option>Mobile App Development</option>
                <option>IT Consulting</option>
            </select>

            <label for="message">Project Details</label>
            <textarea id="message" name="message" required
                      placeholder="Tell us about your requirements"></textarea>

            <button class="button" type="submit">
                Send Enquiry ↗
            </button>

            <p class="form-message" id="formMessage" role="status"></p>
        </form>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
