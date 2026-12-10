<?php

namespace App\Http\Controllers\Specialist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function step1(): View
    {
        $user = auth()->user();

        $profile = $user->specialistProfile;

        return view('specialist.step1', compact('user', 'profile'));
    }

    public function saveStep1(Request $request): JsonResponse
    {
        $isContinue = $request->input('_intent') === 'continue';

        $rules = [
            'province_id' => [
                $isContinue ? 'required' : 'nullable',
                'integer',
                'exists:provinces,id',
            ],

            'city_id' => [
                $isContinue ? 'required' : 'nullable',
                'integer',
                Rule::exists('cities', 'id')->where(function ($query) use ($request) {
                    $query->where('province_id', $request->input('province_id'));
                }),
            ],

            'organization' => [
                'nullable',
                'string',
                'max:150',
            ],

            'job_title' => [
                $isContinue ? 'required' : 'nullable',
                'string',
                'min:2',
                'max:120',
            ],

            'employment_status' => [
                $isContinue ? 'required' : 'nullable',
                'string',
                Rule::in([
                    'EMPLOYED',
                    'INDEPENDENT_CONSULTANT',
                    'FACULTY_MEMBER',
                    'RESEARCHER',
                    'STUDENT',
                    'RETIRED',
                    'SEEKING_COLLABORATION',
                    'OTHER',
                ]),
            ],
        ];

        $validated = $request->validate($rules);

        $user = auth()->user();

        $user->specialistProfile()->updateOrCreate(
            [],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'اطلاعات با موفقیت ذخیره شد.',
        ]);
    }

    public function step2(): View
    {
        $user = auth()->user();

        $profile = $user->specialistProfile;

        return view('specialist.step2', compact('user', 'profile'));
    }

    public function saveStep2(Request $request): JsonResponse
    {
        $user = auth()->user();

        $profile = $user->specialistProfile;

        $isContinue = $request->input('_intent') === 'continue';

        $rules = [
            'degree' => [
                $isContinue ? 'required' : 'nullable',
                'string',
                Rule::in([
                    'DIPLOMA',
                    'ASSOCIATE',
                    'BACHELOR',
                    'MASTER',
                    'PHD',
                    'PROFESSIONAL_DOCTORATE',
                    'POSTDOC',
                    'OTHER',
                ]),
            ],

            'field_of_study' => [
                $isContinue ? 'required' : 'nullable',
                'string',
                'min:2',
                'max:150',
            ],

            'university' => [
                'nullable',
                'string',
                'max:150',
            ],

            'main_specialty' => [
                $isContinue ? 'required' : 'nullable',
                'string',
                Rule::in([
                    'MECHANICAL',
                    'ELECTRICAL_ELECTRONICS',
                    'COMPUTER_SOFTWARE',
                    'AI_DATA_SCIENCE',
                    'MATERIALS_METALLURGY',
                    'CHEMICAL_PROCESS',
                    'BIOTECHNOLOGY',
                    'MEDICAL_EQUIPMENT',
                    'ENERGY_ENVIRONMENT',
                    'ROBOTICS_CONTROL',
                    'AGRI_FOOD',
                    'TECH_MANAGEMENT',
                    'INDUSTRIAL_DESIGN',
                    'OTHER',
                ]),
            ],

            'industry_experience' => [
                $isContinue ? 'required' : 'nullable',
                'array',
                'min:1',
                'max:8',
            ],

            'industry_experience.*' => [
                'string',
                Rule::in([
                    'OIL_GAS_PETROCHEMICAL',
                    'ENERGY',
                    'WATER_ENVIRONMENT',
                    'MINING',
                    'METALS_STEEL',
                    'AUTOMOTIVE',
                    'MACHINERY',
                    'FOOD_AGRICULTURE',
                    'PHARMA_MEDICAL',
                    'CONSTRUCTION_MATERIALS',
                    'ICT',
                    'TRANSPORTATION',
                    'TEXTILE',
                    'OTHER',
                ]),
            ],

            'work_experiences' => [
                'nullable',
                'array',
            ],

            'work_experiences.*.title' => [
                'nullable',
                'string',
                'max:50',
            ],

            'work_experiences.*.duration' => [
                'nullable',
                'string',
                'max:50',
            ],

            'work_experiences.*.organization' => [
                'nullable',
                'string',
                'max:150',
            ],

            'skills_summary' => [
                $isContinue ? 'required' : 'nullable',
                'string',
                'max:800',
                ...($isContinue ? ['min:30'] : []),
            ],

            'cv_file_id' => [
                $isContinue && !$profile?->cv_file_id
                    ? 'required'
                    : 'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:10240',
            ],
        ];

        $validated = $request->validate($rules);

        $data = $validated;

        unset(
            $data['work_experiences'],
            $data['cv_file_id']
        );

        if (array_key_exists('work_experiences', $validated)) {
            $workExperiences = collect($validated['work_experiences'] ?? [])
                ->filter(function ($experience) {
                    return collect($experience)
                        ->contains(fn ($value) => filled($value));
                })
                ->values()
                ->all();

            $data['work_experience'] = $workExperiences;
        }

        $newCvPath = null;

        if ($request->hasFile('cv_file_id')) {
            $newCvPath = $request->file('cv_file_id')
                ->store('specialist/cvs', 'public');

            if (!$newCvPath) {
                throw new \RuntimeException('آپلود فایل رزومه انجام نشد.');
            }

            $data['cv_file_id'] = $newCvPath;
        }

        try {
            $savedProfile = $user->specialistProfile()->updateOrCreate(
                [],
                $data
            );
        } catch (\Throwable $exception) {
            if ($newCvPath) {
                Storage::disk('public')->delete($newCvPath);
            }

            throw $exception;
        }

        if (
            $newCvPath &&
            $profile?->cv_file_id &&
            $profile->cv_file_id !== $newCvPath
        ) {
            Storage::disk('public')->delete($profile->cv_file_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'اطلاعات مرحله دوم با موفقیت ذخیره شد.',
        ]);
    }

    public function step3(): View
    {
        $user = auth()->user();

        $profile = $user->specialistProfile;

        return view('specialist.step3', compact('user', 'profile'));
    }


    public function saveStep3(Request $request): JsonResponse
    {
        $user = auth()->user();

        $isSubmit = $request->input('_intent') === 'submit';

        $services = [
            'CONSULTING',
            'R_AND_D',
            'DESIGN_ENGINEERING',
            'PROTOTYPING',
            'TEST_EVALUATION',
            'PRODUCTION_OPTIMIZATION',
            'STANDARDIZATION',
            'COMMERCIALIZATION',
            'TECH_TRANSFER',
            'TRAINING_MENTORING',
            'OTHER',
        ];

        $rules = [
            'collaboration_services_present' => [
                'sometimes',
                'accepted',
            ],

            'collaboration_services' => [
                $isSubmit ? 'required' : 'nullable',
                'array',
                'min:1',
                'max:8',
            ],

            'collaboration_services.*' => [
                'string',
                Rule::in($services),
            ],

            'work_modes' => [
                $isSubmit ? 'required' : 'nullable',
                'string',
                Rule::in([
                    'ONSITE',
                    'ONLINE',
                    'HYBRID',
                ]),
            ],

            'availability' => [
                $isSubmit ? 'required' : 'nullable',
                'string',
                Rule::in([
                    'IMMEDIATE',
                    'WITHIN_ONE_MONTH',
                    'ONE_TO_THREE_MONTHS',
                    'NOT_AVAILABLE',
                ]),
            ],

            'weekly_hours' => [
                'nullable',
                'string',
                Rule::in([
                    'LESS_THAN_5',
                    '5_TO_10',
                    '10_TO_20',
                    'MORE_THAN_20',
                    'NEGOTIABLE',
                ]),
            ],

            'additional_info' => [
                'nullable',
                'string',
                'max:500',
            ],

            'profile_consent' => [
                $isSubmit ? 'required' : 'nullable',
                Rule::in(
                    $isSubmit
                        ? ['true']
                        : ['true', 'false']
                ),
            ],
        ];

        $validated = $request->validate($rules);

        unset($validated['collaboration_services_present']);

        if ($request->boolean('collaboration_services_present')) {
            $validated['collaboration_services'] =
                $validated['collaboration_services'] ?? [];
        }

        if (array_key_exists('profile_consent', $validated)) {
            $validated['profile_consent'] =
                $validated['profile_consent'] === 'true';
        }

        $validated['is_completed'] = $isSubmit;

        $user->specialistProfile()->updateOrCreate(
            [],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => $isSubmit
                ? 'پروفایل شما با موفقیت ثبت شد.'
                : 'پیش‌نویس مرحله سوم با موفقیت ذخیره شد.',
        ]);
    }

}
