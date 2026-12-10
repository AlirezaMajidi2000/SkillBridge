
@extends('layouts.admin')

@section('title', 'پروفایل مدیر')

@php
    $admin = auth()->user();
    $hasUsername = \Illuminate\Support\Facades\Schema::hasColumn('users', 'username');
    $adminFullname = trim(($admin->first_name ?? '') . ' ' . ($admin->last_name ?? ''));
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icon/FontAwesome.Pro.6.5.2/css/all.css') }}">
@endpush

@section('content')

    <div class="crumb">آژمان / پنل مدیریت / پروفایل مدیر</div>

    <div class="page-head">
        <div>
            <h1 class="font-YekanBakh">پروفایل مدیر</h1>
            <p>مدیریت مشخصات حساب کاربری و تنظیمات امنیتی مدیر.</p>
        </div>
    </div>

    <div class="grid two-col">

        <div class="edit_information">

            <div class="section-title">
                <h2>ویرایش اطلاعات مدیر</h2>
            </div>

            <div class="card">

                <form
                    id="adminProfileForm"
                    action="{{ route('admin.profile.update') }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        <div class="field">
                            <label for="admin_first_name">نام</label>

                            <input
                                id="admin_first_name"
                                class="admin_first_name"
                                type="text"
                                name="first_name"
                                value="{{ old('first_name', $admin->first_name) }}"
                                placeholder="نام"
                                autocomplete="given-name"
                            >

                            <small class="admin_first_name_msg"></small>
                        </div>

                        <div class="field">
                            <label for="admin_last_name">نام خانوادگی</label>

                            <input
                                id="admin_last_name"
                                class="admin_last_name"
                                type="text"
                                name="last_name"
                                value="{{ old('last_name', $admin->last_name) }}"
                                placeholder="نام خانوادگی"
                                autocomplete="family-name"
                            >

                            <small class="admin_last_name_msg"></small>
                        </div>

                        <div class="field">
                            <label for="admin_email">ایمیل</label>

                            <input
                                id="admin_email"
                                class="admin_email"
                                type="email"
                                name="email"
                                value="{{ old('email', $admin->email) }}"
                                placeholder="admin@example.com"
                                autocomplete="email"
                            >

                            <small class="admin_email_msg"></small>
                        </div>

                        <div class="field">
                            <label for="admin_phone">شماره تماس</label>

                            <input
                                id="admin_phone"
                                class="admin_phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone', $admin->phone) }}"
                                placeholder="09121234567"
                                autocomplete="tel"
                            >

                            <small class="admin_phone_msg"></small>
                        </div>

                        @if($hasUsername)
                            <div class="field">
                                <label for="admin_username">نام کاربری</label>

                                <input
                                    id="admin_username"
                                    class="admin_username"
                                    type="text"
                                    name="username"
                                    value="{{ old('username', $admin->username) }}"
                                    placeholder="نام کاربری"
                                    autocomplete="username"
                                >

                                <small class="admin_username_msg"></small>
                            </div>
                        @endif

                        <div class="field">
                            <label for="admin_password">رمز عبور جدید</label>

                            <div class="password-wrapper">
                                <input
                                    id="admin_password"
                                    class="admin_password"
                                    type="password"
                                    name="password"
                                    placeholder="در صورت نیاز وارد کنید"
                                    autocomplete="new-password"
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    aria-label="نمایش رمز عبور"
                                >
                                    <i class="fa-light fa-eye"></i>
                                </button>
                            </div>

                            <small class="admin_password_msg"></small>
                        </div>

                        <div class="field">
                            <label for="admin_password_confirm">تکرار رمز عبور جدید</label>

                            <div class="password-wrapper">
                                <input
                                    id="admin_password_confirm"
                                    class="admin_password_confirm"
                                    type="password"
                                    name="password_confirmation"
                                    placeholder="تکرار رمز عبور جدید"
                                    autocomplete="new-password"
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    aria-label="نمایش رمز عبور"
                                >
                                    <i class="fa-light fa-eye"></i>
                                </button>
                            </div>

                            <small class="admin_password_confirm_msg"></small>
                        </div>

                    </div>

                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary admin_save"
                        >
                            ذخیره تغییرات
                        </button>

                        <button
                            type="button"
                            class="btn btn-outline admin_cancel"
                        >
                            انصراف
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div
            class="card admin_information"
            style="text-align: center; padding: 23px"
        >

            <div
                class="avatar admin_avatar"
                style="
                    width: 76px;
                    height: 76px;
                    border-radius: 22px;
                    margin: auto;
                    font-size: 25px;
                "
            >
                {{ mb_substr($admin->first_name ?? 'م', 0, 1) }}
            </div>

            <h2
                class="admin_display_name"
                style="font-size: 16px; margin: 10px 0 0"
            >
                {{ $adminFullname }}
            </h2>

            <p
                style="
                    font-size: 11px;
                    color: var(--muted);
                    margin: 0;
                "
            >
                مدیر کل · دسترسی کامل
            </p>

            <div style="margin-top: 16px">
                @if($admin->is_active)
                    <span class="status success">حساب فعال</span>
                @else
                    <span class="status danger">حساب غیرفعال</span>
                @endif
            </div>

            <div style="margin-top: 12px; font-size: 12px; color: var(--muted)">
                <span class="admin_display_email">{{ $admin->email }}</span>
            </div>

            @if($hasUsername)
                <div style="margin-top: 6px; font-size: 12px; color: var(--muted)">
                    نام کاربری:
                    <span class="admin_display_username">{{ $admin->username }}</span>
                </div>
            @endif

        </div>


        <div class="card security_information">

            <div class="section-title">
                <h2>اطلاعات امنیتی</h2>
            </div>

            <div class="activity">
                <i class="bullet"></i>

                <div>
                    <b>آخرین ورود موفق</b>
                    <small>اطلاعات آخرین ورود در دسترس نیست</small>
                </div>
            </div>

            <div class="activity">
                <i class="bullet"></i>

                <div>
                    <b>آخرین به‌روزرسانی حساب</b>

                    <small class="admin_updated_at">
                        {{ $admin->updated_at?->format('Y/m/d H:i') ?? 'ثبت نشده است' }}
                    </small>
                </div>
            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('admin/assets/js/profile.js') }}?v={{ filemtime(public_path('admin/assets/js/profile.js')) }}"></script>
@endpush
