const darkModeButton = document.getElementById('dark-mode-button');

function updateDarkModeButton() {
    if (darkModeButton) {
        const isDarkMode = document.body.classList.contains('dark-mode');
        darkModeButton.textContent = isDarkMode ? '☀︎' : '☾';
        darkModeButton.setAttribute('aria-label', isDarkMode ? 'Enable light mode' : 'Enable dark mode');
        darkModeButton.title = isDarkMode ? 'Enable light mode' : 'Enable dark mode';
    }
}

if (localStorage.getItem('darkMode') === 'enabled') {
    document.body.classList.add('dark-mode');
}

if (darkModeButton) {
    updateDarkModeButton();

    darkModeButton.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        const mode = document.body.classList.contains('dark-mode') ? 'enabled' : 'disabled';
        localStorage.setItem('darkMode', mode);
        updateDarkModeButton();
    });
}

const contactForm = document.getElementById('contact-form');
const formMessage = document.getElementById('form-message');

if (contactForm) {
    contactForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();

        formMessage.className = '';

        if (!name || !email || !message) {
            formMessage.textContent = 'Please fill in all fields';
            formMessage.classList.add('error');
            return;
        }

        formMessage.textContent = 'Message sent successfully';
        formMessage.classList.add('success');
        contactForm.reset();
    });
}

const profileImage = document.getElementById('profile-image');
const hidePhotoButton = document.getElementById('hide-photo-button');
const showPhotoButton = document.getElementById('show-photo-button');

if (profileImage && hidePhotoButton && showPhotoButton) {
    hidePhotoButton.addEventListener('click', () => {
        profileImage.style.display = 'none';
    });

    showPhotoButton.addEventListener('click', () => {
        profileImage.style.display = 'block';
    });
}