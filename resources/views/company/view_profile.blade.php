
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>نمایش اطلاعات شرکت | آژمان</title>

    <link rel="stylesheet" href="{{ asset('company/assets/css/company-view.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
</head>

<body class="font-IRANYekan">

@php
    use Illuminate\Support\Facades\Storage;

    $profile = $profile ?? null;

    $secondaryDomains = $profile->secondary_domains ?? [];
    $offerings = $profile->offerings ?? [];
    $certificates = $profile->certificate_files ?? [];
    $specialistNeeds = $profile->specialist_needs ?? [];
    $images = $profile->image_file_ids ?? [];

    $logoUrl = $profile->logo_file_id
        ? Storage::disk('public')->url($profile->logo_file_id)
        : null;

    $brochureUrl = $profile->brochure_file_id
        ? Storage::disk('public')->url($profile->brochure_file_id)
        : null;

    $innovationLabels = [
        'yes' => 'دارای تأییدیه',
        'no' => 'فاقد تأییدیه',
        'pending' => 'در انتظار بررسی',
    ];

    $innovationStatus = $innovationLabels[$profile->innovation_status]
        ?? $profile->innovation_status
        ?? 'ثبت نشده است';

    $formatValue = function ($value) {
        if (is_array($value)) {
            return implode('، ', array_filter(
                array_map(
                    fn ($item) => is_scalar($item) ? (string) $item : '',
                    $value
                )
            ));
        }

        return is_scalar($value) && $value !== ''
            ? $value
            : '—';
    };

    $formatItem = function ($item) {
        if (is_scalar($item)) {
            return (string) $item;
        }

        if (is_array($item)) {
            return implode(' | ', array_filter(
                array_map(
                    fn ($value) => is_scalar($value) ? (string) $value : '',
                    $item
                )
            ));
        }

        return '—';
    };
@endphp

