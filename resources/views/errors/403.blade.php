
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 | دسترسی غیرمجاز - آژمان</title>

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
            min-width: 0;
            display: flex;
            justify-content: center;
            align-items: center;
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
            max-width: 430px;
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
            color: #fff;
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
            background: #fff;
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
                max-width: 300px;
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

                <!-- Ground -->
                <ellipse cx="220" cy="353" rx="155" ry="15"
                         fill="#C9DDD5" opacity=".65"/>

                <!-- Door frame -->
                <rect x="102" y="35" width="236" height="307"
                      rx="13" fill="#D1E2DB"/>

                <!-- Door -->
                <rect x="119" y="51" width="202" height="291"
                      rx="8" fill="#20686C"/>

                <!-- Door inset -->
                <rect x="137" y="70" width="166" height="253"
                      rx="5" stroke="#6BC4A6" stroke-width="2"
                      opacity=".7"/>

                <rect x="151" y="85" width="138" height="95"
                      rx="4" fill="#005236" opacity=".45"/>

                <rect x="151" y="194" width="138" height="111"
                      rx="4" fill="#005236" opacity=".3"/>

                <!-- Door handle -->
                <circle cx="278" cy="212" r="7" fill="#FE982A"/>
                <path d="M278 212H265" stroke="#FE982A"
                      stroke-width="3" stroke-linecap="round"/>

                <!-- Lock body -->
                <rect x="182" y="173" width="76" height="70"
                      rx="13" fill="#F4F7F6"/>

                <path d="M197 174V155C197 128 243 128 243 155V174"
                      stroke="#FE982A" stroke-width="11"
                      stroke-linecap="round"/>

                <circle cx="220" cy="201" r="8" fill="#20686C"/>
                <path d="M220 207V222" stroke="#20686C"
                      stroke-width="6" stroke-linecap="round"/>

                <!-- Warning symbol -->
                <circle cx="346" cy="75" r="29" fill="#FE982A"/>
                <path d="M346 59V78" stroke="white"
                      stroke-width="4" stroke-linecap="round"/>
                <circle cx="346" cy="87" r="2.5" fill="white"/>

                <!-- Decorative elements -->
                <circle cx="78" cy="120" r="5" fill="#6BC4A6"/>
                <circle cx="365" cy="270" r="8" fill="#FE982A" opacity=".8"/>
                <path d="M61 275L76 260L91 275"
                      stroke="#6BC4A6" stroke-width="4"
                      stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M350 137L366 153M366 137L350 153"
                      stroke="#6BC4A6" stroke-width="4"
                      stroke-linecap="round"/>
            </svg>
        </div>

        <div class="content">
            <div class="error-code">403</div>

            <div class="error-label">
                <span></span>
                ACCESS FORBIDDEN
            </div>

            <h1>اوه! اجازه ورود ندارید.</h1>

            <p class="description">
                به نظر می‌رسد شما مجوز دسترسی به این بخش از سامانه را ندارید.
                این صفحه فقط برای کاربران دارای دسترسی مجاز قابل مشاهده است.
            </p>

            <div class="notice">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11V16M12 7.5V8"/>
                </svg>
                در صورت نیاز به دسترسی بیشتر، با مدیر سامانه یا پشتیبانی تماس بگیرید.
            </div>

            <div class="actions">


                <a href="{{ route('logout') }}" class="btn btn-primary"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    بازگشت به صفحه اصلی

                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>


                <a href="javascript:history.back()" class="btn btn-secondary">
                    بازگشت به صفحه قبل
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
