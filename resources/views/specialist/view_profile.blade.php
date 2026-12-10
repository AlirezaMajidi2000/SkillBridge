
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>نمایش اطلاعات متخصص | آژمان</title>

    <link rel="stylesheet" href="{{ asset('specialist/assets/css/specialist-view.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icon/FontAwesome.Pro.6.5.2/css/all.css') }}">
</head>

<body class="font-IRANYekan">

@php
    $profile = $profile ?? null;

    $employmentLabels = [
        'EMPLOYED' => 'شاغل',
        'INDEPENDENT_CONSULTANT' => 'مشاور مستقل',
        'FACULTY_MEMBER' => 'عضو هیئت علمی',
        'RESEARCHER' => 'پژوهشگر',
        'STUDENT' => 'دانشجو',
        'RETIRED' => 'بازنشسته',
        'SEEKING_COLLABORATION' => 'جویای همکاری',
        'OTHER' => 'سایر',
    ];

    $degreeLabels = [
        'DIPLOMA' => 'دیپلم',
        'ASSOCIATE' => 'کاردانی',
        'BACHELOR' => 'کارشناسی',
        'MASTER' => 'کارشناسی ارشد',
        'PHD' => 'دکتری',
        'PROFESSIONAL_DOCTORATE' => 'دکتری حرفه‌ای',
        'POSTDOC' => 'پسادکتری',
        'OTHER' => 'سایر',
    ];

    $specialtyLabels = [
        'MECHANICAL' => 'مهندسی مکانیک',
        'ELECTRICAL_ELECTRONICS' => 'مهندسی برق و الکترونیک',
        'COMPUTER_SOFTWARE' => 'کامپیوتر و نرم‌افزار',
        'AI_DATA_SCIENCE' => 'هوش مصنوعی و علم داده',
        'MATERIALS_METALLURGY' => 'مواد و متالورژی',
        'CHEMICAL_PROCESS' => 'مهندسی شیمی و فرایند',
        'BIOTECHNOLOGY' => 'زیست‌فناوری',
        'MEDICAL_EQUIPMENT' => 'تجهیزات پزشکی',
        'ENERGY_ENVIRONMENT' => 'انرژی و محیط زیست',
        'ROBOTICS_CONTROL' => 'رباتیک و کنترل',
        'AGRI_FOOD' => 'کشاورزی و صنایع غذایی',
        'TECH_MANAGEMENT' => 'مدیریت فناوری',
        'INDUSTRIAL_DESIGN' => 'طراحی صنعتی',
        'OTHER' => 'سایر',
    ];

    $industryLabels = [
        'OIL_GAS_PETROCHEMICAL' => 'نفت، گاز و پتروشیمی',
        'ENERGY' => 'انرژی',
        'WATER_ENVIRONMENT' => 'آب و محیط زیست',
        'MINING' => 'معدن',
        'METALS_STEEL' => 'فلزات و فولاد',
        'AUTOMOTIVE' => 'خودروسازی',
        'MACHINERY' => 'ماشین‌آلات',
        'FOOD_AGRICULTURE' => 'کشاورزی و صنایع غذایی',
        'PHARMA_MEDICAL' => 'داروسازی و پزشکی',
        'CONSTRUCTION_MATERIALS' => 'مصالح ساختمانی',
        'ICT' => 'فناوری اطلاعات و ارتباطات',
        'TRANSPORTATION' => 'حمل‌ونقل',
        'TEXTILE' => 'نساجی',
        'OTHER' => 'سایر',
    ];

    $serviceLabels = [
        'CONSULTING' => 'مشاوره تخصصی',
        'R_AND_D' => 'تحقیق و توسعه',
        'DESIGN_ENGINEERING' => 'طراحی و مهندسی',
        'PROTOTYPING' => 'ساخت نمونه اولیه',
        'TEST_EVALUATION' => 'آزمون و ارزیابی',
        'PRODUCTION_OPTIMIZATION' => 'بهینه‌سازی تولید',
        'STANDARDIZATION' => 'استانداردسازی',
        'COMMERCIALIZATION' => 'تجاری‌سازی',
        'TECH_TRANSFER' => 'انتقال فناوری',
        'TRAINING_MENTORING' => 'آموزش و منتورینگ',
        'OTHER' => 'سایر',
    ];

    $workModeLabels = [
        'ONSITE' => 'حضوری',
        'ONLINE' => 'آنلاین',
        'HYBRID' => 'ترکیبی',
    ];

    $availabilityLabels = [
        'IMMEDIATE' => 'آماده شروع فوری',
        'WITHIN_ONE_MONTH' => 'تا یک ماه آینده',
        'ONE_TO_THREE_MONTHS' => 'یک تا سه ماه آینده',
        'NOT_AVAILABLE' => 'فعلاً امکان همکاری ندارد',
    ];

    $weeklyHoursLabels = [
        'LESS_THAN_5' => 'کمتر از ۵ ساعت در هفته',
        '5_TO_10' => '۵ تا ۱۰ ساعت در هفته',
        '10_TO_20' => '۱۰ تا ۲۰ ساعت در هفته',
        'MORE_THAN_20' => 'بیش از ۲۰ ساعت در هفته',
        'NEGOTIABLE' => 'توافقی',
    ];

    $industryItems = is_array($profile?->industry_experience)
        ? $profile->industry_experience
        : [];

    $serviceItems = is_array($profile?->collaboration_services)
        ? $profile->collaboration_services
        : [];

    $workModeItems = $profile?->work_modes
        ? [$profile->work_modes]
        : [];

    $workExperiences = is_array($profile?->work_experience)
        ? $profile->work_experience
        : [];

    $resumePath = $profile?->cv_file_id;
    $resumeUrl = $resumePath
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($resumePath)
        : null;
