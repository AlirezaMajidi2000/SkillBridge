<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\InterviewRequest;
use App\Models\User;
use App\Services\SpecialistMatchingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InterviewRequestController extends Controller
{
    public function store(
        Request $request,
        SpecialistMatchingService $matchingService
    ): JsonResponse {
        $companyUser = $request->user();

        // بررسی تکمیل پروفایل شرکت
        $company = $companyUser->companyProfile;

        if (!$company || !$company->is_completed || $company->no_current_need) {
            return response()->json([
                'success' => false,
                'message' => 'پروفایل شرکت تکمیل نشده یا نیاز فعالی ثبت نشده است.',
            ], 422);
        }

        // اعتبارسنجی اطلاعات ارسالی
        $validated = $request->validate([
            'specialist_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'scheduled_at' => [
                'required',
                'date_format:Y-m-d H:i:s',
                'after:now',
            ],
            'company_message' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        // دریافت متخصص انتخاب‌شده
        $specialist = User::with('specialistProfile')
            ->find($validated['specialist_id']);

        if (!$specialist || !$specialist->hasRole('Specialist')) {
            return response()->json([
                'success' => false,
                'message' => 'متخصص انتخاب‌شده معتبر نیست.',
            ], 422);
        }

        // اطمینان از اینکه متخصص در پیشنهادهای همین شرکت قرار دارد
        $suggestedSpecialists = $matchingService->matchForCompany($company);

        $isSuggested = $suggestedSpecialists->contains(
            fn ($item) => $item->id == $specialist->id
        );

        if (!$isSuggested) {
            return response()->json([
                'success' => false,
                'message' => 'این متخصص در فهرست متخصصان پیشنهادی شرکت شما قرار ندارد.',
            ], 422);
        }

        // ثبت درخواست مصاحبه
        $interviewRequest = InterviewRequest::create([
            'company_user_id' => $companyUser->id,
            'specialist_user_id' => $specialist->id,
            'scheduled_at' => $validated['scheduled_at'],
            'company_message' => $validated['company_message'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'درخواست مصاحبه با موفقیت ثبت شد.',
            'interview_request' => [
                'id' => $interviewRequest->id,
                'specialist_id' => $specialist->id,
                'scheduled_at' => $interviewRequest->scheduled_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }
}
