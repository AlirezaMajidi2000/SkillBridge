<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#20686c">

    <title>@yield('title', 'فرم پروفایل متخصص | آژمان')</title>

    {{-- استایل اختصاصی فرم متخصص --}}
    <link rel="stylesheet" href="{{ asset('specialist/assets/css/style.css') }}">

    {{-- فونت‌های مشترک سامانه --}}
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">

    {{-- آیکون‌ها --}}
    <link
        rel="stylesheet"
        href="{{ asset('assets/icon/FontAwesome.Pro.6.5.2/css/all.css') }}"
    >

    @stack('styles')
</head>

<body class="font-IRANYekan">

<div class="page-shell">

    {{-- هدر مشترک --}}
    <header class="topbar">

        <a class="brand" href="{{ url('/specialist/profile/step-1') }}">
            <span class="brand-mark">A</span>

            <span>
                    <b>آژمان</b>
                    <small>سامانه دیدار فناورانه زاگرو</small>
                </span>
        </a>

        <span class="secure-note">
                <i></i>
                فرم ثبت پروفایل متخصص
            </span>

    </header>

    {{-- محتوای اصلی هر مرحله --}}
    <main class="main-layout">

        {{-- بخش معرفی سمت راست/چپ بر اساس CSS فعلی --}}
        @yield('intro')

        {{-- فرم اختصاصی هر مرحله --}}
        @yield('content')

    </main>

    {{-- فوتر مشترک --}}
    <footer class="site-footer">
        <span>© آژمان — دیدار فناورانه زاگرو</span>
        <span>فرم ثبت پروفایل متخصصان</span>
    </footer>

</div>

{{-- اسکریپت مشترک قبلی --}}
<script src="{{ asset('assets/js/archive.js') }}"></script>

@stack('scripts')

</body>
</html>
