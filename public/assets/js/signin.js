const userName = document.querySelector('#username')
const password = document.querySelector('#password')
const userNameHint = document.querySelector('#userNameHint')
const passwordHint = document.querySelector('#passwordHint')
const togglePassword = document.querySelector('#togglePassword')

// userName.addEventListener('input', function () {
//     const value = userName.value.trim();

//     const pattern = value.includes('@')
//         ? regexPatterns.email
//         : regexPatterns.phone;

//     if (!validateInput(value, pattern)) {
//         userNameHint.innerHTML = 'ایمیل یا شماره موبایل نامعتبر است';
//         userNameHint.style.color = 'red';
//     } else {
//         userNameHint.innerHTML = '';
//     }
// });

userName.addEventListener('input', function () {
    if (!validateInput(userName.value.trim(), regexPatterns.username)) {
        passwordHint.innerHTML = 'نام کاربری نامعتبر'
        passwordHint.style.color = 'red'
    }else{
        passwordHint.innerHTML = ''
    }
});

password.addEventListener('input', function () {
    const value = password.value.trim();

    if (!validateInput(value, regexPatterns.password)) {
        passwordHint.innerHTML = 'رمز عبور باید حداقل ۸ کاراکتر و شامل حروف کوچک، بزرگ، عدد و کاراکتر خاص باشد';
        passwordHint.style.color = 'red';
    } else {
        passwordHint.innerHTML = '';
    }
});

togglePasswordVisibility(togglePassword, password);

