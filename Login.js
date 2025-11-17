const container = document.querySelector('.container');
const registerBtn = document.querySelector('.register-btn');
const loginBtn = document.querySelector('.login-btn');

registerBtn.addEventListener('click', () => {
    container.classList.add('active');

});

loginBtn.addEventListener('click', () => {
    container.classList.remove('active');

});
// Registration Form Submission
document.querySelector('.register-btn').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission
    const formData = new FormData(this);

    fetch('register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        if(data.includes("successful")) {
            // Redirect or clear fields
            this.reset();
        }
    });
});

// Login Form Submission
document.querySelector('.login-btn').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission
    const formData = new FormData(this);

    fetch('Login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        if(data.includes("successful")) {
            // Redirect or perform actions after login
        }
    });
});

