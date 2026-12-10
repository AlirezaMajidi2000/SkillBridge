
@extends('layouts.company')

@section('title', 'نیازها و فرصت‌های همکاری | آژمان')

@section('content')

    @php
        $profile = auth()->user()->companyProfile;

        $noCurrentNeed = old(
            'no_current_need',
            $profile?->no_current_need === null
                ? null
                : ($profile->no_current_need ? 'true' : 'false')
        );

        $specialistNeeds = old(
            'specialist_needs',
            $profile?->specialist_needs ?? []
        );

        $profileConsent = old(
            'profile_consent',
            $profile?->profile_consent === null
                ? null
                : ($profile->profile_consent ? 'true' : 'false')
        );

        $hasNeed = $noCurrentNeed === 'false';
    @endphp

    <section class="form-panel">

        <div class="form-heading">
            <div>
                <span class="eyebrow">فرم اطلاعات شرکت</span>
                <h2 class="font-YekanBakh">نیازها و فرصت‌های همکاری</h2>
                <p>
                    نیازهای تخصصی و ظرفیت همکاری شرکت با متخصصان را مشخص کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
                گام <b>4</b> از ۴
            </span>
        </div>

        <nav class="stepper" aria-label="مراحل فرم">

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">1</span>
                <span>اطلاعات پایه شرکت</span>
            </div>

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">2</span>
                <span>معرفی فناوری و محصولات</span>
            </div>

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">3</span>
                <span>توانمندی‌ها و سوابق</span>
            </div>

            <div class="step-link active" aria-current="step">
                <span class="step-number font-IRANYekan-Number">4</span>
                <span>نیازها و فرصت‌های همکاری</span>
            </div>

        </nav>

        <form
            id="companyForm"
            method="POST"
            action="{{ route('company.profile.step4.save') }}"
            data-save-url="{{ route('company.profile.step4.save') }}"
            enctype="multipart/form-data"
            novalidate
        >
            @csrf

            <div class="form-content">

                <section class="form-section">

                    <div class="section-title">
                        <span class="section-index">
                            <i class="fa-light fa-user-magnifying-glass"></i>
                        </span>

                        <div>
                            <h3>نیاز تخصصی شرکت</h3>
                            <p>
                                وضعیت نیاز فعلی را مشخص کنید. در صورت داشتن نیاز،
                                زمینه‌ها و شرح مسئله را تکمیل کنید.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid-2">

                        <div class="field full">

                            <div class="radio-card">

                                <label>
                                    <input
                                        type="radio"
                                        name="no_current_need"
                                        value="true"
                                        required
                                        @checked($noCurrentNeed === 'true')
                                    />

                                    <span>
                                        <b>در حال حاضر نیاز تخصصی نداریم</b>
                                        <small>
                                            بخش شرح نیاز و زمینه‌های تخصصی غیرفعال می‌شود.
                                        </small>
                                    </span>
                                </label>

                                <label>
                                    <input
                                        type="radio"
                                        name="no_current_need"
                                        value="false"
                                        required
                                        @checked($noCurrentNeed === 'false')
                                    />

                                    <span>
                                        <b>نیاز تخصصی داریم</b>
                                        <small>
                                            زمینه‌های نیاز و شرح مسئله را مشخص می‌کنیم.
                                        </small>
                                    </span>
                                </label>

                            </div>

                            <small class="field-error" data-error="no_current_need"></small>

                        </div>

                        <div
                            id="needFields"
                            class="conditional fields-grid-2 {{ $hasNeed ? '' : 'hidden' }}"
                        >

                            <div class="field full">

                                <label>
                                    زمینه‌های نیاز تخصصی
                                    <b class="required">*</b>
                                    <small class="optional">حداقل ۱ و حداکثر ۸ مورد</small>
                                </label>

                                <div class="choice-grid">

                                    @php
                                        $needOptions = [
                                            0 => 'تحقیق و توسعه',
                                            1 => 'طراحی و مهندسی',
                                            2 => 'توسعه یا ارتقای فناوری',
                                            3 => 'ساخت نمونه اولیه',
                                            4 => 'آزمون و ارزیابی',
                                            5 => 'استانداردسازی و اخذ گواهینامه',
                                            6 => 'بهینه‌سازی تولید و فرایند',
                                            7 => 'تجاری‌سازی فناوری',
                                            8 => 'بازاریابی و فروش',
                                            9 => 'صادرات و توسعه بازار',
                                            10 => 'مالکیت فکری و ثبت اختراع',
                                            11 => 'تأمین مالی و جذب سرمایه',
                                            12 => 'همکاری با دانشگاه یا مرکز پژوهشی',
                                            13 => 'سایر',
                                        ];
                                    @endphp

                                    @foreach($needOptions as $value => $label)
                                        <label class="choice">
                                            <input
                                                type="checkbox"
                                                name="specialist_needs[]"
                                                value="{{ $value }}"
                                                @checked(in_array((string) $value, array_map('strval', (array) $specialistNeeds), true))
                                            />
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach

                                </div>

                                <small class="field-error" data-error="specialist_needs"></small>

                            </div>

                            <div class="field">

                                <label for="need_description">
                                    شرح کوتاه نیاز یا چالش
                                    <b class="required">*</b>
                                </label>

                                <textarea
                                    id="need_description"
                                    name="need_description"
                                    placeholder="مسئله و خروجی مورد انتظار را روشن توضیح دهید."
                                    minlength="30"
                                    maxlength="800"
                                    @required($hasNeed)
                                >{{ old('need_description', $profile?->need_description) }}</textarea>

                                <small class="field-error" data-error="need_description"></small>

                            </div>

                        </div>

                    </div>

                </section>

                <section class="form-section">

                    <div class="section-title">
                        <span class="section-index">
                            <i class="fa-light fa-folder-open"></i>
                        </span>

                        <div>
                            <h3>فایل‌های معرفی</h3>
                            <p>
                                کاتالوگ PDF و تصاویر محصول یا مجموعه را بارگذاری کنید.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field">

                            <label for="brochure_file_id">
                                کاتالوگ یا فایل معرفی
                                <small class="optional">PDF، حداکثر ۱۵ مگابایت</small>
                            </label>

                            <label class="upload-box" for="brochure_file_id">

                                <span class="upload-icon">
                                    <i class="fa-light fa-file-pdf"></i>
                                </span>

                                <span>
                                    <b>انتخاب کاتالوگ</b>
                                    <small id="brochure_file_idName">
                                        {{ $profile?->brochure_file_id ? 'فایل قبلی بارگذاری شده است' : 'فقط PDF' }}
                                    </small>
                                </span>

                                <input
                                    id="brochure_file_id"
                                    name="brochure_file_id"
                                    type="file"
                                    accept=".pdf,application/pdf"
                                />

                            </label>

                            @if($profile?->brochure_file_id)
                                <a
                                    href="{{ asset('storage/' . $profile->brochure_file_id) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    مشاهده کاتالوگ قبلی
                                </a>
                            @endif

                            <small class="field-error" data-error="brochure_file_id"></small>

                        </div>

                        <div class="field">

                            <label for="image_file_ids">
                                تصاویر محصول یا مجموعه
                                <small class="optional">
                                    حداکثر ۵ تصویر، هرکدام ۵ مگابایت
                                </small>
                            </label>

                            <label class="upload-box" for="image_file_ids">

                                <span class="upload-icon">
                                    <i class="fa-light fa-images"></i>
                                </span>

                                <span>
                                    <b>انتخاب تصاویر</b>
                                    <small id="image_file_idsName">JPG، PNG یا WEBP</small>
                                </span>

                                <input
                                    id="image_file_ids"
                                    name="image_file_ids[]"
                                    type="file"
                                    multiple
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                />

                            </label>

                            @if(!empty($profile?->image_file_ids))
                                <div class="existing-images">
                                    <p>تصاویر قبلی:</p>

                                    @foreach($profile->image_file_ids as $image)
                                        <a
                                            href="{{ asset('storage/' . $image) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            مشاهده تصویر {{ $loop->iteration }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <small class="field-error" data-error="image_file_ids"></small>

                        </div>

                    </div>

                </section>

                <section class="form-section">

                    <div class="section-title">
                        <span class="section-index">
                            <i class="fa-light fa-shield-check"></i>
                        </span>

                        <div>
                            <h3>رضایت‌نامه نگهداری و معرفی پروفایل</h3>
                            <p>لطفاً یکی از گزینه‌های زیر را انتخاب کنید.</p>
                        </div>
                    </div>

                    <div class="consent-box">

                        <p>
                            با انتخاب گزینه «رضایت دارم»، موافقت می‌کنم اطلاعات،
                            مدارک و مستندات مربوط به شرکت که در این فرم ارائه کرده‌ام،
                            برای بررسی کارشناسان، نگهداری در بانک اطلاعاتی شرکت‌های
                            فناور آژمان و معرفی شرکت به متخصصان متناسب با حوزه فعالیت،
                            محصولات و نیازهای تخصصی آن استفاده شود. می‌دانم که ثبت
                            پروفایل شرکت به‌معنای تضمین جذب نیرو یا آغاز همکاری نیست
                            و معرفی متخصصان و ایجاد فرصت‌های همکاری صرفاً پس از بررسی
                            و تصمیم کارشناسان انجام می‌شود. همچنین می‌توانم از طریق
                            راه‌های ارتباطی سامانه، درخواست غیرفعال‌سازی پروفایل شرکت
                            خود را ثبت کنم.
                        </p>

                        <div class="consent-options">

                            <label class="choice choice-2">
                                <input
                                    type="radio"
                                    id="consentYes"
                                    name="profile_consent"
                                    value="true"
                                    required
                                    @checked($profileConsent === 'true')
                                />
                                رضایت دارم و با موارد فوق موافقم.
                            </label>

                            <label class="choice choice-2">
                                <input
                                    type="radio"
                                    id="consentNo"
                                    name="profile_consent"
                                    value="false"
                                    required
                                    @checked($profileConsent === 'false')
                                />
                                رضایت ندارم.
                            </label>

                        </div>

                        <small class="field-error" data-error="profile_consent"></small>

                    </div>

                </section>

            </div>

            <div id="formMessage" class="form-message" role="status" aria-live="polite"></div>

            <div class="form-actions">

                <a class="btn btn-ghost" href="{{ url('/company/step3') }}">
                    <i class="fa-solid fa-arrow-right"></i>
                    مرحله قبل
                </a>

                <div class="action-right">

                    <button type="button" class="btn btn-ghost" id="saveDraft">
                        ذخیره پیش‌نویس
                    </button>

                    <button type="submit" class="btn btn-primary" id="submitForm">
                        ثبت نهایی اطلاعات
                        <span>
                            <i class="fa-regular fa-circle-check"></i>
                        </span>
                    </button>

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
    <script src="{{ asset('company/assets/js/core.js') }}" defer></script>
    <script src="{{ asset('company/assets/js/step4.js') }}" defer></script>
@endpush
