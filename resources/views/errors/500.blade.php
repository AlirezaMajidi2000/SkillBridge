
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 | خطای داخلی سرور - آژمان</title>

    <style>
        @font-face {
            font-family: 'IRANYekan';
            src: url('assets/fonts/IRANYekanX-Regular.woff2') format('woff2');
            font-weight: 400;
        }

        @font-face {
            font-family: 'IRANYekan';
            src: url('assets/fonts/IRANYekanX-Bold.woff2') format('woff2');
            font-weight: 700;
        }

        :root {
            --primary: #20686c;
            --deep: #005236;
            --mint: #6bc4a6;
            --orange: #fe982a;
            --copper: #bc4f07;
            --bg: #f4f7f6;
            --text: #263b38;
            --muted: #82918d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            font-family: 'IRANYekan', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .header {
            width: 100%;
            padding: 24px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--deep);
            color: white;
        }

        .brand-icon svg {
            width: 25px;
            height: 25px;
        }

        .brand-name {
            color: var(--deep);
            font-size: 19px;
            font-weight: 700;
        }

        .brand-caption {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
        }

        .header-label {
            color: var(--muted);
            font-size: 12px;
        }

        main {
            flex: 1;
            width: 100%;
            padding: 35px 7% 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-layout {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 55px;
        }

        .illustration {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 0;
        }

        .illustration::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            max-width: 90%;
            max-height: 90%;
            border-radius: 50%;
            background: #e4efeb;
        }

        .illustration svg {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            height: auto;
        }

        .content {
            text-align: right;
        }

        .error-code {
            color: var(--deep);
            font-size: clamp(75px, 10vw, 118px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -5px;
        }

        .error-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 20px 0 16px;
            padding: 7px 13px;
            border-radius: 30px;
            background: #fff0dd;
            color: #bc650c;
            font-size: 12px;
            font-weight: 700;
        }

        .error-label span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--orange);
            animation: blink 1.3s infinite;
        }

        @keyframes blink {
            50% { opacity: .25; }
        }

        h1 {
            margin-bottom: 13px;
            color: var(--deep);
            font-size: clamp(23px, 3vw, 31px);
            line-height: 1.8;
        }

        .description {
            max-width: 420px;
            color: #788781;
            font-size: 14px;
            line-height: 2.2;
        }

        .notice {
            margin-top: 23px;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-right: 3px solid var(--orange);
            border-radius: 8px;
            background: #fff;
            color: #64736e;
            font-size: 12px;
            line-height: 2;
        }

        .notice svg {
            flex-shrink: 0;
            width: 19px;
            margin-top: 3px;
            color: var(--orange);
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            min-height: 47px;
            padding: 0 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            text-decoration: none;
            transition: .2s ease;
        }

        .btn-primary {
            background: var(--deep);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .btn-secondary {
            border: 1px solid #dce5e1;
            background: transparent;
            color: #62736c;
        }

        .btn-secondary:hover {
            background: white;
        }

        footer {
            padding: 19px 7%;
            border-top: 1px solid #e6ece9;
            color: #96a39e;
            text-align: center;
            font-size: 11px;
        }

        @media (max-width: 760px) {
            .header {
                padding: 18px 5%;
            }

            .header-label {
                display: none;
            }

            main {
                padding: 20px 6% 45px;
            }

            .error-layout {
                grid-template-columns: 1fr;
                gap: 5px;
                max-width: 480px;
            }

            .illustration svg {
                max-width: 310px;
            }

            .illustration::before {
                width: 250px;
                height: 250px;
            }

            .content {
                text-align: center;
            }

            .error-code {
                font-size: 85px;
            }

            .description {
                margin-inline: auto;
            }

            .notice {
                text-align: right;
            }

            .actions {
                justify-content: center;
            }
        }

        @media (max-width: 380px) {
            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="2.5"/>
                <circle cx="5" cy="6" r="2"/>
                <circle cx="19" cy="6" r="2"/>
                <circle cx="5" cy="18" r="2"/>
                <circle cx="19" cy="18" r="2"/>
                <path d="M7 7.5 10 10M17 7.5 14 10M7 16.5 10 14M17 16.5 14 14"/>
            </svg>
        </div>

        <div>
            <div class="brand-name">آژمان</div>
            <span class="brand-caption">سامانه دیدار فناورانه</span>
        </div>
    </div>

    <span class="header-label">مرکز پشتیبانی آژمان</span>
</header>

<main>
    <section class="error-layout">

        <div class="illustration">
            <svg viewBox="0 0 440 400" fill="none"
                 xmlns="http://www.w3.org/2000/svg">

                <!-- Ground shadow -->
                <ellipse cx="220" cy="350" rx="165" ry="16"
                         fill="#C9DDD5" opacity=".65"/>

                <!-- Server rack body -->
                <rect x="111" y="45" width="218" height="296"
                      rx="15" fill="#20686C"/>

                <rect x="122" y="56" width="196" height="274"
                      rx="10" stroke="#6BC4A6"
                      stroke-width="2" opacity=".5"/>

                <!-- Server unit 1 -->
                <rect x="139" y="75" width="162" height="68"
                      rx="8" fill="#005236"/>

                <rect x="153" y="90" width="77" height="7"
                      rx="3.5" fill="#6BC4A6" opacity=".65"/>

                <rect x="153" y="105" width="54" height="7"
                      rx="3.5" fill="#6BC4A6" opacity=".35"/>

                <circle cx="273" cy="108" r="7" fill="#FE982A"/>
                <circle cx="273" cy="108" r="3" fill="#fff"/>

                <!-- Server unit 2 -->
                <rect x="139" y="153" width="162" height="68"
                      rx="8" fill="#005236"/>

                <rect x="153" y="168" width="77" height="7"
                      rx="3.5" fill="#6BC4A6" opacity=".65"/>

                <rect x="153" y="183" width="54" height="7"
                      rx="3.5" fill="#6BC4A6" opacity=".35"/>

                <circle cx="273" cy="186" r="7" fill="#FE982A"/>

                <!-- Server unit 3 - malfunction -->
                <rect x="139" y="231" width="162" height="84"
                      rx="8" fill="#005236"/>

                <rect x="153" y="248" width="77" height="7"
                      rx="3.5" fill="#6BC4A6" opacity=".5"/>

                <rect x="153" y="263" width="54" height="7"
                      rx="3.5" fill="#6BC4A6" opacity=".25"/>

                <!-- Broken status -->
                <rect x="245" y="244" width="42" height="42"
                      rx="8" fill="#BC4F07"/>

                <path d="M266 252L256 266H265L261 278L277 261H267L272 252Z"
                      fill="#fff"/>

                <!-- Warning badge -->
                <circle cx="337" cy="75" r="33" fill="#FE982A"/>

                <path d="M337 55V76" stroke="white"
                      stroke-width="5" stroke-linecap="round"/>
                <circle cx="337" cy="88" r="3" fill="white"/>

                <!-- Floating malfunction fragments -->
                <path d="M82 112L97 127L87 140"
                      stroke="#BC4F07" stroke-width="5"
                      stroke-linecap="round" stroke-linejoin="round"/>

                <path d="M347 220L361 205L376 220"
                      stroke="#6BC4A6" stroke-width="4"
                      stroke-linecap="round" stroke-linejoin="round"/>

                <circle cx="75" cy="250" r="7" fill="#FE982A"/>
                <circle cx="365" cy="294" r="5" fill="#20686C"/>

                <!-- Small alert sparks -->
                <path d="M75 174V190M67 182H83"
                      stroke="#FE982A" stroke-width="3"
                      stroke-linecap="round"/>

                <path d="M367 142V156M360 149H374"
                      stroke="#FE982A" stroke-width="3"
                      stroke-linecap="round"/>
            </svg>
        </div>

        <div class="content">
            <div class="error-code">500</div>

            <div class="error-label">
                <span></span>
                INTERNAL SERVER ERROR
            </div>

            <h1>مشکلی در سمت سرور پیش آمده!</h1>

            <p class="description">
                متأسفانه هنگام پردازش درخواست شما، مشکلی در سامانه رخ داده است.
                تیم فنی در حال بررسی اختلال به‌وجودآمده است.
            </p>

            <div class="notice">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11V16M12 7.5V8"/>
                </svg>
                لطفاً چند لحظه صبر کنید و دوباره درخواست خود را ارسال کنید.
            </div>

            <div class="actions">
                <a href="{{ route('logout') }}" class="btn btn-primary"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    بازگشت به صفحه اصلی

                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>


                <a href="/" class="btn btn-secondary">
                    بازگشت به صفحه اصلی
                </a>
            </div>
        </div>

    </section>
</main>

<footer>
    © تمامی حقوق این سامانه متعلق به آژمان است.
</footer>

</body>
</html>
