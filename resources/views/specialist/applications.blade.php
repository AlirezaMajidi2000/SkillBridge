
@extends('layouts.admin')

@section('title', 'درخواست‌های همکاری | پنل متخصص آژمان')

@section('content')

    @php
        $requests = $requests ?? collect();

        $statusLabels = [
            'PENDING' => 'در انتظار بررسی',
            'ACCEPTED' => 'پذیرفته‌شده',
            'REJECTED' => 'ردشده',
            'CANCELLED' => 'لغوشده',
        ];

        $statusClasses = [
            'PENDING' => 'status-warning',
            'ACCEPTED' => 'status-success',
            'REJECTED' => 'status-danger',
            'CANCELLED' => 'status-danger',
        ];
    @endphp

    <div class="crumb">
        آژمان / پنل متخصص / درخواست‌های همکاری
    </div>

    <div class="page-head">
        <div>
            <h1>درخواست‌های همکاری</h1>
            <p>
                درخواست‌های همکاری و مصاحبه‌ای که شرکت‌ها برای شما ارسال کرده‌اند،
                در این بخش نمایش داده می‌شوند.
            </p>
        </div>
    </div>

    <div class="card">

        <div class="datatable-controls">

            <input
                type="search"
                class="datatable-search"
                placeholder="جست‌وجوی نام شرکت..."
                autocomplete="off"
            >

            <select class="datatable-limit">
                <option value="5">۵ ردیف</option>
                <option value="10">۱۰ ردیف</option>
                <option value="25">۲۵ ردیف</option>
                <option value="50">۵۰ ردیف</option>
            </select>

        </div>

        <div class="table-wrap">

            <table class="applications-table">

                <thead>
                <tr>
                    <th>ردیف</th>
                    <th data-sort="company">شرکت</th>
                    <th data-sort="date">تاریخ ارسال</th>
                    <th data-sort="status">وضعیت</th>
                    <th>عملیات</th>
                </tr>
                </thead>

                <tbody>
                @forelse($requests as $request)

                    @php
                        $status = data_get($request, 'status', 'PENDING');

                        $companyName = data_get(
                            $request,
                            'company_name',
                            'نامشخص'
                        );

                        $createdAt = data_get($request, 'created_at');
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $companyName }}
                        </td>

                        <td>
                            @if($createdAt)
                                {{ \Illuminate\Support\Carbon::parse($createdAt)->format('Y/m/d') }}
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            <span class="status-badge {{ $statusClasses[$status] ?? 'status-warning' }}">
                                {{ $statusLabels[$status] ?? 'نامشخص' }}
                            </span>
                        </td>

                        <td>
                            <span class="text-muted">—</span>
                        </td>
                    </tr>

                @empty

                    <tr class="empty-row">
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-light fa-inbox"></i>

                                <h3>درخواستی دریافت نکرده‌اید</h3>

                                <p>
                                    در حال حاضر هیچ درخواست همکاری یا مصاحبه‌ای
                                    از طرف شرکت‌ها برای شما ثبت نشده است.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse
                </tbody>

            </table>

        </div>

        <div class="datatable-footer">

        <span class="datatable-info">
            تعداد درخواست‌ها: {{ $requests->count() }}
        </span>

            <div class="datatable-pagination"></div>

        </div>

    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/assets/css/modals.css') }}">

    <style>
        .empty-state {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-state > i {
            display: block;
            font-size: 38px;
            color: #9ca3af;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #777;
            font-size: 13px;
            line-height: 2;
            max-width: 450px;
            margin: 0 auto;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .status-warning {
            background: #fff4db;
            color: #946200;
        }

        .status-success {
            background: #e5f7ed;
            color: #16834a;
        }

        .status-danger {
            background: #fdeaea;
            color: #c0392b;
        }

        .text-muted {
            color: #999;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('admin/assets/js/applications-specialist.js') }}"></script>
@endpush
