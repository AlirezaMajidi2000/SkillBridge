<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function step1()
    {
        $profile = auth()->user()->companyProfile;

        return view('company.step1', compact('profile'));
    }

    public function saveStep1(Request $request)
    {
        $intent = $request->input('_intent', 'continue');

        if (!in_array($intent, ['draft', 'continue'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'درخواست نامعتبر است.',
            ], 422);
        }

        $isDraft = $intent === 'draft';

        $this->normalizeInputs($request);

        $provinceId = $request->input('province_id');

        $rules = [
            'company_name' => [$isDraft ? 'nullable' : 'required', 'string', 'min:2', 'max:150'],
            'national_id' => [$isDraft ? 'nullable' : 'required', 'string', 'size:11'],
            'registration_number' => ['nullable', 'string', 'max:30'],
            'establishment_year' => [$isDraft ? 'nullable' : 'required', 'integer', 'between:1300,1405'],
            'province_id' => [$isDraft ? 'nullable' : 'required', 'integer', 'exists:provinces,id'],
            'city_id' => [
                $isDraft ? 'nullable' : 'required',
                'integer',
                Rule::exists('cities', 'id')->where(function ($query) use ($provinceId) {
                    $query->where('province_id', $provinceId);
                }),
            ],
            'ceo_name' => [$isDraft ? 'nullable' : 'required', 'string', 'max:100'],
            'contact_mobile' => [$isDraft ? 'nullable' : 'required', 'string', 'max:15'],
            'company_email' => [$isDraft ? 'nullable' : 'required', 'email', 'max:254'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'innovation_status' => [
                $isDraft ? 'nullable' : 'required',
                Rule::in(['KNOWLEDGE_BASED', 'TECHNOLOGY', 'CREATIVE', 'NONE', 'OTHER']),
            ],
            'logo_file_id' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'innovation_proof' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];

        $validator = Validator::make($request->all(), $rules, [
            'required' => 'تکمیل این فیلد الزامی است.',
            'string' => 'مقدار واردشده معتبر نیست.',
            'min' => 'حداقل طول این فیلد :min کاراکتر است.',
            'max' => 'حداکثر مقدار مجاز این فیلد :max است.',
            'size' => 'شناسه ملی باید دقیقاً ۱۱ رقم باشد.',
            'integer' => 'مقدار واردشده باید عددی باشد.',
            'between' => 'سال تأسیس باید بین ۱۳۰۰ تا ۱۴۰۵ باشد.',
            'exists' => 'استان یا شهر انتخاب‌شده معتبر نیست.',
            'email' => 'فرمت ایمیل معتبر نیست.',
            'url' => 'آدرس وب‌سایت معتبر نیست.',
            'image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'mimes' => 'فرمت فایل انتخاب‌شده مجاز نیست.',
        ]);

        $validator->after(function ($validator) use ($request, $isDraft) {
            $nationalId = $request->input('national_id');

            if ($nationalId && !$this->isValidNationalId($nationalId)) {
                $validator->errors()->add('national_id', 'شناسه ملی واردشده معتبر نیست.');
            }

            $mobile = $request->input('contact_mobile');

            if ($mobile && !preg_match('/^09\d{9}$/', $mobile)) {
                $validator->errors()->add('contact_mobile', 'شماره همراه باید معتبر و ۱۱ رقمی باشد.');
            }

            $status = $request->input('innovation_status');

            if (
                !$isDraft &&
                $status &&
                $status !== 'NONE' &&
                !$request->hasFile('innovation_proof') &&
                !auth()->user()->companyProfile?->innovation_proof
            ) {
                $validator->errors()->add('innovation_proof', 'بارگذاری مدرک تأییدیه الزامی است.');
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $profile = auth()->user()->companyProfile;

        $data = [
            'company_name' => $validated['company_name'] ?? null,
            'national_id' => $validated['national_id'] ?? null,
            'registration_number' => $validated['registration_number'] ?? null,
            'establishment_year' => $validated['establishment_year'] ?? null,
            'province_id' => $validated['province_id'] ?? null,
            'city_id' => $validated['city_id'] ?? null,
            'ceo_name' => $validated['ceo_name'] ?? null,
            'contact_mobile' => $validated['contact_mobile'] ?? null,
            'company_email' => $validated['company_email'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'innovation_status' => $validated['innovation_status'] ?? null,
        ];

        $newFiles = [];
        $oldFiles = [];

        try {
            if ($request->hasFile('logo_file_id')) {
                $newFiles['logo_file_id'] = $request->file('logo_file_id')
                    ->store('company/logos', 'public');

                if ($profile?->logo_file_id) {
                    $oldFiles[] = $profile->logo_file_id;
                }
            }

            if ($request->hasFile('innovation_proof')) {
                $newFiles['innovation_proof'] = $request->file('innovation_proof')
                    ->store('company/innovation-proofs', 'public');

                if ($profile?->innovation_proof) {
                    $oldFiles[] = $profile->innovation_proof;
                }
            }

            $data = array_merge($data, $newFiles);

            auth()->user()->companyProfile()->updateOrCreate([], $data);

            foreach ($oldFiles as $oldFile) {
                Storage::disk('public')->delete($oldFile);
            }
        } catch (\Throwable $exception) {
            foreach ($newFiles as $newFile) {
                Storage::disk('public')->delete($newFile);
            }

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => $isDraft
                ? 'پیش‌نویس اطلاعات شرکت با موفقیت ذخیره شد.'
                : 'اطلاعات پایه شرکت با موفقیت ذخیره شد.',
            'redirect' => $isDraft ? null : route('company.profile.step2'),
        ]);
    }

    public function step2()
    {
        $profile = auth()->user()->companyProfile;

        return view('company.step2', compact('profile'));
    }

    public function saveStep2(Request $request)
    {
        $intent = $request->input('_intent', 'continue');

        if (!in_array($intent, ['draft', 'continue'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'درخواست نامعتبر است.',
            ], 422);
        }

        $isDraft = $intent === 'draft';

        $domains = [
            'AI_ML',
            'SOFTWARE_IT',
            'IOT_SMART_SYSTEMS',
            'ELECTRONICS_HARDWARE',
            'ROBOTICS_AUTOMATION',
            'ADVANCED_MATERIALS_NANO',
            'BIOTECH_MEDICAL',
            'ENERGY_ENVIRONMENT',
            'CHEMICAL_PROCESS',
            'AGRI_FOOD',
            'ADVANCED_MANUFACTURING',
            'OTHER',
        ];

        $developmentStages = [
            'IDEA_RESEARCH',
            'LAB_SAMPLE',
            'PROTOTYPE',
            'READY_COMMERCIALIZATION',
            'COMMERCIAL_SALES',
        ];

        $rules = [
            'main_domain' => [
                $isDraft ? 'nullable' : 'required',
                'string',
                Rule::in($domains),
            ],
            'secondary_domains' => ['nullable', 'array', 'max:5'],
            'secondary_domains.*' => [
                'required',
                'string',
                'distinct',
                Rule::in($domains),
            ],
            'company_summary' => [
                $isDraft ? 'nullable' : 'required',
                'string',
                'min:50',
                'max:1000',
            ],
            'development_stage' => [
                $isDraft ? 'nullable' : 'required',
                'string',
                Rule::in($developmentStages),
            ],
            'offerings' => [
                $isDraft ? 'nullable' : 'required',
                'array',
                $isDraft ? 'max:10' : 'min:1',
                'max:10',
            ],
            'offerings.*.offering_name' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],
            'offerings.*.offering_type' => [
                'required',
                'string',
                Rule::in(['PRODUCT', 'SERVICE']),
            ],
            'offerings.*.offering_description' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];

        $validator = Validator::make($request->all(), $rules, [
            'required' => 'تکمیل این فیلد الزامی است.',
            'string' => 'مقدار واردشده معتبر نیست.',
            'min' => 'حداقل مقدار مجاز :min است.',
            'max' => 'حداکثر مقدار مجاز :max است.',
            'array' => 'ساختار اطلاعات ارسال‌شده معتبر نیست.',
            'distinct' => 'گزینه‌های تکراری مجاز نیستند.',
            'in' => 'گزینه انتخاب‌شده معتبر نیست.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $mainDomain = $request->input('main_domain');
            $secondaryDomains = $request->input('secondary_domains', []);

            if (
                $mainDomain &&
                is_array($secondaryDomains) &&
                in_array($mainDomain, $secondaryDomains, true)
            ) {
                $validator->errors()->add(
                    'secondary_domains',
                    'حوزه اصلی نباید در حوزه‌های فرعی تکرار شود.'
                );
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $data = [
            'main_domain' => $validated['main_domain'] ?? null,
            'secondary_domains' => $validated['secondary_domains'] ?? [],
            'company_summary' => $validated['company_summary'] ?? null,
            'development_stage' => $validated['development_stage'] ?? null,
            'offerings' => $validated['offerings'] ?? [],
        ];

        auth()->user()->companyProfile()->updateOrCreate([], $data);

        return response()->json([
            'success' => true,
            'message' => $isDraft
                ? 'پیش‌نویس معرفی فناوری و محصولات با موفقیت ذخیره شد.'
                : 'اطلاعات فناوری و محصولات با موفقیت ذخیره شد.',
            'redirect' => null,
        ]);
    }

    public function step3()
    {
        $profile = auth()->user()->companyProfile;

        return view('company.step3', compact('profile'));
    }

    public function saveStep3(Request $request)
    {
        $intent = $request->input('_intent', 'continue');

        if (!in_array($intent, ['draft', 'continue'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'درخواست نامعتبر است.',
            ], 422);
        }

        $isDraft = $intent === 'draft';

        $rules = [
            'technical_team_size' => [
                $isDraft ? 'nullable' : 'required',
                'integer',
                'min:1',
                'max:100000',
            ],
            'key_capabilities' => [
                'nullable',
                'string',
                'max:700',
            ],
            'key_achievements' => [
                'nullable',
                'string',
                'max:700',
            ],
            'collaborations' => [
                'nullable',
                'string',
                'max:700',
            ],
            'certificate_files' => [
                'nullable',
                'array',
                'max:5',
            ],
            'certificate_files.*' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
            'certificate_meta' => [
                'nullable',
                'array',
                'max:5',
            ],
            'certificate_meta.*.title' => [
                'nullable',
                'string',
                'max:150',
            ],
            'certificate_meta.*.issuer' => [
                'nullable',
                'string',
                'max:150',
            ],
            'certificate_meta.*.expiry' => [
                'nullable',
                'string',
                'max:30',
            ],
        ];

        $validator = Validator::make($request->all(), $rules, [
            'required' => 'تکمیل این فیلد الزامی است.',
            'integer' => 'تعداد اعضای تیم باید عدد صحیح باشد.',
            'min' => 'تعداد اعضای تیم باید حداقل ۱ نفر باشد.',
            'max' => 'حداکثر مقدار مجاز رعایت نشده است.',
            'array' => 'ساختار اطلاعات ارسال‌شده معتبر نیست.',
            'file' => 'فایل انتخاب‌شده معتبر نیست.',
            'mimes' => 'فرمت گواهینامه باید PDF یا JPG یا PNG باشد.',
            'string' => 'مقدار واردشده معتبر نیست.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $files = $request->file('certificate_files', []);
            $metadata = $request->input('certificate_meta', []);

            if (!is_array($files)) {
                $validator->errors()->add(
                    'certificate_files',
                    'ساختار فایل‌های گواهینامه معتبر نیست.'
                );

                return;
            }

            if (!is_array($metadata)) {
                $validator->errors()->add(
                    'certificate_meta',
                    'اطلاعات گواهینامه‌ها معتبر نیست.'
                );

                return;
            }

            foreach ($files as $index => $file) {
                if (!$file) {
                    continue;
                }

                $title = $metadata[$index]['title'] ?? null;

                if (!$title) {
                    $validator->errors()->add(
                        "certificate_meta.$index.title",
                        'عنوان گواهینامه را وارد کنید.'
                    );
                }
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $profile = auth()->user()->companyProfile;

        $existingCertificates = $profile?->certificate_files ?? [];

        if (!is_array($existingCertificates)) {
            $existingCertificates = [];
        }

        $newFiles = [];
        $certificates = $existingCertificates;

        try {
            $uploadedFiles = $request->file('certificate_files', []);
            $metadata = $request->input('certificate_meta', []);

            foreach ($uploadedFiles as $index => $file) {
                if (!$file) {
                    continue;
                }

                $path = $file->store('company/certificates', 'public');

                if (!$path) {
                    throw new \RuntimeException('ذخیره فایل گواهینامه انجام نشد.');
                }

                $newFiles[] = $path;

                $certificates[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'title' => $metadata[$index]['title'] ?? null,
                    'issuer' => $metadata[$index]['issuer'] ?? null,
                    'expiry' => $metadata[$index]['expiry'] ?? null,
                ];
            }

            $data = [
                'technical_team_size' => $validated['technical_team_size'] ?? null,
                'key_capabilities' => $validated['key_capabilities'] ?? null,
                'key_achievements' => $validated['key_achievements'] ?? null,
                'collaborations' => $validated['collaborations'] ?? null,
                'certificate_files' => $certificates,
            ];

            auth()->user()->companyProfile()->updateOrCreate([], $data);
        } catch (\Throwable $exception) {
            foreach ($newFiles as $newFile) {
                Storage::disk('public')->delete($newFile);
            }

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => $isDraft
                ? 'پیش‌نویس توانمندی‌ها و سوابق با موفقیت ذخیره شد.'
                : 'اطلاعات توانمندی‌ها و سوابق با موفقیت ذخیره شد.',
            'redirect' => null,
        ]);
    }

    private function normalizeInputs(Request $request): void
    {
        $fields = [
            'national_id',
            'establishment_year',
            'contact_mobile',
            'province_id',
            'city_id',
        ];

        foreach ($fields as $field) {
            $value = $request->input($field);

            if (is_string($value)) {
                $value = strtr($value, [
                    '۰' => '0',
                    '۱' => '1',
                    '۲' => '2',
                    '۳' => '3',
                    '۴' => '4',
                    '۵' => '5',
                    '۶' => '6',
                    '۷' => '7',
                    '۸' => '8',
                    '۹' => '9',
                    '٠' => '0',
                    '١' => '1',
                    '٢' => '2',
                    '٣' => '3',
                    '٤' => '4',
                    '٥' => '5',
                    '٦' => '6',
                    '٧' => '7',
                    '٨' => '8',
                    '٩' => '9',
                ]);

                $request->merge([$field => $value]);
            }
        }

        $mobile = $request->input('contact_mobile');

        if (is_string($mobile)) {
            $mobile = preg_replace('/[\s-]+/', '', $mobile);

            if (str_starts_with($mobile, '+98')) {
                $mobile = '0' . substr($mobile, 3);
            } elseif (str_starts_with($mobile, '98')) {
                $mobile = '0' . substr($mobile, 2);
            }

            $request->merge(['contact_mobile' => $mobile]);
        }
    }

    private function isValidNationalId(string $code): bool
    {
        if (!preg_match('/^\d{11}$/', $code)) {
            return false;
        }

        if (preg_match('/^(\d)\1{10}$/', $code)) {
            return false;
        }

        $check = (int) $code[10];
        $sum = 0;

        for ($i = 0; $i < 10; $i++) {
            $sum += (int) $code[$i] * (11 - $i);
        }

        $remainder = $sum % 11;

        $expected = $remainder < 2
            ? $remainder
            : 11 - $remainder;

        return $check === $expected;
    }

    public function step4()
    {
        $profile = auth()->user()->companyProfile;

        return view('company.step4', compact('profile'));
    }


    public function saveStep4(Request $request)
    {
        $intent = $request->input('_intent', 'continue');

        if (!in_array($intent, ['draft', 'continue'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'درخواست نامعتبر است.',
            ], 422);
        }

        $isDraft = $intent === 'draft';

        $needOptions = array_map('strval', range(0, 13));

        $rules = [
            'no_current_need' => [
                $isDraft ? 'nullable' : 'required',
                Rule::in(['true', 'false', '1', '0']),
            ],

            'specialist_needs' => [
                'nullable',
                'array',
                'max:8',
            ],

            'specialist_needs.*' => [
                'required',
                'string',
                'distinct',
                Rule::in($needOptions),
            ],

            'need_description' => [
                'nullable',
                'string',
                'max:800',
            ],

            'brochure_file_id' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:15360',
            ],

            'image_file_ids' => [
                'nullable',
                'array',
                'max:5',
            ],

            'image_file_ids.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'profile_consent' => [
                $isDraft ? 'nullable' : 'required',
                Rule::in(['true', 'false', '1', '0']),
            ],
        ];

        $validator = Validator::make($request->all(), $rules, [
            'required' => 'تکمیل این فیلد الزامی است.',
            'array' => 'ساختار اطلاعات ارسال‌شده معتبر نیست.',
            'max' => 'حداکثر مقدار مجاز رعایت نشده است.',
            'mimes' => 'فرمت فایل انتخاب‌شده مجاز نیست.',
            'image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'in' => 'گزینه انتخاب‌شده معتبر نیست.',
            'distinct' => 'گزینه تکراری مجاز نیست.',
        ]);

        $profile = auth()->user()->companyProfile;

        $validator->after(function ($validator) use ($request, $isDraft, $profile) {
            $noNeed = $request->input('no_current_need');

            if (!$isDraft && $noNeed === 'false') {
                $needs = $request->input('specialist_needs', []);
                $description = trim((string) $request->input('need_description'));

                if (!is_array($needs) || count($needs) < 1) {
                    $validator->errors()->add(
                        'specialist_needs',
                        'در صورت داشتن نیاز، حداقل یک زمینه تخصصی انتخاب کنید.'
                    );
                }

                if (mb_strlen($description) < 30) {
                    $validator->errors()->add(
                        'need_description',
                        'شرح نیاز باید حداقل ۳۰ نویسه باشد.'
                    );
                }
            }

            $existingImages = $profile?->image_file_ids ?? [];

            if (!is_array($existingImages)) {
                $existingImages = [];
            }

            $newImages = $request->file('image_file_ids', []);

            if (!is_array($newImages)) {
                $newImages = [];
            }

            if (count($existingImages) + count($newImages) > 5) {
                $validator->errors()->add(
                    'image_file_ids',
                    'در مجموع حداکثر ۵ تصویر می‌توانید ثبت کنید.'
                );
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $existingImages = $profile?->image_file_ids ?? [];

        if (!is_array($existingImages)) {
            $existingImages = [];
        }

        $newFiles = [];
        $oldFiles = [];
        $images = $existingImages;

        try {
            $brochurePath = $profile?->brochure_file_id;

            if ($request->hasFile('brochure_file_id')) {
                $newBrochure = $request->file('brochure_file_id')
                    ->store('company/brochures', 'public');

                if (!$newBrochure) {
                    throw new \RuntimeException('ذخیره بروشور انجام نشد.');
                }

                $newFiles[] = $newBrochure;

                if ($brochurePath) {
                    $oldFiles[] = $brochurePath;
                }

                $brochurePath = $newBrochure;
            }

            foreach ($request->file('image_file_ids', []) as $file) {
                if (!$file) {
                    continue;
                }

                $path = $file->store('company/images', 'public');

                if (!$path) {
                    throw new \RuntimeException('ذخیره تصویر انجام نشد.');
                }

                $newFiles[] = $path;
                $images[] = $path;
            }

            $noNeed = $validated['no_current_need'] ?? null;

            $data = [
                'no_current_need' => $noNeed === null
                    ? $profile?->no_current_need
                    : in_array($noNeed, ['true', '1'], true),

                'specialist_needs' => $noNeed === 'true'
                    ? []
                    : ($validated['specialist_needs'] ?? $profile?->specialist_needs ?? []),

                'need_description' => $noNeed === 'true'
                    ? null
                    : ($validated['need_description'] ?? $profile?->need_description),

                'brochure_file_id' => $brochurePath,

                'image_file_ids' => $images,

                'profile_consent' => isset($validated['profile_consent'])
                    ? in_array($validated['profile_consent'], ['true', '1'], true)
                    : $profile?->profile_consent,

                'is_completed' => !$isDraft,
            ];

            if ($isDraft && $profile) {
                foreach (['need_description'] as $key) {
                    if (
                        !array_key_exists($key, $validated) &&
                        $data[$key] === null &&
                        $noNeed !== 'true'
                    ) {
                        $data[$key] = $profile->{$key};
                    }
                }
            }

            auth()->user()->companyProfile()->updateOrCreate([], $data);

            foreach ($oldFiles as $oldFile) {
                Storage::disk('public')->delete($oldFile);
            }

        } catch (\Throwable $exception) {
            foreach ($newFiles as $newFile) {
                Storage::disk('public')->delete($newFile);
            }

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => $isDraft
                ? 'پیش‌نویس نیازها و فرصت‌های همکاری با موفقیت ذخیره شد.'
                : 'اطلاعات نهایی شرکت با موفقیت ثبت شد.',
            'redirect' => null,
        ]);
    }

}
