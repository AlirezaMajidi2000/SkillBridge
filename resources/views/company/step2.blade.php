@extends('layouts.company')

@section('title', 'معرفی فناوری و محصولات | آژمان')

@section('content')

    <section class="form-panel">

        <div class="form-heading">
            <div>
                <span class="eyebrow">فرم اطلاعات شرکت</span>
                <h2 class="font-YekanBakh">معرفی فناوری و محصولات</h2>
                <p>
                    حوزه فعالیت، فناوری محوری و محصولات یا خدمات شرکت را معرفی کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
            گام <b>2</b> از ۴
        </span>
        </div>

        <nav class="stepper" aria-label="مراحل فرم">

            <div class="step-link done">
                <span class="step-number font-IRANYekan-Number">1</span>
                <span>اطلاعات پایه شرکت</span>
            </div>

            <div class="step-link active" aria-current="step">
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
            action="{{ route('company.profile.step2.save') }}"
            data-save-url="{{ route('company.profile.step2.save') }}"
            novalidate
        >
            @csrf

            <div class="form-content">

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-layer-group"></i>
                    </span>

                        <div>
                            <h3>حوزه فعالیت</h3>
                            <p>یک حوزه اصلی و حداکثر پنج حوزه فرعی انتخاب کنید.</p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field field-2">
                            <label for="main_domain">
                                حوزه اصلی فعالیت <b class="required">*</b>
                            </label>

                            <select
                                id="main_domain"
                                name="main_domain"
                                data-selected="{{ old('main_domain', $profile?->main_domain) }}"
                                required
                            >
                                <option value="">انتخاب کنید</option>
                            </select>

                            <small class="field-error" data-error="main_domain"></small>
                        </div>

                        <div class="field full">
                            <label>
                                حوزه‌های فرعی
                                <small class="optional">حداکثر ۵ مورد</small>
                            </label>

                            <div
                                id="secondary_domains"
                                class="choice-grid"
                                data-selected='@json(old("secondary_domains", $profile?->secondary_domains ?? []))'
                            ></div>
                        </div>

                        <div class="field field-2">
                            <label for="company_summary">
                                معرفی کوتاه شرکت <b class="required">*</b>
                            </label>

                            <textarea
                                id="company_summary"
                                name="company_summary"
                                placeholder="شرکت چه مسئله‌ای را حل می‌کند و در چه زمینه‌ای فعالیت دارد؟"
                                required
                                minlength="50"
                                maxlength="1000"
                            >{{ old('company_summary', $profile?->company_summary) }}</textarea>

                            <small class="field-error company_summary" data-error="company_summary"></small>
                        </div>

                        <div class="field field-2">
                            <label for="development_stage">
                                وضعیت توسعه فناوری/محصول شاخص <b class="required">*</b>
                            </label>

                            <select
                                id="development_stage"
                                name="development_stage"
                                data-selected="{{ old('development_stage', $profile?->development_stage) }}"
                                required
                            >
                                <option value="">انتخاب کنید</option>
                            </select>

                            <small class="field-error" data-error="development_stage"></small>
                        </div>

                    </div>
                </section>

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-boxes-stacked"></i>
                    </span>

                        <div>
                            <h3>محصولات و خدمات</h3>
                            <p>
                                حداقل یک و حداکثر ده مورد ثبت کنید.
                                ترتیب ثبت در رزومه حفظ می‌شود.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field full">

                            <div id="offeringsList" class="offerings-list"></div>

                            <button
                                type="button"
                                class="btn btn-outline add-button font-IRANYekan"
                                id="addOffering"
                            >
                                افزودن محصول/خدمت
                                <i class="fa-solid fa-plus"></i>
                            </button>

                        </div>

                    </div>
                </section>

            </div>

            <div id="formMessage" class="form-message" role="status" aria-live="polite"></div>

            <div class="form-actions">

                <a class="btn btn-ghost" href="{{ route('company.profile.step1') }}">
                    <i class="fa-solid fa-arrow-right"></i>
                    مرحله قبل
                </a>

                <div class="action-right">

                    <button type="button" class="btn btn-ghost" id="saveDraft">
                        ذخیره پیش‌نویس
                    </button>

                    <a class="btn btn-primary" href="{{ url('/company/step3') }}" id="nextStep">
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

    <script>
        window.companyStep2Initial = {
            products: @json(old('offerings', $profile?->offerings ?? []))
        };
    </script>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/archive.js') }}"></script>
    <script src="{{ asset('company/assets/js/core.js') }}" defer></script>
    <script src="{{ asset('company/assets/js/step2.js') }}" defer></script>
@endpush
