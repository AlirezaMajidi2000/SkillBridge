const password = document.querySelector('#password')
const passwordConfirm = document.querySelector('#password-confirm')
const togglePassword = document.querySelector('#togglePassword')
const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm')
const passwordHint = document.querySelector('#passwordHint')
const passwordHintConfirm = document.querySelector('#passwordHintConfirm')

togglePasswordVisibility(togglePassword, password);
togglePasswordVisibility(togglePasswordConfirm, passwordConfirm);

password.addEventListener('input', function () {
    if (!validateInput(password.value.trim(), regexPatterns.password)) {
        passwordHint.innerHTML = 'نام کاربری نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

passwordConfirm.addEventListener('input', function () {
    if (!validateInput(passwordConfirm.value.trim(), regexPatterns.password)) {
        passwordHintConfirm.innerHTML = 'نام کاربری نامعتبر'
        passwordHintConfirm.style.color = 'red'
    }else{
        passwordHintConfirm.innerHTML = ''
    }
});