<main class="page-container">

    <header class="page-header">
        <div>
            <span class="eyebrow">سامانه دیدار فناورانه زاگرو</span>

            <h1 class="font-YekanBakh">اطلاعات شرکت</h1>

            <p>
                مشاهده اطلاعات پایه، فناوری‌ها، توانمندی‌ها و فرصت‌های
                همکاری شرکت
            </p>
        </div>

        <div class="header-status">
            <i></i>
            پرونده شرکت
        </div>
    </header>

    <div class="steps-progress">

        <div class="step-item active" data-step-indicator="1">
            <span class="step-circle font-IRANYekan-Number">۱</span>
            <span class="step-label">اطلاعات پایه</span>
        </div>

        <div class="step-line"></div>

        <div class="step-item" data-step-indicator="2">
            <span class="step-circle font-IRANYekan-Number">۲</span>
            <span class="step-label">فناوری و محصولات</span>
        </div>

        <div class="step-line"></div>

        <div class="step-item" data-step-indicator="3">
            <span class="step-circle font-IRANYekan-Number">۳</span>
            <span class="step-label">توانمندی‌ها و سوابق</span>
        </div>

        <div class="step-line"></div>

        <div class="step-item" data-step-indicator="4">
            <span class="step-circle font-IRANYekan-Number">۴</span>
            <span class="step-label">فرصت‌های همکاری</span>
        </div>

    </div>

    <div class="steps-content">

        <section class="info-section step-content active"
                 data-step="1"
                 aria-labelledby="basic-title">

            <div class="section-header">
                <div class="section-title-wrap">
                    <span class="section-number font-IRANYekan-Number">۱</span>

                    <div>
                        <h2 id="basic-title" class="font-YekanBakh">
                            اطلاعات پایه شرکت
                        </h2>

                        <p>
                            مشخصات ثبتی، اطلاعات تماس و وضعیت شرکت
                        </p>
                    </div>
                </div>
            </div>

            <div class="company-identity">

                <div class="logo-frame">

                    @if($logoUrl)
                        <img
                            src="{{ $logoUrl }}"
                            alt="لوگوی شرکت"
                        />
                    @else
                        <span>لوگوی شرکت</span>
                    @endif

                </div>

                <div class="identity-copy">

                    <span class="info-label">نام شرکت</span>

                    <h3>{{ $profile->company_name ?: '—' }}</h3>

                    <div class="identity-meta">

                        <span>
                            شناسه ملی:
                            <b>{{ $profile->national_id ?: '—' }}</b>
                        </span>

                        <span>
                            وضعیت تأییدیه:
                            <b>{{ $innovationStatus }}</b>
                        </span>

                    </div>

                </div>

            </div>

            <div class="info-grid">

                <div class="info-item">
                    <span class="info-label">شماره ثبت</span>
                    <b>{{ $profile->registration_number ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">سال تأسیس</span>
                    <b>{{ $profile->establishment_year ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">استان</span>
                    <b>{{ $profile->province?->name ?? '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">شهرستان</span>
                    <b>{{ $profile->city?->name ?? '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">نام مدیرعامل</span>
                    <b>{{ $profile->ceo_name ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">شماره همراه رابط شرکت</span>
                    <b dir="ltr">{{ $profile->contact_mobile ?: '—' }}</b>
                </div>

                <div class="info-item">
                    <span class="info-label">ایمیل رسمی شرکت</span>
                    <b dir="ltr">{{ $profile->company_email ?: '—' }}</b>
                </div>

                <div class="info-item">

                    <span class="info-label">وب‌سایت</span>

                    @if($profile->website_url)
                        <a
                            class="text-link"
                            href="{{ \Illuminate\Support\Str::startsWith($profile->website_url, ['http://', 'https://']) ? $profile->website_url : 'https://' . $profile->website_url }}"
                            target="_blank"
                            rel="noopener noreferrer">
                            مشاهده وب‌سایت
                        </a>
                    @else
                        <b>—</b>
                    @endif

                </div>

            </div>

        </section>

        <section class="info-section step-content"
                 data-step="2"
                 aria-labelledby="technology-title">

            <div class="section-header">

                <div class="section-title-wrap">

                    <span class="section-number font-IRANYekan-Number">۲</span>

                    <div>
                        <h2 id="technology-title" class="font-YekanBakh">
                            معرفی فناوری و محصولات
                        </h2>

                        <p>
                            حوزه فعالیت، فناوری و محصولات یا خدمات شرکت
                        </p>
                    </div>

                </div>

            </div>

            <div class="info-grid">

                <div class="info-item">
                    <span class="info-label">حوزه اصلی فعالیت</span>
                    <b>{{ $profile->main_domain ?: '—' }}</b>
                </div>

                <div class="info-item wide">

                    <span class="info-label">حوزه‌های فرعی</span>

                    <div class="tag-list">

                        @forelse($secondaryDomains as $domain)
                            <span class="tag">
                                {{ $formatItem($domain) }}
                            </span>
                        @empty
                            <span class="empty-value">
                                موردی ثبت نشده است
                            </span>
                        @endforelse

                    </div>

                </div>

                <div class="info-item wide">

                    <span class="info-label">معرفی کوتاه شرکت</span>

                    <p class="description">
                        {{ $profile->company_summary ?: '—' }}
                    </p>

                </div>

                <div class="info-item wide">

                    <span class="info-label">
                        وضعیت توسعه فناوری یا محصول شاخص
                    </span>

                    <b>{{ $profile->development_stage ?: '—' }}</b>

                </div>

            </div>

            <div class="subsection">

                <div class="subsection-heading">

                    <h3 class="font-YekanBakh">
                        محصولات و خدمات
                    </h3>

                    <span class="count-label">
                        {{ count($offerings) }} مورد
                    </span>

                </div>

                <div class="product-grid">

                    @forelse($offerings as $offering)

                        <div class="product-card">

                            @if(is_array($offering))

                                @foreach($offering as $key => $value)

                                    @if(is_scalar($value) && $value !== '')
                                        <div class="product-detail">
                                            <span class="info-label">
                                                {{ $key }}
                                            </span>

                                            <b>{{ $value }}</b>
                                        </div>
                                    @endif

                                @endforeach

                            @else

                                <p>{{ $offering }}</p>

                            @endif

                        </div>

                    @empty

                        <div class="empty-card">
                            محصول یا خدمتی ثبت نشده است
                        </div>

                    @endforelse

                </div>

            </div>

        </section>

        <section class="info-section step-content"
                 data-step="3"
                 aria-labelledby="capabilities-title">

            <div class="section-header">

                <div class="section-title-wrap">

                    <span class="section-number font-IRANYekan-Number">۳</span>

                    <div>
                        <h2 id="capabilities-title" class="font-YekanBakh">
                            توانمندی‌ها و سوابق
                        </h2>

                        <p>
                            ظرفیت تیم، امکانات، دستاوردها و گواهینامه‌ها
                        </p>
                    </div>

                </div>

            </div>

            <div class="info-grid">

                <div class="info-item">

                    <span class="info-label">
                        تعداد اعضای تیم تخصصی
                    </span>

                    <b>{{ $profile->technical_team_size ?? '—' }}</b>

                </div>

                <div class="info-item">

                    <span class="info-label">
                        امکانات و تجهیزات شاخص
                    </span>

                    <p class="description">
                        {{ $formatValue($profile->key_capabilities) }}
                    </p>

                </div>

                <div class="info-item wide">

                    <span class="info-label">
                        پروژه‌ها و دستاوردهای شاخص
                    </span>

                    <p class="description">
                        {{ $formatValue($profile->key_achievements) }}
                    </p>

                </div>

                <div class="info-item wide">

                    <span class="info-label">
                        همکاری با دانشگاه‌ها و صنایع
                    </span>

                    <p class="description">
                        {{ $formatValue($profile->collaborations) }}
                    </p>

                </div>

            </div>

            <div class="subsection">

                <div class="subsection-heading">

                    <h3 class="font-YekanBakh">
                        گواهینامه‌ها و مدارک
                    </h3>

                    <span class="count-label">
                        {{ count($certificates) }} مورد
                    </span>

                </div>

                <div class="certificate-grid">

                    @forelse($certificates as $certificate)

                        <div class="certificate-card">

                            @if(is_array($certificate))

                                @foreach($certificate as $key => $value)

                                    @if(is_scalar($value) && $value !== '')
                                        <div>
                                            <span class="info-label">
                                                {{ $key }}
                                            </span>
                                            <b>{{ $value }}</b>
                                        </div>
                                    @endif

                                @endforeach

                            @elseif(is_string($certificate))

                                <a
                                    class="text-link"
                                    href="{{ Storage::disk('public')->url($certificate) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    مشاهده مدرک
                                </a>

                            @endif

                        </div>

                    @empty

                        <div class="empty-card">
                            گواهینامه‌ای ثبت نشده است
                        </div>

                    @endforelse

                </div>

            </div>

        </section>

        <section class="info-section step-content"
                 data-step="4"
                 aria-labelledby="opportunities-title">

            <div class="section-header">

                <div class="section-title-wrap">

                    <span class="section-number font-IRANYekan-Number">۴</span>

                    <div>
                        <h2 id="opportunities-title" class="font-YekanBakh">
                            نیازها و فرصت‌های همکاری
                        </h2>

                        <p>
                            نیازهای تخصصی و فایل‌های معرفی شرکت و محصولات
                        </p>
                    </div>

                </div>

            </div>

            <div class="info-grid">

                <div class="info-item wide">

                    <span class="info-label">
                        نیاز تخصصی شرکت
                    </span>

                    <div class="tag-list">

                        @forelse($specialistNeeds as $need)

                            <span class="tag">
                                {{ $formatItem($need) }}
                            </span>

                        @empty

                            <span class="empty-value">
                                موردی ثبت نشده است
                            </span>

                        @endforelse

                    </div>

                </div>

                @if($profile->no_current_need)
                    <div class="info-item wide">
                        <span class="info-label">وضعیت نیاز شرکت</span>
                        <b>شرکت در حال حاضر نیازی به همکاری ندارد.</b>
                    </div>
                @endif

                @if($profile->need_description)
                    <div class="info-item wide">
                        <span class="info-label">توضیحات نیاز شرکت</span>
                        <p class="description">
                            {{ $profile->need_description }}
                        </p>
                    </div>
                @endif

            </div>

            <div class="subsection">

                <h3 class="font-YekanBakh">
                    فایل کاتالوگ یا معرفی
                </h3>

                <div class="file-list">

                    @if($brochureUrl)

                        <div class="file-item">

                            <a
                                class="text-link"
                                href="{{ $brochureUrl }}"
                                target="_blank"
                                rel="noopener noreferrer">
                                مشاهده یا دریافت کاتالوگ شرکت
                            </a>

                        </div>

                    @else

                        <div class="empty-card">
                            فایلی بارگذاری نشده است
                        </div>

                    @endif

                </div>

            </div>

            <div class="subsection">

                <h3 class="font-YekanBakh">
                    تصاویر محصول یا مجموعه
                </h3>

                <div class="gallery-grid">

                    @forelse($images as $image)

                        <a
                            href="{{ Storage::disk('public')->url($image) }}"
                            target="_blank"
                            rel="noopener noreferrer">

                            <img
                                src="{{ Storage::disk('public')->url($image) }}"
                                alt="تصویر محصول یا مجموعه"
                                loading="lazy"
                            />

                        </a>

                    @empty

                        <div class="empty-card">
                            تصویری بارگذاری نشده است
                        </div>

                    @endforelse

                </div>

            </div>

        </section>

    </div>

    <div class="step-navigation">

        <button
            type="button"
            class="step-btn prev-btn"
            id="prevStep"
            disabled>

            <span>→</span>
            مرحله قبل

        </button>

        <span class="step-counter font-IRANYekan-Number" id="stepCounter">
            مرحله ۱ از ۴
        </span>

        <button
            type="button"
            class="step-btn next-btn"
            id="nextStep">

            مرحله بعد
            <span>←</span>

        </button>

    </div>

    <footer class="page-footer">

        <span>سامانه دیدار فناورانه زاگرو</span>

        <span>نمایش اطلاعات ثبت‌شده شرکت</span>

    </footer>

</main>

<script src="{{ asset('company/assets/js/company-view.js') }}"></script>

</body>
</html>
