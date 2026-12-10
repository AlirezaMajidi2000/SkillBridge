
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="theme-color" content="#20686c" />

    <title>@yield('title', 'فرم ثبت اطلاعات شرکت | آژمان')</title>

    <link rel="stylesheet" href="{{ asset('company/assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icon/FontAwesome.Pro.6.5.2/css/all.css') }}">

    @stack('styles')
</head>

<body class="font-IRANYekan">

<div class="page-shell">

    <header class="topbar">
        <a class="brand" href="{{ url('/company/step1') }}">
            <span class="brand-mark">A</span>
            <span>
                    <b>آژمان</b>
                    <small>سامانه دیدار فناورانه زاگرو</small>
                </span>
        </a>

        <span class="secure-note">
                <i></i>
                فرم ثبت اطلاعات شرکت
            </span>
    </header>

    <main class="main-layout">

        <aside class="intro-panel">

            <div class="eyebrow">ثبت‌نام شرکت‌های فناور</div>

            <h1 class="font-YekanBakh">
                مسیر همکاری<br />
                <em>از اینجا آغاز می‌شود.</em>
            </h1>

            <p>
                اطلاعات شرکت را در چهار گام ثبت کنید تا زمینه‌های همکاری
                با متخصصان شناسایی شود.
            </p>

            <div class="intro-art">
                <span class="orbit orbit-one"></span>
                <span class="orbit orbit-two"></span>
                <span class="art-dot dot-one"></span>
                <span class="art-dot dot-two"></span>
                <span class="art-dot dot-three"></span>

                <div class="art-core">
                    <span>AZ</span>
                </div>
            </div>

            <div class="intro-foot">
                <span class="pulse"></span>
                اطلاعات شما پس از بررسی کارشناس قابل معرفی خواهد بود.
            </div>

        </aside>

        @yield('content')

    </main>

    <footer class="site-footer">
        <span>© آژمان — دیدار فناورانه زاگرو</span>
        <span>فرم ثبت اطلاعات شرکت‌های فناور</span>
    </footer>

</div>

@stack('scripts')

</body>
</html>
