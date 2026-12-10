
@extends('layouts.company')

@section('title', 'اطلاعات پایه شرکت | آژمان')

@section('content')

    <section class="form-panel">

        <div class="form-heading">
            <div>
                <span class="eyebrow">فرم اطلاعات شرکت</span>
                <h2 class="font-YekanBakh">اطلاعات پایه شرکت</h2>
                <p>
                    مشخصات هویتی و راه‌های ارتباط رسمی شرکت را وارد کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
            گام <b>1</b> از ۴
        </span>
        </div>

        <nav class="stepper" aria-label="مراحل فرم">

            <div class="step-link active" aria-current="step">
                <span class="step-number font-IRANYekan-Number">1</span>
                <span>اطلاعات پایه شرکت</span>
            </div>

            <div class="step-link">
                <span class="step-number font-IRANYekan-Number">2</span>
                <span>معرفی فناوری و محصولات</span>
            </div>

            <div class="step-link">
                <span class="step-number font-IRANYekan-Number">3</span>
                <span>توانمندی‌ها و سوابق</span>
            </div>

            <div class="step-link">
                <span class="step-number font-IRANYekan-Number">4</span>
                <span>نیازها و فرصت‌های همکاری</span>
            </div>

        </nav>
        <form
            id="companyForm"
            method="POST"
            action="{{ route('company.profile.step1.save') }}"
            enctype="multipart/form-data"
            data-step="1"
            data-save-url="{{ route('company.profile.step1.save') }}"
            data-provinces-url="{{ route('locations.provinces') }}"
            data-cities-url="{{ url('/locations/provinces') }}"
            novalidate
        >

            @csrf

            <div class="form-content">

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-building"></i>
                    </span>

                        <div>
                            <h3>مشخصات هویتی</h3>
                            <p>اطلاعات ثبتی و محل استقرار شرکت.</p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field">
                            <label for="company_name">
                                نام شرکت <b class="required">*</b>
                            </label>

                            <input
                                id="company_name"
                                name="company_name"
                                type="text"
                                placeholder="نام رسمی شرکت"
                                value="{{ old('company_name', $profile?->company_name) }}"
                                required
                                minlength="2"
                                maxlength="150"
                            />

                            <small class="field-error company_name" data-error="company_name"></small>
                        </div>

                        <div class="field">
                            <label for="national_id">
                                شناسه ملی <b class="required">*</b>
                            </label>

                            <input
                                id="national_id"
                                name="national_id"
                                type="text"
                                placeholder="شناسه ملی ۱۱ رقمی"
                                value="{{ old('national_id', $profile?->national_id) }}"
                                required
                                inputmode="numeric"
                                maxlength="11"
                            />

                            <small class="field-error national_id" data-error="national_id"></small>
                        </div>

                        <div class="field">
                            <label for="registration_number">
                                شماره ثبت
                                <small class="optional">اختیاری</small>
                            </label>

                            <input
                                id="registration_number"
                                name="registration_number"
                                type="text"
                                placeholder="شماره ثبت"
                                value="{{ old('registration_number', $profile?->registration_number) }}"
                                maxlength="30"
                            />

                            <small class="field-error registration_number" data-error="registration_number"></small>
                        </div>

                        <div class="field">
                            <label for="establishment_year">
                                سال تأسیس <b class="required">*</b>
                            </label>

                            <input
                                id="establishment_year"
                                name="establishment_year"
                                type="text"
                                placeholder="مثلاً ۱۳۹۸"
                                value="{{ old('establishment_year', $profile?->establishment_year) }}"
                                required
                                minlength="4"
                                maxlength="4"
                                pattern="[0-9۰-۹]{4}"
                                inputmode="numeric"
                            />

                            <small class="field-error establishment_year" data-error="establishment_year"></small>
                        </div>

                        <div class="field">
                            <label for="province_id">
                                استان <b class="required">*</b>
                            </label>

                            <select
                                id="province_id"
                                name="province_id"
                                required
                                data-selected="{{ old('province_id', $profile?->province_id) }}"
                            >
                                <option value="">در حال دریافت استان‌ها...</option>
                            </select>

                            <small class="field-error" data-error="province_id"></small>
                        </div>

                        <div class="field">
                            <label for="city_id">
                                شهر <b class="required">*</b>
                            </label>

                            <select
                                id="city_id"
                                name="city_id"
                                required
                                data-selected="{{ old('city_id', $profile?->city_id) }}"
                                disabled
                            >
                                <option value="">ابتدا استان را انتخاب کنید</option>
                            </select>

                            <small class="field-error" data-error="city_id"></small>
                        </div>

                        <div class="field">
                            <label for="ceo_name">
                                نام مدیرعامل <b class="required">*</b>
                            </label>

                            <input
                                id="ceo_name"
                                name="ceo_name"
                                type="text"
                                placeholder="نام و نام خانوادگی"
                                value="{{ old('ceo_name', $profile?->ceo_name) }}"
                                required
                                maxlength="100"
                            />

                            <small class="field-error ceo_name" data-error="ceo_name"></small>
                        </div>

                        <div class="field">
                            <label for="contact_mobile">
                                شماره همراه رابط شرکت <b class="required">*</b>
                            </label>

                            <input
                                id="contact_mobile"
                                name="contact_mobile"
                                type="tel"
                                placeholder="۰۹۱۲۱۲۳۴۵۶۷"
                                value="{{ old('contact_mobile', $profile?->contact_mobile) }}"
                                required
                                maxlength="15"
                                inputmode="tel"
                            />

                            <small class="field-error contact_mobile" data-error="contact_mobile"></small>
                        </div>

                        <div class="field">
                            <label for="company_email">
                                ایمیل رسمی شرکت <b class="required">*</b>
                            </label>

                            <input
                                id="company_email"
                                name="company_email"
                                type="email"
                                placeholder="info@company.ir"
                                value="{{ old('company_email', $profile?->company_email) }}"
                                required
                                maxlength="254"
                            />

                            <small class="field-error company_email" data-error="company_email"></small>
                        </div>

                        <div class="field">
                            <label for="website_url">
                                وب‌سایت
                                <small class="optional">اختیاری</small>
                            </label>

                            <input
                                id="website_url"
                                name="website_url"
                                type="text"
                                placeholder="https://example.com"
                                value="{{ old('website_url', $profile?->website_url) }}"
                                maxlength="255"
                            />

                            <small class="field-error website_url" data-error="website_url"></small>
                        </div>

                        <div class="field field-2">
                            <label for="logo_file_id">
                                لوگوی شرکت
                                <small class="optional">اختیاری</small>
                            </label>

                            <label class="upload-box" for="logo_file_id">
                            <span class="upload-icon">
                                <i class="fa-light fa-cloud-arrow-up"></i>
                            </span>

                                <span>
                                <b>انتخاب فایل</b>
                                <small id="logo_file_idName">
                                    @if($profile?->logo_file_id)
                                        فایل لوگوی قبلی ثبت شده است
                                    @else
                                        فایلی انتخاب نشده است
                                    @endif
                                </small>
                            </span>

                                <input
                                    id="logo_file_id"
                                    name="logo_file_id"
                                    type="file"
                                    accept="image/png,image/jpeg,image/webp"
                                />
                            </label>

                            @if($profile?->logo_file_id)
                                <small class="hint">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->logo_file_id) }}" target="_blank" rel="noopener">
                                        مشاهده لوگوی ثبت‌شده
                                    </a>
                                </small>
                            @endif

                            <small class="field-error" data-error="logo_file_id"></small>
                        </div>

                    </div>
                </section>

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-certificate"></i>
                    </span>

                        <div>
                            <h3>وضعیت تأییدیه فناورانه</h3>
                            <p>
                                این گزینه بیانگر خوداظهاری شرکت است و به‌معنای تأیید خودکار نیست.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field full">
                            <label for="innovation_status">
                                وضعیت تأییدیه <b class="required">*</b>
                            </label>

                            <select id="innovation_status" name="innovation_status" required>
                                <option value="">انتخاب کنید</option>

                                <option value="KNOWLEDGE_BASED"
                                    @selected(old('innovation_status', $profile?->innovation_status) === 'KNOWLEDGE_BASED')>
                                    دانش‌بنیان
                                </option>

                                <option value="TECHNOLOGY"
                                    @selected(old('innovation_status', $profile?->innovation_status) === 'TECHNOLOGY')>
                                    فناور
                                </option>

                                <option value="CREATIVE"
                                    @selected(old('innovation_status', $profile?->innovation_status) === 'CREATIVE')>
                                    خلاق
                                </option>

                                <option value="NONE"
                                    @selected(old('innovation_status', $profile?->innovation_status) === 'NONE')>
                                    فاقد تأییدیه رسمی
                                </option>

                                <option value="OTHER"
                                    @selected(old('innovation_status', $profile?->innovation_status) === 'OTHER')>
                                    سایر
                                </option>
                            </select>

                            <small class="field-error" data-error="innovation_status"></small>
                        </div>

                        <div
                            class="field full conditional hidden"
                            id="proofWrap"
                            data-existing-proof="{{ $profile?->innovation_proof ? '1' : '0' }}"
                        >

                            <label for="innovation_proof">
                                مدرک تأییدیه <b class="required">*</b>
                            </label>

                            <label class="upload-box" for="innovation_proof">
                            <span class="upload-icon">
                                <i class="fa-light fa-file-arrow-up"></i>
                            </span>

                                <span>
                                <b>بارگذاری مدرک</b>
                                <small id="innovation_proofName">
                                    @if($profile?->innovation_proof)
                                        مدرک قبلی ثبت شده است
                                    @else
                                        PDF، JPG یا PNG
                                    @endif
                                </small>
                            </span>

                                <input
                                    id="innovation_proof"
                                    name="innovation_proof"
                                    type="file"
                                    accept="application/pdf,image/jpeg,image/png"
                                />
                            </label>

                            @if($profile?->innovation_proof)
                                <small class="hint">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->innovation_proof) }}" target="_blank" rel="noopener">
                                        مشاهده مدرک ثبت‌شده
                                    </a>
                                </small>
                            @endif

                            <small class="field-error" data-error="innovation_proof"></small>

                            <small class="hint">
                                مدرک در نسخه داخلی نگهداری می‌شود.
                            </small>

                        </div>

                    </div>
                </section>

            </div>

            <div id="formMessage" class="form-message" role="status" aria-live="polite"></div>

            <div class="form-actions">
                <span></span>

                <div class="action-right">

                    <button type="button" class="btn btn-ghost" id="saveDraft">
                        ذخیره پیش‌نویس
                    </button>

                    <a class="btn btn-primary" id="nextStep" href="{{ url('/company/step2') }}">
                        مرحله بعد
                        <span><i class="fa-solid fa-arrow-left"></i></span>
                    </a>

                </div>
            </div>

        </form>

        <p class="privacy-note">
            <span>●</span>
            اطلاعات ثبت‌شده صرفاً برای بررسی و ایجاد فرصت همکاری استفاده می‌شود.
        </p>

    </section>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/archive.js') }}"></script>
    <script src="{{ asset('company/assets/js/core.js') }}" defer></script>
    <script src="{{ asset('company/assets/js/step1.js') }}" defer></script>
@endpush
