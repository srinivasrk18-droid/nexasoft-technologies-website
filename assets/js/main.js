
document.addEventListener('DOMContentLoaded', function () {

    // Mobile navigation
    const toggle = document.getElementById('menuToggle');
    const navigation = document.getElementById('navigation');

    if (toggle && navigation) {
        toggle.addEventListener('click', function () {
            const isOpen = navigation.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.textContent = isOpen ? '✕' : '☰';
        });
    }

    // Contact enquiry
    const form = document.getElementById('contactForm');

    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!form.reportValidity()) return;

            const data = new FormData(form);

            const name = data.get('name');
            const email = data.get('email');
            const service = data.get('service');
            const message = data.get('message');

            const subject = encodeURIComponent(
                'Website Enquiry - ' + service
            );

            const body = encodeURIComponent(
                'Name: ' + name + '\n' +
                'Email: ' + email + '\n' +
                'Service: ' + service + '\n\n' +
                'Project Details:\n' + message
            );

            const mailto = 'mailto:hello@example.com' +
                '?subject=' + subject +
                '&body=' + body;

            const status = document.getElementById('formMessage');

            status.textContent =
                'Opening your email application to send the enquiry.';

            window.location.href = mailto;
        });
    }

});