@endphp

<main class="page-container">

    <header class="page-header">
        <div>
            <span class="eyebrow">سامانه دیدار فناورانه زاگرو</span>
            <h1 class="font-YekanBakh">اطلاعات متخصص</h1>
            <p>مشاهده اطلاعات ثبت‌شده و سوابق تخصصی متخصص</p>
        </div>

        <div class="header-status">
            <i></i>
            پرونده متخصص
        </div>
    </header>

    <div class="steps-progress">

        <div class="step-item active" data-step-indicator="1">
            <span class="step-circle font-IRANYekan-Number">۱</span>
            <span class="step-label">اطلاعات فردی</span>
        </div>

        <div class="step-line"></div>

        <div class="step-item" data-step-indicator="2">
            <span class="step-circle font-IRANYekan-Number">۲</span>
            <span class="step-label">تحصیلات و تخصص</span>
        </div>

        <div class="step-line"></div>

        <div class="step-item" data-step-indicator="3">
            <span class="step-circle font-IRANYekan-Number">۳</span>
            <span class="step-label">زمینه همکاری</span>
        </div>

    </div>

    <div class="steps-content">

        <section class="info-section step-content active"
                 data-step="1"
                 aria-labelledby="personal-title">

            <div class="section-header">
                <div class="section-title-wrap">
                    <span class="section-number font-IRANYekan-Number">۱</span>

                    <div>
                        <h2 id="personal-title" class="font-YekanBakh">
                            اطلاعات فردی
                        </h2>
                        <p>مشخصات هویتی و اطلاعات تماس</p>
                    </div>
                </div>
            </div>

            <div class="info-grid">

                <div class="info-item">
                    <span class="info-label">نام</span>
                    <b>{{ $user->first_name ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">نام خانوادگی</span>
                    <b>{{ $user->last_name ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">شماره همراه</span>
                    <b dir="ltr">{{ $user->phone ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">ایمیل</span>
                    <b dir="ltr">{{ $user->email ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">استان محل سکونت</span>
                    <b>{{ $profile?->province?->name ?? '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">شهر محل سکونت</span>
                    <b>{{ $profile?->city?->name ?? '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">سازمان یا محل فعالیت فعلی</span>
                    <b>{{ $profile?->organization ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">سمت یا عنوان شغلی فعلی</span>
                    <b>{{ $profile?->job_title ?: '—' }}</b>
                </div>

                <div class="info-item wide">
                    <span class="info-label">وضعیت فعالیت حرفه‌ای</span>
                    <b>
                        {{ $employmentLabels[$profile?->employment_status ?? ''] ?? ($profile?->employment_status ?: '—') }}
                    </b>
                </div>

            </div>
        </section>

        <section class="info-section step-content"
                 data-step="2"
                 aria-labelledby="expertise-title">

            <div class="section-header">
                <div class="section-title-wrap">
                    <span class="section-number font-IRANYekan-Number">۲</span>

                    <div>
                        <h2 id="expertise-title" class="font-YekanBakh">
                            تحصیلات و تخصص
                        </h2>

                        <p>
                            سوابق آموزشی، حوزه‌های تخصصی و توانمندی‌ها
                        </p>
                    </div>
                </div>
            </div>

            <div class="info-grid">

                <div class="info-item">
                    <span class="info-label">آخرین مدرک تحصیلی</span>
                    <b>
                        {{ $degreeLabels[$profile?->degree ?? ''] ?? ($profile?->degree ?: '—') }}
                    </b>
                </div>

                <div class="info-item">
                    <span class="info-label">رشته و گرایش تحصیلی</span>
                    <b>{{ $profile?->field_of_study ?: '—' }}</b>
                </div>

                <div class="info-item wide">
                    <span class="info-label">دانشگاه یا مؤسسه محل تحصیل</span>
                    <b>{{ $profile?->university ?: '—' }}</b>
                </div>

                <div class="info-item wide">
                    <span class="info-label">حوزه تخصصی اصلی</span>
                    <b>
                        {{ $specialtyLabels[$profile?->main_specialty ?? ''] ?? ($profile?->main_specialty ?: '—') }}
                    </b>
                </div>

                <div class="info-item wide">
                    <span class="info-label">
                        حوزه‌های صنعتی و کاربردی مورد تجربه
                    </span>

                    <div class="tag-list">
                        @forelse($industryItems as $item)
                            <span class="tag">
                                {{ $industryLabels[$item] ?? $item }}
                            </span>
                        @empty
                            <span class="empty-value">موردی ثبت نشده است</span>
                        @endforelse
                    </div>
                </div>

            </div>

            <div class="subsection">

                <h3 class="font-YekanBakh">سوابق کاری</h3>

                <div class="table-wrap">

                    <table>
                        <thead>
                        <tr>
                            <th>عنوان شغلی / مسئولیت</th>
                            <th>میزان سابقه</th>
                            <th>سازمان یا شرکت</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($workExperiences as $work)
                            <tr>
                                <td>{{ $work['title'] ?? '—' }}</td>
                                <td>{{ $work['duration'] ?? '—' }}</td>
                                <td>{{ $work['organization'] ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="table-empty">
                                    سابقه کاری ثبت نشده است
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="info-grid one-col">

                <div class="info-item wide">
                    <span class="info-label">
                        شرح مهارت‌ها و توانمندی‌ها
                    </span>

                    <p class="description">
                        {{ $profile?->skills_summary ?: '—' }}
                    </p>
                </div>

                <div class="info-item wide">
                    <span class="info-label">رزومه</span>

                    <div class="resume-area">

                        @if($resumePath)
                            <span>{{ basename($resumePath) }}</span>

                            <a href="{{ $resumeUrl }}" target="_blank" rel="noopener">
                                مشاهده / دریافت رزومه
                            </a>
                        @else
                            <span>فایلی بارگذاری نشده است</span>
                        @endif

                    </div>
                </div>

            </div>

        </section>

        <section class="info-section step-content"
                 data-step="3"
                 aria-labelledby="cooperation-title">

            <div class="section-header">
                <div class="section-title-wrap">

                    <span class="section-number font-IRANYekan-Number">۳</span>

                    <div>
                        <h2 id="cooperation-title" class="font-YekanBakh">
                            زمینه همکاری
                        </h2>

                        <p>
                            زمینه‌های قابل ارائه و شرایط همکاری متخصص
                        </p>
                    </div>

                </div>
            </div>

            <div class="info-grid">

                <div class="info-item wide">
                    <span class="info-label">
                        زمینه‌هایی که متخصص می‌تواند ارائه دهد
                    </span>

                    <div class="tag-list">
                        @forelse($serviceItems as $item)
                            <span class="tag">
                                {{ $serviceLabels[$item] ?? $item }}
                            </span>
                        @empty
                            <span class="empty-value">موردی ثبت نشده است</span>
                        @endforelse
                    </div>
                </div>

                <div class="info-item wide">
                    <span class="info-label">
                        نوع و شیوه همکاری
                    </span>

                    <div class="tag-list">
                        @forelse($workModeItems as $item)
                            <span class="tag">
                                {{ $workModeLabels[$item] ?? $item }}
                            </span>
                        @empty
                            <span class="empty-value">موردی ثبت نشده است</span>
                        @endforelse
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        زمان آمادگی شروع همکاری
                    </span>

                    <b>
                        {{ $availabilityLabels[$profile?->availability ?? ''] ?? ($profile?->availability ?: '—') }}
                    </b>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        میزان زمان قابل تخصیص
                    </span>

                    <b>
                        {{ $weeklyHoursLabels[$profile?->weekly_hours ?? ''] ?? ($profile?->weekly_hours ?: '—') }}
                    </b>
                </div>

                <div class="info-item wide">
                    <span class="info-label">توضیحات تکمیلی</span>

                    <p class="description">
                        {{ $profile?->additional_info ?: '—' }}
                    </p>
                </div>

            </div>

        </section>

    </div>

    <div class="step-navigation">

        <button type="button"
                class="step-btn prev-btn"
                id="prevStep"
                disabled>

            <span><i class="fa-solid fa-arrow-right"></i></span>
            مرحله قبل

        </button>

        <span class="step-counter font-IRANYekan-Number" id="stepCounter">
            مرحله ۱ از ۳
        </span>

        <button type="button"
                class="step-btn next-btn"
                id="nextStep">

            مرحله بعد
            <span><i class="fa-solid fa-arrow-left"></i></span>

        </button>

    </div>

    <footer class="page-footer">

        <span>سامانه دیدار فناورانه زاگرو</span>

        <span>نمایش اطلاعات ثبت‌شده متخصص</span>

    </footer>

</main>

<script src="{{ asset('specialist/assets/js/specialist-view.js') }}"></script>

</body>
</html>
