
@extends('layouts.specialist')

@section('title', 'اطلاعات فردی و ارتباطی | آژمان')

{{-- بخش معرفی مرحله اول --}}
@section('intro')

    <aside class="intro-panel">

        <div class="eyebrow">ثبت‌نام متخصصان</div>

        <h1 class="font-YekanBakh">
            دانش و تجربه شما<br>
            <em>ارزشمند است.</em>
        </h1>

        <p>
            در سه گام، پروفایل حرفه‌ای خود را تکمیل کنید تا
            کارشناسان مجموعه بتوانند زمینه‌های مناسب همکاری را بررسی
            کنند.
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
            اطلاعات شما پس از بررسی کارشناسان در بانک متخصصان قرار می‌گیرد.
        </div>

    </aside>

@endsection


{{-- محتوای فرم مرحله اول --}}
@section('content')

    <section class="form-panel">

        <div class="form-heading">

            <div>
                <span class="eyebrow">فرم پروفایل متخصص</span>

                <h2 class="font-YekanBakh">
                    اطلاعات فردی و ارتباطی
                </h2>

                <p>
                    مشخصات هویتی، محل سکونت و راه‌های ارتباطی خود را
                    وارد کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
            گام <b>1</b> از ۳
        </span>

        </div>


        {{-- نوار مراحل --}}
        <nav class="stepper" aria-label="مراحل فرم">

            <div
                class="step-link active"
                aria-current="step"
            >
                <span class="step-number font-IRANYekan-Number">1</span>
                <span>اطلاعات فردی</span>
            </div>

            <div class="step-link">
                <span class="step-number font-IRANYekan-Number">2</span>
                <span>تحصیلات و تخصص</span>
            </div>

            <div class="step-link">
                <span class="step-number font-IRANYekan-Number">3</span>
                <span>زمینه همکاری</span>
            </div>

        </nav>


        <form
            id="specialistForm1"
            data-step="1"
            data-save-url="{{ route('specialist.profile.step1.save') }}"
            novalidate
        >
            @csrf
            <div class="form-content">

                <section class="form-section">

                    <div class="section-title">

                    <span class="section-index">
                        <i class="fa-light fa-user"></i>
                    </span>

                        <div>
                            <h3>مشخصات فردی</h3>
                            <p>
                                اطلاعات پایه و وضعیت فعالیت حرفه‌ای.
                            </p>
                        </div>

                    </div>


                    <div class="fields-grid">

                        {{-- نام --}}
                        <div class="field">

                            <label for="full_name">
                                نام
                            </label>

                            <input
                                id="full_name"
                                name="full_name"
                                type="text"
                                minlength="2"
                                maxlength="120"
                                value="{{ $user->first_name }}"
                                disabled
                            >

                            <small
                                class="field-error"
                                data-error="full_name"
                            ></small>

                        </div>


                        {{-- نام خانوادگی --}}
                        <div class="field">

                            <label for="last_name">
                                نام خانوادگی
                            </label>

                            <input
                                id="last_name"
                                name="last_name"
                                type="text"
                                minlength="2"
                                maxlength="120"
                                value="{{ $user->last_name }}"
                                disabled
                            >

                            <small
                                class="field-error"
                                data-error="last_name"
                            ></small>

                        </div>


                        {{-- شماره همراه --}}
                        <div class="field">

                            <label for="mobile">
                                شماره همراه
                            </label>

                            <input
                                id="mobile"
                                name="mobile"
                                type="tel"
                                maxlength="15"
                                inputmode="tel"
                                data-pattern="iran-mobile"
                                value="{{ $user->phone }}"
                                disabled
                            >

                            <small
                                class="field-error"
                                data-error="mobile"
                            ></small>

                            <small class="hint">
                                شماره همراه پس از اتصال سامانه، از
                                طریق کد یک‌بارمصرف تأیید خواهد شد.
                            </small>

                        </div>


                        {{-- ایمیل --}}
                        <div class="field">

                            <label for="email">
                                ایمیل
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                maxlength="254"
                                value="{{ $user->email }}"
                                disabled
                            >

                            <small
                                class="field-error"
                                data-error="email"
                            ></small>

                        </div>


                        {{-- استان --}}
                        <div class="field">

                            <label for="province_id">
                                استان محل سکونت
                                <b class="required">*</b>
                            </label>

                            <select
                                id="province_id"
                                name="province_id"
                                data-selected="{{ $profile?->province_id }}"
                                required
                            >
                                <option value="">
                                    انتخاب استان
                                </option>
                            </select>

                            <small
                                class="field-error"
                                data-error="province_id"
                            ></small>

                        </div>


                        {{-- شهر --}}
                        <div class="field">

                            <label for="city_id">
                                شهر محل سکونت
                                <b class="required">*</b>
                            </label>

                            <select
                                id="city_id"
                                name="city_id"
                                data-selected="{{ $profile?->city_id }}"
                                required
                                disabled
                            >
                                <option value="">
                                    ابتدا استان را انتخاب کنید
                                </option>
                            </select>

                            <small
                                class="field-error"
                                data-error="city_id"
                            ></small>

                        </div>


                        {{-- سازمان --}}
                        <div class="field">

                            <label for="organization">
                                سازمان یا محل فعالیت فعلی

                                <small class="optional">
                                    اختیاری
                                </small>
                            </label>

                            <input
                                id="organization"
                                name="organization"
                                type="text"
                                placeholder="نام سازمان، شرکت یا مؤسسه"
                                maxlength="150"
                                value="{{ $profile?->organization }}"
                            >

                            <small
                                class="field-error organization"
                                data-error="organization"
                            ></small>

                        </div>


                        {{-- عنوان شغلی --}}
                        <div class="field">

                            <label for="job_title">
                                سمت یا عنوان شغلی فعلی
                                <b class="required">*</b>
                            </label>

                            <input
                                id="job_title"
                                name="job_title"
                                type="text"
                                placeholder="مثلاً کارشناس ارشد تحقیق و توسعه"
                                required
                                minlength="2"
                                maxlength="120"
                                value="{{ $profile?->job_title }}"
                            >

                            <small
                                class="field-error job_title"
                                data-error="job_title"
                            ></small>

                        </div>


                        {{-- وضعیت فعالیت حرفه‌ای --}}
                        <div class="field full">

                            <label for="employment_status">
                                وضعیت فعالیت حرفه‌ای
                                <b class="required">*</b>
                            </label>

                            <select
                                id="employment_status"
                                name="employment_status"
                                required
                            >

                                <option value="">
                                    انتخاب وضعیت فعالیت
                                </option>

                                <option
                                    value="EMPLOYED"
                                    {{ $profile?->employment_status === 'EMPLOYED' ? 'selected' : '' }}
                                >
                                    شاغل
                                </option>

                                <option
                                    value="INDEPENDENT_CONSULTANT"
                                    {{ $profile?->employment_status === 'INDEPENDENT_CONSULTANT' ? 'selected' : '' }}
                                >
                                    مشاور مستقل
                                </option>

                                <option
                                    value="FACULTY_MEMBER"
                                    {{ $profile?->employment_status === 'FACULTY_MEMBER' ? 'selected' : '' }}
                                >
                                    عضو هیئت علمی
                                </option>

                                <option
                                    value="RESEARCHER"
                                    {{ $profile?->employment_status === 'RESEARCHER' ? 'selected' : '' }}
                                >
                                    پژوهشگر
                                </option>

                                <option
                                    value="STUDENT"
                                    {{ $profile?->employment_status === 'STUDENT' ? 'selected' : '' }}
                                >
                                    دانشجو
                                </option>

                                <option
                                    value="RETIRED"
                                    {{ $profile?->employment_status === 'RETIRED' ? 'selected' : '' }}
                                >
                                    بازنشسته
                                </option>

                                <option
                                    value="SEEKING_COLLABORATION"
                                    {{ $profile?->employment_status === 'SEEKING_COLLABORATION' ? 'selected' : '' }}
                                >
                                    جویای همکاری
                                </option>

                                <option
                                    value="OTHER"
                                    {{ $profile?->employment_status === 'OTHER' ? 'selected' : '' }}
                                >
                                    سایر
                                </option>

                            </select>

                            <small
                                class="field-error"
                                data-error="employment_status"
                            ></small>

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
                    disabled
                >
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
                        data-next="{{ route('specialist.profile.step2') }}"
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
            اطلاعات ثبت‌شده صرفاً برای بررسی تخصص و ایجاد فرصت‌های همکاری
            استفاده می‌شود.
        </p>

    </section>

@endsection


{{-- فایل‌های JavaScript مرحله اول --}}
@push('scripts')

    <script
        src="{{ asset('specialist/assets/js/core.js') }}"
        defer
    ></script>

    <script
        src="{{ asset('specialist/assets/js/step1.js') }}"
        defer
    ></script>

@endpush
