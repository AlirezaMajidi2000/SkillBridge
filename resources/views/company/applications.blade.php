
@extends('layouts.admin')

@section('title', 'مدیریت درخواست‌ها | پنل مدیریت آژمان')

@section('content')

    @php
        $specialistsForJs = $specialists->map(function ($specialist) {
            return [
                'id' => $specialist->id,

                'name' => trim(
                    ($specialist->first_name ?? '') . ' ' .
                    ($specialist->last_name ?? '')
                ),

                'specialty' => $specialist->specialistProfile?->main_specialty,

                'interviews' => $specialist->specialistInterviewRequests
                    ->map(function ($interview) {
                        return [
                            'scheduled_at' => $interview->scheduled_at?->format('Y-m-d H:i'),
                            'company_message' => $interview->company_message,
                        ];
                    })->values(),
            ];
        })->values();
    @endphp

    <div class="crumb">
        آژمان / پنل شرکت / مدیریت درخواست‌ها
    </div>

    <div class="page-head">
        <div>
            <h1>مدیریت درخواست‌ها</h1>
            <p>
                مشاهده متخصصان پیشنهادی و تعیین زمان مصاحبه با آن‌ها.
            </p>
        </div>

        <div class="head-actions">
            <a class="btn btn-primary" href="#">
                خروجی درخواست‌ها ＋
            </a>
        </div>
    </div>

    <div class="card">

        <div class="datatable-controls">
            <input
                type="search"
                class="datatable-search"
                placeholder="جست‌وجوی متخصصان..."
            >

            <select class="datatable-limit">
                <option value="5">۵ ردیف</option>
                <option value="10">۱۰ ردیف</option>
                <option value="25">۲۵ ردیف</option>
                <option value="50">۵۰ ردیف</option>
            </select>
        </div>

        <div class="table-wrap">
            <table
                class="applications-table"
                data-store-url="{{ route('company.interview-requests.store') }}"
            >
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th data-sort="name">نام متخصص</th>
                    <th data-sort="specialty">تخصص اصلی</th>
                    <th>عملیات</th>
                </tr>
                </thead>

                <tbody>
                {{-- ردیف‌ها توسط JavaScript ساخته می‌شوند --}}
                </tbody>
            </table>
        </div>

        <div class="datatable-footer">
            <span class="datatable-info"></span>
            <div class="datatable-pagination"></div>
        </div>

    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/assets/css/modals.css') }}">
@endpush

@push('scripts')
    <script>
        window.companySuggestedSpecialists = {{ Js::from($specialistsForJs) }};
    </script>

    <script src="{{ asset('admin/assets/js/applications.js') }}?v={{ filemtime(public_path('admin/assets/js/applications.js')) }}"></script>
@endpush
