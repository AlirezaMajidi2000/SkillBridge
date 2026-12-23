@extends('layouts.admin')

@section('title', 'درخواست‌های همکاری | پنل متخصص آژمان')

@section('content')

    @php
        $requests = $requests ?? collect();

        $toPersianDate = function ($date) {
            if (!$date) {
                return '—';
            }

            $timestamp = $date->timestamp;
            $gregorian = explode('/', date('Y/m/d', $timestamp));

            $gy = (int) $gregorian[0];
            $gm = (int) $gregorian[1];
            $gd = (int) $gregorian[2];

            $gDaysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
            $jDaysInMonth = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

            $gy -= 1600;
            $gm -= 1;
            $gd -= 1;

            $gDayNo = 365 * $gy
                + (int) (($gy + 3) / 4)
                - (int) (($gy + 99) / 100)
                + (int) (($gy + 399) / 400);

            for ($i = 0; $i < $gm; $i++) {
                $gDayNo += $gDaysInMonth[$i];
            }

            if (
                $gm > 1 &&
                (($gy + 1600) % 4 === 0 &&
                    (($gy + 1600) % 100 !== 0 ||
                        ($gy + 1600) % 400 === 0))
            ) {
                $gDayNo++;
            }

            $gDayNo += $gd;

            $jDayNo = $gDayNo - 79;
            $jNp = (int) ($jDayNo / 12053);
            $jDayNo %= 12053;

            $jy = 979 + 33 * $jNp + 4 * (int) ($jDayNo / 1461);
            $jDayNo %= 1461;

            if ($jDayNo >= 366) {
                $jy += (int) (($jDayNo - 1) / 365);
                $jDayNo = ($jDayNo - 1) % 365;
            }

            for ($i = 0; $i < 11 && $jDayNo >= $jDaysInMonth[$i]; $i++) {
                $jDayNo -= $jDaysInMonth[$i];
            }

            $jm = $i + 1;
            $jd = $jDayNo + 1;

            return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
        };

        $requestsForJs = $requests->map(function ($request) use ($toPersianDate) {
            $scheduledAt = $request->scheduled_at;

            return [
                'id' => $request->id,
                'company' => $request->company?->companyProfile?->company_name ?? 'نامشخص',
                'scheduled_at' => $scheduledAt?->format('Y-m-d H:i'),
                'date' => $toPersianDate($scheduledAt),
                'time' => $scheduledAt?->format('H:i') ?? '—',
                'company_message' => $request->company_message,
            ];
        })->values();
    @endphp

    <div class="crumb">
        آژمان / پنل متخصص / درخواست‌های همکاری
    </div>

    <div class="page-head">
        <div>
            <h1>درخواست‌های همکاری</h1>
            <p>
                درخواست‌های مصاحبه‌ای که شرکت‌ها برای شما ارسال کرده‌اند،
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
                    <th data-sort="date">تاریخ مصاحبه</th>
                    <th data-sort="time">ساعت مصاحبه</th>
                    <th>عملیات</th>
                </tr>
                </thead>

                <tbody>
                @forelse($requests as $request)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $request->company?->companyProfile?->company_name ?? 'نامشخص' }}
                        </td>

                        <td>
                            {{ $toPersianDate($request->scheduled_at) }}
                        </td>

                        <td>
                            {{ $request->scheduled_at->format('H:i') }}
                        </td>

                        <td>
                            <div class="actions">
                                <button
                                    type="button"
                                    class="action"
                                    data-action="interview"
                                    data-id="{{ $request->id }}"
                                    title="مشاهده اطلاعات مصاحبه"
                                    aria-label="مشاهده اطلاعات مصاحبه"
                                >
                                    <i class="fa-light fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                @empty

                    <tr class="empty-row">
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-light fa-inbox"></i>

                                <h3>درخواستی دریافت نکرده‌اید</h3>

                                <p>
                                    در حال حاضر هیچ درخواست مصاحبه‌ای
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
    </style>
@endpush

@push('scripts')
    <script>
        window.specialistInterviewRequests = {{ Js::from($requestsForJs) }};
    </script>

    <script src="{{ asset('assets/js/applications-specialist.js') }}"></script>
@endpush
