function initAdminProfile() {

    const form = document.querySelector('#adminProfileForm');

    if (!form) {
        return;
    }

    const firstName = document.querySelector('.admin_first_name');
    const lastName = document.querySelector('.admin_last_name');
    const email = document.querySelector('.admin_email');
    const phone = document.querySelector('.admin_phone');
    const username = document.querySelector('.admin_username');
    const password = document.querySelector('.admin_password');
    const passwordConfirm = document.querySelector('.admin_password_confirm');

    const saveButton = document.querySelector('.admin_save');
    const cancelButton = document.querySelector('.admin_cancel');

    const displayName = document.querySelector('.admin_display_name');
    const displayEmail = document.querySelector('.admin_display_email');
    const displayUsername = document.querySelector('.admin_display_username');
    const avatar = document.querySelector('.admin_avatar');
    const updatedAt = document.querySelector('.admin_updated_at');

    const fields = {
        first_name: {
            input: firstName,
            message: document.querySelector('.admin_first_name_msg')
        },
        last_name: {
            input: lastName,
            message: document.querySelector('.admin_last_name_msg')
        },
        email: {
            input: email,
            message: document.querySelector('.admin_email_msg')
        },
        phone: {
            input: phone,
            message: document.querySelector('.admin_phone_msg')
        },
        username: {
            input: username,
            message: document.querySelector('.admin_username_msg')
        },
        password: {
            input: password,
            message: document.querySelector('.admin_password_msg')
        },
        password_confirmation: {
            input: passwordConfirm,
            message: document.querySelector('.admin_password_confirm_msg')
        }
    };

    let initialValues = {
        first_name: firstName.value,
        last_name: lastName.value,
        email: email.value,
        phone: phone.value,
        username: username ? username.value : ''
    };

    function showError(field, message) {
        const item = fields[field];

        if (!item || !item.message) {
            return;
        }

        item.message.textContent = message;
        item.message.style.color = 'var(--danger)';
    }

    function clearError(field) {
        const item = fields[field];

        if (item && item.message) {
            item.message.textContent = '';
        }
    }

    function clearAllErrors() {
        Object.keys(fields).forEach(clearError);
    }

    function validateName(field, input) {
        const value = input.value.trim();

        if (!value) {
            showError(field, 'این فیلد الزامی است.');
            return false;
        }

        if (value.length > 255) {
            showError(field, 'تعداد کاراکترها نباید بیشتر از ۲۵۵ باشد.');
            return false;
        }

        clearError(field);
        return true;
    }

    function validateEmail() {
        const value = email.value.trim();
        const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!value) {
            showError('email', 'وارد کردن ایمیل الزامی است.');
            return false;
        }

        if (!pattern.test(value)) {
            showError('email', 'فرمت ایمیل معتبر نیست.');
            return false;
        }

        clearError('email');
        return true;
    }

    function validatePhone() {
        const value = phone.value.trim();
        const pattern = /^[0-9۰-۹٠-٩+\-\s()]{7,20}$/;

        if (value && !pattern.test(value)) {
            showError('phone', 'شماره تماس معتبر نیست.');
            return false;
        }

        clearError('phone');
        return true;
    }

    function validateUsername() {
        if (!username) {
            return true;
        }

        const value = username.value.trim();
        const pattern = /^[a-zA-Z0-9._-]{3,50}$/;

        if (!value) {
            showError('username', 'وارد کردن نام کاربری الزامی است.');
            return false;
        }

        if (!pattern.test(value)) {
            showError('username', 'نام کاربری باید بین ۳ تا ۵۰ کاراکتر و شامل حروف انگلیسی، عدد، نقطه، خط تیره یا زیرخط باشد.');
            return false;
        }

        clearError('username');
        return true;
    }

    function validatePassword() {
        const value = password.value;

        if (!value) {
            clearError('password');
            return true;
        }

        if (value.length < 8) {
            showError('password', 'رمز عبور باید حداقل ۸ کاراکتر باشد.');
            return false;
        }

        clearError('password');
        return true;
    }

    function validatePasswordConfirm() {
        const value = password.value;
        const confirmation = passwordConfirm.value;

        if (!value && !confirmation) {
            clearError('password_confirmation');
            return true;
        }

        if (!confirmation) {
            showError('password_confirmation', 'تکرار رمز عبور را وارد کنید.');
            return false;
        }

        if (value !== confirmation) {
            showError('password_confirmation', 'رمز عبور و تکرار آن یکسان نیستند.');
            return false;
        }

        clearError('password_confirmation');
        return true;
    }

    function validateForm() {

        return [
            validateName('first_name', firstName),
            validateName('last_name', lastName),
            validateEmail(),
            validatePhone(),
            validateUsername(),
            validatePassword(),
            validatePasswordConfirm()
        ].every(Boolean);

    }

    firstName.addEventListener('input', () => {
        validateName('first_name', firstName);
    });

    lastName.addEventListener('input', () => {
        validateName('last_name', lastName);
    });

    email.addEventListener('input', validateEmail);
    phone.addEventListener('input', validatePhone);

    if (username) {
        username.addEventListener('input', validateUsername);
    }

    password.addEventListener('input', function () {
        validatePassword();
        validatePasswordConfirm();
    });

    passwordConfirm.addEventListener('input', validatePasswordConfirm);

    document.querySelectorAll('.toggle-password').forEach(button => {

        button.addEventListener('click', function () {

            const input = this.closest('.password-wrapper').querySelector('input');
            const icon = this.querySelector('i');

            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';

            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);

            this.setAttribute(
                'aria-label',
                isHidden ? 'مخفی کردن رمز عبور' : 'نمایش رمز عبور'
            );

        });

    });

    function resetPasswordFields() {

        password.value = '';
        passwordConfirm.value = '';

        document.querySelectorAll('.password-wrapper input').forEach(input => {
            input.type = 'password';
        });

        document.querySelectorAll('.toggle-password i').forEach(icon => {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        });

    }

    function updateProfileCard(admin) {

        const fullName = `${admin.first_name} ${admin.last_name}`.trim();

        if (displayName) {
            displayName.textContent = fullName;
        }

        if (displayEmail) {
            displayEmail.textContent = admin.email;
        }

        if (displayUsername && admin.username !== undefined) {
            displayUsername.textContent = admin.username || '';
        }

        if (avatar) {
            avatar.textContent = admin.first_name.trim().charAt(0) || 'م';
        }

        if (updatedAt && admin.updated_at) {
            updatedAt.textContent = admin.updated_at;
        }

    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        clearAllErrors();

        if (!validateForm()) {
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'در حال ذخیره...';

        try {

            const formData = new FormData(form);

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const result = await response.json();

            if (response.status === 422) {

                if (result.errors) {
                    Object.entries(result.errors).forEach(([field, messages]) => {
                        showError(field, messages[0]);
                    });
                }

                return;
            }

            if (response.status === 401 || response.status === 419) {
                alert('نشست شما منقضی شده است. صفحه را تازه‌سازی و دوباره وارد شوید.');
                return;
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'ذخیره اطلاعات با خطا مواجه شد.');
            }

            const admin = result.admin;

            firstName.value = admin.first_name;
            lastName.value = admin.last_name;
            email.value = admin.email;
            phone.value = admin.phone ?? '';

            if (username && admin.username !== undefined) {
                username.value = admin.username ?? '';
            }

            initialValues = {
                first_name: admin.first_name,
                last_name: admin.last_name,
                email: admin.email,
                phone: admin.phone ?? '',
                username: admin.username ?? ''
            };

            updateProfileCard(admin);

            resetPasswordFields();
            clearAllErrors();

            alert(result.message || 'اطلاعات با موفقیت ذخیره شد.');

        } catch (error) {

            console.error('Admin profile update error:', error);
            alert(error.message || 'ارتباط با سرور برقرار نشد.');

        } finally {

            saveButton.disabled = false;
            saveButton.textContent = 'ذخیره تغییرات';

        }

    });

    cancelButton.addEventListener('click', function () {

        firstName.value = initialValues.first_name;
        lastName.value = initialValues.last_name;
        email.value = initialValues.email;
        phone.value = initialValues.phone;

        if (username) {
            username.value = initialValues.username;
        }

        resetPasswordFields();
        clearAllErrors();

    });

}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAdminProfile);
} else {
    initAdminProfile();
}
