
const firstName = document.querySelector('#firstName');
const lastName = document.querySelector('#lastName');
const userName = document.querySelector('#username');
const phone = document.querySelector('#phone');
const email = document.querySelector('#email');

const password = document.querySelector('#password');
const confirmPassword = document.querySelector('#password_confirmation');

const passwordHint = document.querySelector('.password-hint');

const togglePassword = document.querySelector('#togglePassword');
const confirmTogglePassword = document.querySelector('#togglePassword2');

console.log(togglePassword);
console.log(password);



firstName.addEventListener('input', function () {
    if (!validateInput(firstName.value.trim(), regexPatterns.firstName)) {
        passwordHint.innerHTML = 'نام نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

lastName.addEventListener('input', function () {
    if (!validateInput(lastName.value.trim(), regexPatterns.lastName)) {
        passwordHint.innerHTML = 'نام خانوادگی نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

userName.addEventListener('input', function () {
    if (!validateInput(userName.value.trim(), regexPatterns.username)) {
        passwordHint.innerHTML = 'نام کاربری نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

phone.addEventListener('input', function () {
    if (!validateInput(phone.value.trim(), regexPatterns.phone)) {
        passwordHint.innerHTML = 'شماره موبایل نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

email.addEventListener('input', function () {
    if (!validateInput(email.value.trim(), regexPatterns.email)) {
        passwordHint.innerHTML = 'ایمیل نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

password.addEventListener('input', function () {
    if (!validateInput(password.value, regexPatterns.password)) {
        passwordHint.innerHTML = 'رمز عبور نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

confirmPassword.addEventListener('input', function () {
    if (password.value !== confirmPassword.value) {
        passwordHint.innerHTML = 'رمز عبور نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

// show or hide password

togglePasswordVisibility(togglePassword, password);

togglePasswordVisibility(confirmTogglePassword, confirmPassword);
