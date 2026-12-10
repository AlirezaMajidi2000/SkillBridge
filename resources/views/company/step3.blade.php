
@extends('layouts.company')

@section('title', 'توانمندی‌ها و سوابق | آژمان')

@section('content')

    <section class="form-panel">

        <div class="form-heading">
            <div>
                <span class="eyebrow">فرم اطلاعات شرکت</span>
                <h2 class="font-YekanBakh">توانمندی‌ها و سوابق</h2>
                <p>
                    ظرفیت تیم تخصصی، زیرساخت‌ها و دستاوردهای شاخص شرکت را ثبت کنید.
                </p>
            </div>

            <span class="step-counter font-IRANYekan-Number">
            گام <b>3</b> از ۴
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

            <div class="step-link active" aria-current="step">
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
            action="{{ route('company.profile.step3.save') }}"
            data-save-url="{{ route('company.profile.step3.save') }}"
            enctype="multipart/form-data"
            novalidate
        >

            @csrf

            <div class="form-content">

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-people-group"></i>
                    </span>

                        <div>
                            <h3>ظرفیت انسانی</h3>
                            <p>تعداد اعضای تیم و تخصص‌های اصلی آن را مشخص کنید.</p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field field-2">
                            <label for="technical_team_size">
                                تعداد اعضای تیم تخصصی <b class="required">*</b>
                            </label>

                            <input
                                id="technical_team_size"
                                name="technical_team_size"
                                type="text"
                                placeholder="تعداد اعضا"
                                value="{{ old('technical_team_size', $profile?->technical_team_size) }}"
                                required
                                minlength="1"
                                maxlength="10"
                            />

                            <small class="field-error technical_team_size" data-error="technical_team_size"></small>
                        </div>

                    </div>
                </section>

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-industry"></i>
                    </span>

                        <div>
                            <h3>زیرساخت و تجربه</h3>
                            <p>فقط امکانات و دستاوردهای شاخص و مرتبط را بنویسید.</p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field">
                            <label for="key_capabilities">
                                امکانات و تجهیزات شاخص
                                <small class="optional">اختیاری</small>
                            </label>

                            <textarea
                                id="key_capabilities"
                                name="key_capabilities"
                                placeholder="حداکثر ۷۰۰ نویسه"
                                maxlength="700"
                            >{{ old('key_capabilities', $profile?->key_capabilities) }}</textarea>

                            <small class="field-error key_capabilities" data-error="key_capabilities"></small>
                        </div>

                        <div class="field">
                            <label for="key_achievements">
                                پروژه‌ها و دستاوردهای شاخص
                                <small class="optional">اختیاری</small>
                            </label>

                            <textarea
                                id="key_achievements"
                                name="key_achievements"
                                placeholder="عنوان، سال و نتیجه هر دستاورد را کوتاه بنویسید."
                                maxlength="700"
                            >{{ old('key_achievements', $profile?->key_achievements) }}</textarea>

                            <small class="field-error key_achievements" data-error="key_achievements"></small>
                        </div>

                        <div class="field field-2">
                            <label for="collaborations">
                                همکاری با دانشگاه‌ها و صنایع
                                <small class="optional">اختیاری</small>
                            </label>

                            <textarea
                                id="collaborations"
                                name="collaborations"
                                placeholder="نام نهاد، نوع همکاری و نتیجه"
                                maxlength="700"
                            >{{ old('collaborations', $profile?->collaborations) }}</textarea>

                            <small class="field-error collaborations" data-error="collaborations"></small>
                        </div>

                    </div>
                </section>

                <section class="form-section">

                    <div class="section-title">
                    <span class="section-index">
                        <i class="fa-light fa-file-circle-check"></i>
                    </span>

                        <div>
                            <h3>گواهینامه‌ها و تأییدیه‌ها</h3>
                            <p>
                                حداکثر پنج فایل PDF، JPG یا PNG؛ اطلاعات تکمیلی
                                می‌تواند توسط کارشناس تکمیل شود.
                            </p>
                        </div>
                    </div>

                    <div class="fields-grid">

                        <div class="field full">

                            <label for="certificate_files">
                                فایل گواهینامه‌ها
                                <small class="optional">
                                    حداکثر ۵ فایل، هرکدام ۱۰ مگابایت
                                </small>
                            </label>

                            <label class="upload-box" for="certificate_files">

                            <span class="upload-icon">
                                <i class="fa-light fa-file-arrow-up"></i>
                            </span>

                                <span>
                                <b>انتخاب فایل‌ها</b>
                                <small id="certificate_filesName">PDF، JPG یا PNG</small>
                            </span>

                                <input
                                    id="certificate_files"
                                    name="certificate_files[]"
                                    type="file"
                                    multiple
                                    accept="application/pdf,image/jpeg,image/png"
                                />

                            </label>

                            <small class="field-error certificate_files" data-error="certificate_files"></small>

                        </div>

                        <div id="certificateMeta" class="certificate-meta"></div>

                        @if(is_array($profile?->certificate_files) && count($profile->certificate_files))

                            <div class="field full">
                                <label>گواهینامه‌های بارگذاری‌شده قبلی</label>

                                <div class="existing-certificates">

                                    @foreach($profile->certificate_files as $certificate)

                                        @if(is_array($certificate) && !empty($certificate['path']))

                                            <div class="existing-certificate">

                                                <a
                                                    href="{{ asset('storage/' . $certificate['path']) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    {{ $certificate['title'] ?? $certificate['original_name'] ?? 'مشاهده گواهینامه' }}
                                                </a>

                                                @if(!empty($certificate['issuer']))
                                                    <span>{{ $certificate['issuer'] }}</span>
                                                @endif

                                                @if(!empty($certificate['expiry']))
                                                    <span>اعتبار: {{ $certificate['expiry'] }}</span>
                                                @endif

                                            </div>

                                        @endif

                                    @endforeach

                                </div>
                            </div>

                        @endif

                    </div>
                </section>

            </div>

            <div id="formMessage" class="form-message" role="status" aria-live="polite"></div>

            <div class="form-actions">

                <a class="btn btn-ghost" href="{{ url('/company/step2') }}">
                    <i class="fa-solid fa-arrow-right"></i>
                    مرحله قبل
                </a>

                <div class="action-right">

                    <button type="button" class="btn btn-ghost" id="saveDraft">
                        ذخیره پیش‌نویس
                    </button>

                    <a class="btn btn-primary" href="{{ url('/company/step4') }}" id="nextStep">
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
    <script src="{{ asset('company/assets/js/step3.js') }}" defer></script>
@endpush
