
# NexaSoft Technologies

Modern five-page software services website.

## Technology
- PHP 8.2+
- HTML5
- CSS3
- JavaScript
- No database required

## Website Pages
1. Home
2. About Us
3. Services
4. Portfolio
5. Contact

## Local Development

Install PHP 8.2 or later.

Run:

php -S localhost:8000

Open:

http://localhost:8000

## Static Website Build

Run:

php build.php

Generated files are available inside:

dist/

## PHP Hosting

1. Upload the project files to your hosting account.
2. Place index.php in the public web directory.
3. Ensure PHP 8.2+ is enabled.
4. Open your website domain.

## GitHub Pages

1. Create a GitHub repository.
2. Upload the complete source project.
3. Push the code to the main branch.
4. Open repository Settings.
5. Select Pages.
6. Set deployment source to GitHub Actions.
7. Push a commit to trigger deployment.

GitHub Actions automatically generates and deploys dist/.

## Cloudflare Pages / Netlify

Build the static website using:

php build.php

Deploy the contents of dist/ as the published directory.

## Contact Configuration

Update the following in includes/config.php:

CONTACT_EMAIL
CONTACT_PHONE

Also update the recipient email in assets/js/main.js.

## Important

PHP is executed only on PHP-enabled servers.
Static hosting runs the generated HTML, CSS and JavaScript.
The contact form requires an email client or a connected
form backend to deliver enquiries.
