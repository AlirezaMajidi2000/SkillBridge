
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ایجاد حساب کاربری</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/icon/FontAwesome.Pro.6.5.2/css/all.css') }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
</head>

<body class="font-IRANYekan">

<main class="page-wrapper">

    <div class="register-container">

        <!-- FORM SECTION -->

        <section class="form-section">

            <div class="brand">

                <div class="brand-logo">B</div>

                <div class="brand-info">
                    <h3 class="font-YekanBakh">Brand Name</h3>
                    <span>سامانه یکپارچه خدمات</span>
                </div>

            </div>

            <div class="form-heading font-YekanBakh">

                <h1 class="font-YekanBakh">ایجاد حساب کاربری</h1>

                <p class="font-IRANYekan">
                    برای شروع، اطلاعات خود را وارد کنید و حساب کاربری
                    جدیدتان را بسازید.
                </p>

            </div>

            <!-- Validation Errors -->

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <!-- REGISTER FORM -->

            <form
                class="register-form"
                action="{{ route('register') }}"
                method="POST"
            >

                @csrf

                <!-- First Name & Last Name -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="firstName" class="font-YekanBakh">
                            نام
                        </label>

                        <input
                            type="text"
                            id="firstName"
                            name="firstName"
                            value="{{ old('firstName') }}"
                            placeholder="نام خود را وارد کنید"
                            autocomplete="given-name"
                            required
                            minlength="2"
                            maxlength="50"
                        >

                    </div>

                    <div class="form-group">

                        <label for="lastName" class="font-YekanBakh">
                            نام خانوادگی
                        </label>

                        <input
                            type="text"
                            id="lastName"
                            name="lastName"
                            value="{{ old('lastName') }}"
                            placeholder="نام خانوادگی خود را وارد کنید"
                            autocomplete="family-name"
                            required
                            minlength="2"
                            maxlength="70"
                        >

                    </div>

                </div>

                <!-- Username -->

                <div class="form-group">

                    <label for="username" class="font-YekanBakh">
                        نام کاربری
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="نام کاربری خود را وارد کنید"
                        autocomplete="username"
                        required
                        minlength="3"
                        maxlength="20"
                        pattern="[a-zA-Z0-9_-]+"
                        title="نام کاربری فقط می‌تواند شامل حروف انگلیسی، اعداد، خط تیره و زیرخط باشد."
                    >

                </div>

                <!-- Phone -->

                <div class="form-group">

                    <label for="phone" class="font-YekanBakh">
                        شماره موبایل
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="09123456789"
                        autocomplete="tel"
                        required
                        minlength="11"
                        maxlength="11"
                        pattern="09[0-9]{9}"
                    >

                </div>

                <!-- Email -->

                <div class="form-group">

                    <label for="email" class="font-YekanBakh">
                        آدرس ایمیل
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="example@email.com"
                        autocomplete="email"
                        required
                        minlength="6"
                        maxlength="254"
                    >

                </div>


                <!-- Role -->

                <div class="form-group">

                    <label for="role" class="font-YekanBakh">
                        نوع حساب کاربری
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                    >
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>
                            نوع حساب کاربری خود را انتخاب کنید
                        </option>

                        <option value="Specialist" {{ old('role') == 'Specialist' ? 'selected' : '' }}>
                            متخصص
                        </option>

                        <option value="CompanyAdmin" {{ old('role') == 'CompanyAdmin' ? 'selected' : '' }}>
                            مدیر شرکت
                        </option>

                    </select>

                </div>


                <!-- Password & Password Confirmation -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="password" class="font-YekanBakh">
                            رمز عبور
                        </label>

                        <div class="login_input_box">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="رمز عبور خود را وارد کنید"
                                autocomplete="new-password"
                                required
                                minlength="8"
                                maxlength="64"
                            >

                            <button
                                type="button"
                                class="toggle_password"
                                id="togglePassword"
                                aria-label="نمایش رمز عبور"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="password_confirmation" class="font-YekanBakh">
                            تکرار رمز عبور
                        </label>

                        <div class="login_input_box">

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="رمز عبور را تکرار کنید"
                                autocomplete="new-password"
                                required
                                minlength="8"
                                maxlength="64"
                            >

                            <button
                                type="button"
                                class="toggle_password"
                                id="togglePassword2"
                                aria-label="نمایش رمز عبور"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                    </div>

                </div>

                <p class="password-hint"></p>

                <!-- Terms -->

                <div class="terms">

                    <input
                        type="checkbox"
                        id="terms"
                        name="terms"
                        value="1"
                        required
                    >

                    <label for="terms">

                        با

                        <a href="#">قوانین و مقررات</a>

                        و

                        <a href="#">حریم خصوصی</a>

                        موافقم.

                    </label>

                </div>

                <!-- Submit -->

                <button
                    type="submit"
                    class="register-button"
                >
                    ایجاد حساب کاربری
                </button>

            </form>

            <!-- Login Link -->

            <div class="login-link">

                قبلاً ثبت‌نام کرده‌اید؟

                <a href="{{ route('login') }}">
                    وارد حساب خود شوید
                </a>

            </div>

        </section>

        <!-- VISUAL SECTION -->

        <section class="visual-section">

            <div class="visual-top">

                <div class="welcome-badge">

                    <span class="welcome-dot"></span>

                    به خانواده ما خوش آمدید

                </div>

            </div>

            <div class="visual-content">

                <h2 class="font-YekanBakh">

                    یک قدم برای شروع،

                    <br>

                    <span>یک مسیر برای رشد.</span>

                </h2>

                <p>

                    حساب کاربری خود را بسازید و به دنیایی از امکانات،
                    خدمات و فرصت‌های جدید دسترسی پیدا کنید.
                    تجربه‌ای ساده، سریع و مطمئن در انتظار شماست.

                </p>

                <!-- Decorative Card -->

                <div class="decorative-card">

                    <div class="decorative-card-header">

                        <span>تجربه‌ای ساده و هوشمند</span>

                        <div class="decorative-card-icon">
                            ✓
                        </div>

                    </div>

                    <div class="decorative-lines">

                        <div class="decorative-line">
                            <span></span>
                        </div>

                        <div class="decorative-line">
                            <span></span>
                        </div>

                        <div class="decorative-line">
                            <span></span>
                        </div>

                    </div>

                </div>

            </div>

            <div class="visual-footer">

                <span class="footer-accent"></span>

                تجربه‌ای متفاوت، شروعی تازه

            </div>

        </section>

    </div>

</main>

<!-- JavaScript -->

<script src="{{ asset('assets/js/archive.js') }}" defer></script>
<script src="{{ asset('assets/js/login.js') }}" defer></script>

</body>
</html>
