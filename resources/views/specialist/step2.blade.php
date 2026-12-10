
@extends('layouts.specialist')

@section('title', 'تحصیلات، تخصص و سوابق | آژمان')

@section('intro')
    <aside class="intro-panel">
        <div class="eyebrow">ثبت‌نام متخصصان</div>

        <h1 class="font-YekanBakh">
            تخصص شما،<br>
            <em>سرمایه همکاری است.</em>
        </h1>

        <p>
            سوابق تحصیلی، حوزه‌های تخصصی و تجربه‌های حرفه‌ای خود را
            ثبت کنید تا شناخت دقیق‌تری از توانمندی‌هایتان شکل بگیرد.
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
            رزومه و مهارت‌های شما مبنای بررسی کارشناسان خواهد بود.
        </div>
    </aside>
@endsection

@section('content')
    <section class="form-panel">

        <div class="form-heading">
            <div>
                <span class="eyebrow">فرم پروفایل متخصص</span>

                <h2 class="font-YekanBakh">
                    تحصیلات، تخصص و سوابق حرفه‌ای
                </h2>

                <p>
                    اطلاعات تحصیلی و تجربه‌های تخصصی خود را با دقت تکمیل کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
            گام <b>2</b> از ۳
        </span>
        </div>

        <nav class="stepper" aria-label="مراحل فرم">

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">1</span>
                <span>اطلاعات فردی</span>
            </div>

            <div
                class="step-link active"
                aria-current="step"
            >
                <span class="step-number font-IRANYekan-Number">2</span>
                <span>تحصیلات و تخصص</span>
            </div>

            <div class="step-link">
                <span class="step-number font-IRANYekan-Number">3</span>
                <span>زمینه همکاری</span>
            </div>

        </nav>

        <form
            id="specialistForm2"
            data-step="2"
            data-save-url="{{ route('specialist.profile.step2.save') }}"
            method="POST"
            enctype="multipart/form-data"
            novalidate
        >
            @csrf

            <div class="form-content">

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-graduation-cap"></i>
                    </span>

                        <div>
                            <h3>سوابق تحصیلی</h3>
                            <p>
                                آخرین مقطع و رشته تحصیلی خود را وارد کنید.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field">
                            <label for="degree">
                                آخرین مدرک تحصیلی
                                <b class="required">*</b>
                            </label>

                            <select id="degree" name="degree" required>
                                <option value="">انتخاب مدرک</option>

                                <option value="DIPLOMA" @selected(old('degree', $profile?->degree) === 'DIPLOMA')>
                                    دیپلم
                                </option>

                                <option value="ASSOCIATE" @selected(old('degree', $profile?->degree) === 'ASSOCIATE')>
                                    کاردانی
                                </option>

                                <option value="BACHELOR" @selected(old('degree', $profile?->degree) === 'BACHELOR')>
                                    کارشناسی
                                </option>

                                <option value="MASTER" @selected(old('degree', $profile?->degree) === 'MASTER')>
                                    کارشناسی ارشد
                                </option>

                                <option value="PHD" @selected(old('degree', $profile?->degree) === 'PHD')>
                                    دکتری تخصصی
                                </option>

                                <option value="PROFESSIONAL_DOCTORATE" @selected(old('degree', $profile?->degree) === 'PROFESSIONAL_DOCTORATE')>
                                    دکتری حرفه‌ای
                                </option>

                                <option value="POSTDOC" @selected(old('degree', $profile?->degree) === 'POSTDOC')>
                                    پسادکتری
                                </option>

                                <option value="OTHER" @selected(old('degree', $profile?->degree) === 'OTHER')>
                                    سایر
                                </option>
                            </select>

                            <small class="field-error" data-error="degree"></small>
                        </div>

                        <div class="field">
                            <label for="field_of_study">
                                رشته و گرایش تحصیلی
                                <b class="required">*</b>
                            </label>

                            <input
                                id="field_of_study"
                                name="field_of_study"
                                type="text"
                                value="{{ old('field_of_study', $profile?->field_of_study) }}"
                                placeholder="رشته و گرایش تحصیلی"
                                required
                                minlength="2"
                                maxlength="150"
                            >

                            <small
                                class="field-error field_of_study"
                                data-error="field_of_study"
                            ></small>
                        </div>

                        <div class="field full">
                            <label for="university">
                                دانشگاه / مؤسسه محل تحصیل
                                <small class="optional">اختیاری</small>
                            </label>

                            <input
                                id="university"
                                name="university"
                                type="text"
                                value="{{ old('university', $profile?->university) }}"
                                placeholder="نام دانشگاه یا مؤسسه"
                                maxlength="150"
                            >

                            <small
                                class="field-error university"
                                data-error="university"
                            ></small>
                        </div>

                    </div>
                </section>

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-microchip"></i>
                    </span>

                        <div>
                            <h3>حوزه‌های تخصصی و صنعتی</h3>
                            <p>
                                حوزه اصلی، تخصص‌های مکمل و صنایع مرتبط با تجربه خود را مشخص کنید.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field full">
                            <label for="main_specialty">
                                حوزه تخصصی اصلی
                                <b class="required">*</b>
                            </label>

                            <select
                                id="main_specialty"
                                name="main_specialty"
                                required
                            >
                                <option value="">انتخاب حوزه تخصصی اصلی</option>

                                <option value="MECHANICAL" @selected(old('main_specialty', $profile?->main_specialty) === 'MECHANICAL')>
                                    مکانیک
                                </option>

                                <option value="ELECTRICAL_ELECTRONICS" @selected(old('main_specialty', $profile?->main_specialty) === 'ELECTRICAL_ELECTRONICS')>
                                    برق و الکترونیک
                                </option>

                                <option value="COMPUTER_SOFTWARE" @selected(old('main_specialty', $profile?->main_specialty) === 'COMPUTER_SOFTWARE')>
                                    کامپیوتر و نرم‌افزار
                                </option>

                                <option value="AI_DATA_SCIENCE" @selected(old('main_specialty', $profile?->main_specialty) === 'AI_DATA_SCIENCE')>
                                    هوش مصنوعی و علم داده
                                </option>

                                <option value="MATERIALS_METALLURGY" @selected(old('main_specialty', $profile?->main_specialty) === 'MATERIALS_METALLURGY')>
                                    مواد و متالورژی
                                </option>

                                <option value="CHEMICAL_PROCESS" @selected(old('main_specialty', $profile?->main_specialty) === 'CHEMICAL_PROCESS')>
                                    شیمی و مهندسی فرایند
                                </option>

                                <option value="BIOTECHNOLOGY" @selected(old('main_specialty', $profile?->main_specialty) === 'BIOTECHNOLOGY')>
                                    زیست‌فناوری
                                </option>

                                <option value="MEDICAL_EQUIPMENT" @selected(old('main_specialty', $profile?->main_specialty) === 'MEDICAL_EQUIPMENT')>
                                    پزشکی و تجهیزات پزشکی
                                </option>

                                <option value="ENERGY_ENVIRONMENT" @selected(old('main_specialty', $profile?->main_specialty) === 'ENERGY_ENVIRONMENT')>
                                    انرژی و محیط زیست
                                </option>

                                <option value="ROBOTICS_CONTROL" @selected(old('main_specialty', $profile?->main_specialty) === 'ROBOTICS_CONTROL')>
                                    رباتیک و کنترل
                                </option>

                                <option value="AGRI_FOOD" @selected(old('main_specialty', $profile?->main_specialty) === 'AGRI_FOOD')>
                                    کشاورزی و صنایع غذایی
                                </option>

                                <option value="TECH_MANAGEMENT" @selected(old('main_specialty', $profile?->main_specialty) === 'TECH_MANAGEMENT')>
                                    مدیریت فناوری و نوآوری
                                </option>

                                <option value="INDUSTRIAL_DESIGN" @selected(old('main_specialty', $profile?->main_specialty) === 'INDUSTRIAL_DESIGN')>
                                    طراحی صنعتی
                                </option>

                                <option value="OTHER" @selected(old('main_specialty', $profile?->main_specialty) === 'OTHER')>
                                    سایر
                                </option>
                            </select>

                            <small
                                class="field-error"
                                data-error="main_specialty"
                            ></small>
                        </div>

                        <div class="field full">
                        <span class="field-label">
                            حوزه‌های صنعتی و کاربردی مورد تجربه
                            <b class="required">*</b>
                        </span>

                            <div
                                class="choice-box"
                                data-group-name="industry_experience"
                                data-min-checks="1"
                                data-max-checks="8"
                            >
                                <div class="choice-grid three">

                                    @php
                                        $industries = [
                                            'OIL_GAS_PETROCHEMICAL' => 'نفت، گاز و پتروشیمی',
                                            'ENERGY' => 'انرژی',
                                            'WATER_ENVIRONMENT' => 'آب و محیط زیست',
                                            'MINING' => 'معدن و صنایع معدنی',
                                            'METALS_STEEL' => 'فلزات و فولاد',
                                            'AUTOMOTIVE' => 'خودرو و قطعه‌سازی',
                                            'MACHINERY' => 'ماشین‌سازی',
                                            'FOOD_AGRICULTURE' => 'صنایع غذایی و کشاورزی',
                                            'PHARMA_MEDICAL' => 'دارو و تجهیزات پزشکی',
                                            'CONSTRUCTION_MATERIALS' => 'ساختمان و مصالح',
                                            'ICT' => 'فناوری اطلاعات و ارتباطات',
                                            'TRANSPORTATION' => 'حمل‌ونقل',
                                            'TEXTILE' => 'نساجی',
                                            'OTHER' => 'سایر',
                                        ];

                                        $selectedIndustries = old(
                                            'industry_experience',
                                            $profile?->industry_experience ?? []
                                        );
                                    @endphp

                                    @foreach($industries as $value => $label)
                                        <label class="choice">
                                            <input
                                                type="checkbox"
                                                name="industry_experience[]"
                                                value="{{ $value }}"
                                                @checked(in_array($value, $selectedIndustries ?? [], true))
                                            >
                                            {{ $label }}
                                        </label>
                                    @endforeach

                                </div>

                                <p class="choice-note">
                                    حداقل یک و حداکثر هشت حوزه را انتخاب کنید.
                                </p>
                            </div>

                            <small
                                class="field-error"
                                data-error="industry_experience"
                            ></small>
                        </div>

                    </div>
                </section>

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-briefcase"></i>
                    </span>

                        <div>
                            <h3>تجربه و توانمندی‌های حرفه‌ای</h3>
                            <p>
                                سابقه کاری و نمونه تجربه‌های شاخص خود را شرح دهید.
                            </p>
                        </div>
                    </div>

                    <section class="form-section form-section-2">

                        <div class="section-title">
                        <span class="section-index">
                            <i class="fa-light fa-briefcase"></i>
                        </span>

                            <div>
                                <h3>سوابق کاری</h3>
                                <p>
                                    سوابق شغلی و سازمان‌هایی را که در آن‌ها
                                    فعالیت داشته‌اید وارد کنید.
                                </p>
                            </div>
                        </div>

                        <div class="experience-table-wrapper">

                            <table class="experience-table">
                                <thead>
                                <tr>
                                    <th class="row-number">ردیف</th>
                                    <th>عنوان</th>
                                    <th>میزان سابقه (سال)</th>
                                    <th>سازمان یا شرکت</th>
                                    <th class="delete-column">حذف</th>
                                </tr>
                                </thead>

                                <tbody id="experienceTableBody"></tbody>
                            </table>

                            <div
                                class="experience-empty"
                                id="experienceEmpty"
                                @if(count($profile?->work_experience ?? []) > 0) style="display: none;" @endif
                            >
                                <i class="fa-light fa-clipboard-list"></i>
                                <span>هنوز سابقه کاری ثبت نکرده‌اید.</span>
                            </div>

                        </div>

                        <button
                            type="button"
                            class="add-experience-btn"
                            id="addExperienceBtn"
                        >
                            <i class="fa-light fa-plus"></i>
                            افزودن سابقه کاری
                        </button>

                    </section>

                    <div class="fields-grid">

                        <div class="field full">
                            <label for="skills_summary">
                                شرح مهارت‌ها و توانمندی‌ها
                                <b class="required">*</b>
                            </label>

                            <textarea
                                id="skills_summary"
                                name="skills_summary"
                                minlength="30"
                                maxlength="800"
                                required
                                placeholder="مهارت‌های تخصصی، نرم‌افزارها، ابزارها، روش‌ها و توانمندی‌های اصلی خود را شرح دهید..."
                            >{{ old('skills_summary', $profile?->skills_summary) }}</textarea>

                            <div class="field-count">
                                <span id="skillsCount">۰</span>
                                از ۸۰۰ نویسه (حداقل ۳۰ نویسه)
                            </div>

                            <small
                                class="field-error skills_summary"
                                data-error="skills_summary"
                            ></small>
                        </div>

                        <div class="field full">
                            <label for="cv_file_id">
                                رزومه
                                @if(!$profile?->cv_file_id)
                                    <b class="required">*</b>
                                @else
                                    <small class="optional">برای جایگزینی، فایل جدید انتخاب کنید</small>
                                @endif
                            </label>

                            <label class="upload-box" for="cv_file_id">

                            <span class="upload-icon">
                                <i class="fa-light fa-file-arrow-up"></i>
                            </span>

                                <span>
                                <b>انتخاب فایل رزومه</b>

                                <small id="cvFileName">
                                    @if($profile?->cv_file_id)
                                        رزومه قبلی ثبت شده است؛ برای جایگزینی فایل جدید انتخاب کنید.
                                    @else
                                        PDF، DOC یا DOCX — حداکثر ۱۰ مگابایت
                                    @endif
                                </small>
                            </span>

                                <input
                                    id="cv_file_id"
                                    name="cv_file_id"
                                    type="file"
                                    accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                    @required(!$profile?->cv_file_id)
                                    data-file-name="#cvFileName"
                                >

                            </label>

                            @if($profile?->cv_file_id)
                                <small class="hint">
                                    <a
                                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->cv_file_id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        مشاهده رزومه ثبت‌شده
                                    </a>
                                </small>
                            @endif

                            <small
                                class="field-error"
                                data-error="cv_file_id"
                            ></small>

                            <small class="hint">
                                فایل باید با فرمت PDF، DOC یا DOCX و حداکثر ۱۰ مگابایت باشد.
                            </small>
                        </div>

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
                    data-previous="{{ route('specialist.profile.step1') }}"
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
                        id="nextStep"
                        data-next="{{ route('specialist.profile.step3') }}"
                    >
                        مرحله بعد

                        <span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </span>
                    </button>

                </div>

            </div>

        </form>

        <p class="privacy-note">
            <span>●</span>
            اطلاعات و رزومه شما صرفاً برای بررسی کارشناسان مجموعه استفاده خواهد شد.
        </p>

    </section>
@endsection

@push('scripts')
    <script>
        window.specialistWorkExperiences = @json(
        old('work_experiences', $profile?->work_experience ?? [])
    );
    </script>

    <script src="{{ asset('specialist/assets/js/core.js') }}" defer></script>
    <script src="{{ asset('specialist/assets/js/step2.js') }}" defer></script>
@endpush
