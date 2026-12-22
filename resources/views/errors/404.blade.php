
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | صفحه پیدا نشد - آژمان</title>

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
            background: #e4f2eb;
            color: var(--deep);
            font-size: 12px;
            font-weight: 700;
        }

        .error-label span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--mint);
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
            border-right: 3px solid var(--mint);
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
            color: var(--primary);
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

                <!-- Background path -->
                <path d="M70 310C115 275 120 225 173 225
                             C230 225 235 285 290 285
                             C335 285 344 245 375 225"
                      stroke="#C1DCD0" stroke-width="5"
                      stroke-linecap="round" stroke-dasharray="8 12"/>

                <!-- Floating location markers -->
                <circle cx="78" cy="113" r="5" fill="#6BC4A6"/>
                <circle cx="357" cy="120" r="7" fill="#FE982A"/>
                <circle cx="80" cy="275" r="4" fill="#20686C"/>
                <circle cx="360" cy="300" r="5" fill="#6BC4A6"/>

                <!-- Main document -->
                <g transform="rotate(-8 205 190)">
                    <rect x="108" y="52" width="205" height="270"
                          rx="16" fill="#D1E2DB"/>

                    <rect x="121" y="40" width="205" height="270"
                          rx="16" fill="#FFFFFF"
                          stroke="#DCE9E3" stroke-width="2"/>

                    <!-- Document fold -->
                    <path d="M274 40V88H326"
                          fill="#E4F2EB"/>

                    <path d="M274 40L326 88"
                          stroke="#DCE9E3" stroke-width="2"/>

                    <!-- Document lines -->
                    <rect x="151" y="110" width="105" height="9"
                          rx="4.5" fill="#DCE9E3"/>

                    <rect x="151" y="132" width="143" height="7"
                          rx="3.5" fill="#E7EFEB"/>

                    <rect x="151" y="149" width="125" height="7"
                          rx="3.5" fill="#E7EFEB"/>

                    <rect x="151" y="166" width="90" height="7"
                          rx="3.5" fill="#E7EFEB"/>

                    <!-- Missing page symbol -->
                    <circle cx="222" cy="232" r="39"
                            fill="#E4F2EB"/>

                    <path d="M209 221C209 202 237 202 237 221
                                 C237 232 222 234 222 246"
                          stroke="#20686C" stroke-width="5"
                          stroke-linecap="round"/>

                    <circle cx="222" cy="259" r="3"
                            fill="#20686C"/>
                </g>

                <!-- Magnifying glass -->
                <circle cx="314" cy="264" r="43"
                        fill="#F4F7F6"
                        stroke="#20686C" stroke-width="12"/>

                <circle cx="314" cy="264" r="28"
                        fill="#E4F2EB"/>

                <path d="M345 295L375 325"
                      stroke="#005236" stroke-width="15"
                      stroke-linecap="round"/>

                <!-- Search highlight -->
                <path d="M300 264L309 273L328 250"
                      stroke="#FE982A" stroke-width="5"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <!-- Small decorative stars -->
                <path d="M76 190V208M67 199H85"
                      stroke="#FE982A" stroke-width="3"
                      stroke-linecap="round"/>

                <path d="M368 177V191M361 184H375"
                      stroke="#6BC4A6" stroke-width="3"
                      stroke-linecap="round"/>

                <circle cx="92" cy="70" r="4" fill="#20686C"/>
                <circle cx="383" cy=" eighty" r="4" fill="#6BC4A6"/>
            </svg>
        </div>

        <div class="content">
            <div class="error-code">404</div>

            <div class="error-label">
                <span></span>
                PAGE NOT FOUND
            </div>

            <h1>اوه! این صفحه گم شده است.</h1>

            <p class="description">
                صفحه‌ای که به دنبال آن هستید پیدا نشد.
                ممکن است آدرس اشتباه باشد یا این صفحه از سامانه حذف شده باشد.
            </p>

            <div class="notice">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11V16M12 7.5V8"/>
                </svg>
                آدرس واردشده را بررسی کنید یا برای ادامه به صفحه اصلی بازگردید.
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
