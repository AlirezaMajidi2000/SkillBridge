
@extends('layouts.specialist')

@section('title', 'زمینه‌های همکاری | آژمان')

@php
    $selectedServices = old(
        'collaboration_services',
        $profile?->collaboration_services ?? []
    );

    $selectedWorkMode = old('work_modes', $profile?->work_modes);

    $selectedAvailability = old('availability', $profile?->availability);

    $selectedWeeklyHours = old('weekly_hours', $profile?->weekly_hours);

    $selectedConsent = old(
        'profile_consent',
        $profile?->profile_consent === null
            ? null
            : ($profile->profile_consent ? 'true' : 'false')
    );
@endphp

@section('intro')
    <aside class="intro-panel">

        <div class="eyebrow">ثبت‌نام متخصصان</div>

        <h1 class="font-YekanBakh">
            برای همکاری،<br>
            <em>آمادگی خود را مشخص کنید.</em>
        </h1>

        <p>
            نوع خدمات، شیوه همکاری و زمان در دسترس خود را مشخص کنید
            تا کارشناسان بتوانند فرصت‌های متناسب را بررسی کنند.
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
            اتصال متخصص به شرکت فقط با بررسی و انتخاب کارشناس انجام می‌شود.
        </div>

    </aside>
@endsection

@section('content')
    <section class="form-panel">

        <div class="form-heading">

            <div>
                <span class="eyebrow">فرم پروفایل متخصص</span>

                <h2 class="font-YekanBakh">
                    زمینه‌های همکاری و آمادگی همکاری
                </h2>

                <p>
                    ترجیحات و ظرفیت زمانی خود برای همکاری را مشخص کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
            گام <b>3</b> از ۳
        </span>

        </div>

        <nav class="stepper" aria-label="مراحل فرم">

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">1</span>
                <span>اطلاعات فردی</span>
            </div>

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">2</span>
                <span>تحصیلات و تخصص</span>
            </div>

            <div
                class="step-link active"
                aria-current="step"
            >
                <span class="step-number font-IRANYekan-Number">3</span>
                <span>زمینه همکاری</span>
            </div>

        </nav>

        <form
            id="specialistForm3"
            data-step="3"
            data-save-url="{{ route('specialist.profile.step3.save') }}"
            method="POST"
            novalidate
        >
            @csrf

            <input
                type="hidden"
                name="collaboration_services_present"
                value="1"
            >

            <div class="form-content">

                {{-- خدمات و زمینه‌های قابل ارائه --}}
                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-handshake"></i>
                    </span>

                        <div>
                            <h3>خدمات و زمینه‌های قابل ارائه</h3>
                            <p>
                                مواردی را انتخاب کنید که امکان ارائه آن‌ها
                                را به شرکت‌ها دارید.
                            </p>
                        </div>
                    </div>

                    <div class="field">

                    <span class="field-label">
                        زمینه‌هایی که متخصص می‌تواند ارائه دهد
                        <b class="required">*</b>
                    </span>

                        <div
                            class="choice-box"
                            data-group-name="collaboration_services"
                            data-min-checks="1"
                            data-max-checks="8"
                        >

                            <div class="choice-grid three">

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="CONSULTING"
                                        @checked(in_array('CONSULTING', $selectedServices, true))
                                    >
                                    مشاوره تخصصی
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="R_AND_D"
                                        @checked(in_array('R_AND_D', $selectedServices, true))
                                    >
                                    تحقیق و توسعه
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="DESIGN_ENGINEERING"
                                        @checked(in_array('DESIGN_ENGINEERING', $selectedServices, true))
                                    >
                                    طراحی و مهندسی
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="PROTOTYPING"
                                        @checked(in_array('PROTOTYPING', $selectedServices, true))
                                    >
                                    ساخت نمونه اولیه
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="TEST_EVALUATION"
                                        @checked(in_array('TEST_EVALUATION', $selectedServices, true))
                                    >
                                    آزمون و ارزیابی
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="PRODUCTION_OPTIMIZATION"
                                        @checked(in_array('PRODUCTION_OPTIMIZATION', $selectedServices, true))
                                    >
                                    بهینه‌سازی تولید
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="STANDARDIZATION"
                                        @checked(in_array('STANDARDIZATION', $selectedServices, true))
                                    >
                                    استانداردسازی
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="COMMERCIALIZATION"
                                        @checked(in_array('COMMERCIALIZATION', $selectedServices, true))
                                    >
                                    تجاری‌سازی
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="TECH_TRANSFER"
                                        @checked(in_array('TECH_TRANSFER', $selectedServices, true))
                                    >
                                    انتقال فناوری
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="TRAINING_MENTORING"
                                        @checked(in_array('TRAINING_MENTORING', $selectedServices, true))
                                    >
                                    آموزش و منتورینگ
                                </label>

                                <label class="choice">
                                    <input
                                        type="checkbox"
                                        name="collaboration_services[]"
                                        value="OTHER"
                                        @checked(in_array('OTHER', $selectedServices, true))
                                    >
                                    سایر
                                </label>

                            </div>

                            <p class="choice-note">
                                حداقل یک و حداکثر هشت مورد را انتخاب کنید.
                            </p>

                        </div>

                        <small
                            class="field-error"
                            data-error="collaboration_services"
                        ></small>

                    </div>

                </section>

                {{-- نوع و شیوه همکاری --}}
                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-people-arrows-left-right"></i>
                    </span>

                        <div>
                            <h3>نوع و شیوه همکاری</h3>
                            <p>
                                مدل همکاری و شیوه اجرای قابل قبول خود را انتخاب کنید.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field full">

                        <span class="field-label">
                            شیوه همکاری
                            <b class="required">*</b>
                        </span>

                            <div
                                class="choice-box"
                                data-group-name="work_modes"
                                data-min-checks="1"
                            >

                                <div class="choice-grid three">

                                    <label class="choice">
                                        <input
                                            type="radio"
                                            name="work_modes"
                                            value="ONSITE"
                                            @checked($selectedWorkMode === 'ONSITE')
                                        >
                                        حضوری
                                    </label>

                                    <label class="choice">
                                        <input
                                            type="radio"
                                            name="work_modes"
                                            value="ONLINE"
                                            @checked($selectedWorkMode === 'ONLINE')
                                        >
                                        آنلاین
                                    </label>

                                    <label class="choice">
                                        <input
                                            type="radio"
                                            name="work_modes"
                                            value="HYBRID"
                                            @checked($selectedWorkMode === 'HYBRID')
                                        >
                                        ترکیبی
                                    </label>

                                </div>

                            </div>

                            <small
                                class="field-error"
                                data-error="work_modes"
                            ></small>

                        </div>

                    </div>

                </section>

                {{-- محدوده و زمان همکاری --}}
                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-location-dot"></i>
                    </span>

                        <div>
                            <h3>محدوده و زمان همکاری</h3>
                            <p>
                                محدوده جغرافیایی و میزان آمادگی خود را تعیین کنید.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field">

                            <label for="availability">
                                زمان آمادگی شروع همکاری
                                <b class="required">*</b>
                            </label>

                            <select
                                id="availability"
                                name="availability"
                                required
                            >
                                <option value="">انتخاب زمان آمادگی</option>

                                <option
                                    value="IMMEDIATE"
                                    @selected($selectedAvailability === 'IMMEDIATE')
                                >
                                    فوری
                                </option>

                                <option
                                    value="WITHIN_ONE_MONTH"
                                    @selected($selectedAvailability === 'WITHIN_ONE_MONTH')
                                >
                                    تا یک ماه آینده
                                </option>

                                <option
                                    value="ONE_TO_THREE_MONTHS"
                                    @selected($selectedAvailability === 'ONE_TO_THREE_MONTHS')
                                >
                                    یک تا سه ماه آینده
                                </option>

                                <option
                                    value="NOT_AVAILABLE"
                                    @selected($selectedAvailability === 'NOT_AVAILABLE')
                                >
                                    فعلاً آمادگی ندارم
                                </option>
                            </select>

                            <small
                                class="field-error"
                                data-error="availability"
                            ></small>

                        </div>

                        <div class="field">

                            <label for="weekly_hours">
                                میزان زمان قابل تخصیص
                                <small class="optional">اختیاری</small>
                            </label>

                            <select
                                id="weekly_hours"
                                name="weekly_hours"
                            >
                                <option value="">انتخاب میزان زمان</option>

                                <option
                                    value="LESS_THAN_5"
                                    @selected($selectedWeeklyHours === 'LESS_THAN_5')
                                >
                                    کمتر از ۵ ساعت در هفته
                                </option>

                                <option
                                    value="5_TO_10"
                                    @selected($selectedWeeklyHours === '5_TO_10')
                                >
                                    ۵ تا ۱۰ ساعت
                                </option>

                                <option
                                    value="10_TO_20"
                                    @selected($selectedWeeklyHours === '10_TO_20')
                                >
                                    ۱۰ تا ۲۰ ساعت
                                </option>

                                <option
                                    value="MORE_THAN_20"
                                    @selected($selectedWeeklyHours === 'MORE_THAN_20')
                                >
                                    بیش از ۲۰ ساعت
                                </option>

                                <option
                                    value="NEGOTIABLE"
                                    @selected($selectedWeeklyHours === 'NEGOTIABLE')
                                >
                                    توافقی
                                </option>
                            </select>

                            <small
                                class="field-error"
                                data-error="weekly_hours"
                            ></small>

                        </div>

                        <div class="field full">

                            <label for="additional_info">
                                توضیحات تکمیلی
                                <small class="optional">اختیاری</small>
                            </label>

                            <textarea
                                id="additional_info"
                                name="additional_info"
                                maxlength="500"
                                placeholder="اگر محدودیت زمانی، مکانی یا توضیح مرتبط دیگری دارید، اینجا بنویسید..."
                            >{{ old('additional_info', $profile?->additional_info) }}</textarea>

                            <div class="field-count">
                                <span id="additionalCount">۰</span>
                                از ۵۰۰ نویسه
                            </div>

                            <small
                                class="field-error additional_info"
                                data-error="additional_info"
                            ></small>

                        </div>

                    </div>

                </section>

                {{-- رضایت‌نامه --}}
                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-shield-check"></i>
                    </span>

                        <div>
                            <h3>رضایت‌نامه نگهداری و معرفی پروفایل</h3>
                            <p>
                                لطفاً یکی از گزینه‌های زیر را انتخاب کنید.
                            </p>
                        </div>
                    </div>

                    <div class="consent-box">

                        <p>
                            با انتخاب گزینه «رضایت دارم»، موافقت می‌کنم
                            اطلاعات و رزومه‌ای که در این فرم ارائه کرده‌ام،
                            برای بررسی کارشناسان، نگهداری در بانک اطلاعاتی
                            متخصصان آژمان و معرفی حرفه‌ای من به شرکت‌های
                            فناورِ متناسب با تخصصم استفاده شود. می‌دانم که
                            ثبت پروفایل به‌معنای تضمین همکاری یا معرفی قطعی
                            نیست و اتصال من به شرکت‌ها و فرصت‌های همکاری
                            صرفاً پس از بررسی و تصمیم کارشناسان انجام می‌شود.
                            همچنین می‌توانم از طریق راه‌های ارتباطی سامانه،
                            درخواست غیرفعال‌سازی پروفایل خود را ثبت کنم.
                        </p>

                        <div class="consent-options">

                            <label class="choice">
                                <input
                                    type="radio"
                                    id="consentYes"
                                    name="profile_consent"
                                    value="true"
                                    required
                                    @checked($selectedConsent === 'true')
                                >
                                رضایت دارم و با موارد فوق موافقم.
                            </label>

                            <label class="choice">
                                <input
                                    type="radio"
                                    id="consentNo"
                                    name="profile_consent"
                                    value="false"
                                    @checked($selectedConsent === 'false')
                                >
                                رضایت ندارم.
                            </label>

                        </div>

                        <small
                            class="field-error"
                            data-error="profile_consent"
                        ></small>

                    </div>

                </section>

            </div>

            <div
                id="formMessage"
                class="form-message"
                role="status"
                aria-live="polite"
            ></div>

            <div class="form-actions">

                <button
                    type="button"
                    class="btn btn-ghost"
                    id="previousStep"
                    data-previous="{{ route('specialist.profile.step2') }}"
                >
                    <i class="fa-solid fa-arrow-right"></i>
                    مرحله قبل
                </button>

                <div class="action-right">

                    <button
                        type="button"
                        class="btn btn-ghost"
                        id="saveDraft"
                    >
                        ذخیره پیش‌نویس
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="submitProfile"
                    >
                        ثبت و ارسال پروفایل

                        <span>
                        <i class="fa-regular fa-circle-check"></i>
                    </span>
                    </button>

                </div>

            </div>

        </form>

        <p class="privacy-note">
            <span>●</span>
            پس از ارسال، وضعیت پروفایل توسط کارشناسان بررسی خواهد شد؛
            هیچ اتصال خودکاری به شرکت‌ها انجام نمی‌شود.
        </p>

    </section>
@endsection

@push('scripts')
    <script src="{{ asset('specialist/assets/js/core.js') }}" defer></script>
    <script src="{{ asset('specialist/assets/js/step3.js') }}" defer></script>
@endpush
