<?php

namespace App\Services;

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Support\Collection;

class SpecialistMatchingService
{
    /**
     * نگاشت حوزه فعالیت شرکت به تخصص‌های اصلی متخصص
     */
    private const SPECIALTY_MAP = [
        'AI_ML' => ['AI_DATA_SCIENCE'],

        'SOFTWARE_IT' => ['COMPUTER_SOFTWARE'],

        'IOT_SMART_SYSTEMS' => [
            'ELECTRICAL_ELECTRONICS',
            'COMPUTER_SOFTWARE',
            'ROBOTICS_CONTROL',
        ],

        'ELECTRONICS_HARDWARE' => [
            'ELECTRICAL_ELECTRONICS',
        ],

        'ROBOTICS_AUTOMATION' => [
            'ROBOTICS_CONTROL',
            'MECHANICAL',
            'ELECTRICAL_ELECTRONICS',
        ],

        'ADVANCED_MATERIALS_NANO' => [
            'MATERIALS_METALLURGY',
            'CHEMICAL_PROCESS',
        ],

        'BIOTECH_MEDICAL' => [
            'BIOTECHNOLOGY',
            'MEDICAL_EQUIPMENT',
        ],

        'ENERGY_ENVIRONMENT' => [
            'ENERGY_ENVIRONMENT',
            'CHEMICAL_PROCESS',
        ],

        'CHEMICAL_PROCESS' => [
            'CHEMICAL_PROCESS',
        ],

        'AGRI_FOOD' => [
            'AGRI_FOOD',
            'BIOTECHNOLOGY',
        ],

        'ADVANCED_MANUFACTURING' => [
            'MECHANICAL',
            'MATERIALS_METALLURGY',
            'INDUSTRIAL_DESIGN',
        ],
    ];

    /**
     * نگاشت حوزه فعالیت شرکت به صنایع مرتبط
     */
    private const INDUSTRY_MAP = [
        'AI_ML' => ['ICT'],

        'SOFTWARE_IT' => ['ICT'],

        'IOT_SMART_SYSTEMS' => [
            'ICT',
            'ENERGY',
            'MACHINERY',
        ],

        'ELECTRONICS_HARDWARE' => [
            'ICT',
            'MACHINERY',
        ],

        'ROBOTICS_AUTOMATION' => [
            'MACHINERY',
            'AUTOMOTIVE',
            'METALS_STEEL',
        ],

        'ADVANCED_MATERIALS_NANO' => [
            'MINING',
            'METALS_STEEL',
            'CONSTRUCTION_MATERIALS',
        ],

        'BIOTECH_MEDICAL' => [
            'PHARMA_MEDICAL',
            'FOOD_AGRICULTURE',
        ],

        'ENERGY_ENVIRONMENT' => [
            'ENERGY',
            'OIL_GAS_PETROCHEMICAL',
            'WATER_ENVIRONMENT',
        ],

        'CHEMICAL_PROCESS' => [
            'OIL_GAS_PETROCHEMICAL',
            'PHARMA_MEDICAL',
            'WATER_ENVIRONMENT',
        ],

        'AGRI_FOOD' => [
            'FOOD_AGRICULTURE',
        ],

        'ADVANCED_MANUFACTURING' => [
            'MACHINERY',
            'METALS_STEEL',
            'AUTOMOTIVE',
        ],
    ];

    /**
     * نگاشت نیازهای شرکت به خدمات متخصص
     *
     * کلیدها همان مقادیر ثابت فرم شرکت هستند.
     * نیازهای فاقد نگاشت نیز در محاسبه لحاظ می‌شوند،
     * اما فعلاً تطبیق صفر خواهند داشت.
     */
    private const SERVICE_MAP = [
        '0' => ['R_AND_D'],

        '1' => ['DESIGN_ENGINEERING'],

        '2' => [
            'TECH_TRANSFER',
            'R_AND_D',
        ],

        '3' => ['PROTOTYPING'],

        '4' => ['TEST_EVALUATION'],

        '5' => ['STANDARDIZATION'],

        '6' => ['PRODUCTION_OPTIMIZATION'],

        '7' => ['COMMERCIALIZATION'],

        '12' => [
            'R_AND_D',
            'CONSULTING',
        ],

        '13' => ['OTHER'],
    ];

    /**
     * کلمات مرتبط با حوزه‌های فعالیت شرکت
     * برای بررسی سوابق کاری متخصص
     */
    private const DOMAIN_KEYWORDS = [
        'AI_ML' => [
            'هوش مصنوعی',
            'یادگیری ماشین',
            'علم داده',
            'داده',
            'الگوریتم',
            'machine learning',
            'data science',
        ],

        'SOFTWARE_IT' => [
            'نرم افزار',
            'برنامه نویسی',
            'توسعه نرم افزار',
            'فرانت',
            'بک اند',
            'وب',
            'اپلیکیشن',
            'software',
            'programming',
            'frontend',
            'backend',
        ],

        'IOT_SMART_SYSTEMS' => [
            'اینترنت اشیا',
            'سامانه هوشمند',
            'سیستم هوشمند',
            'سنسور',
            'iot',
            'smart systems',
        ],

        'ELECTRONICS_HARDWARE' => [
            'الکترونیک',
            'سخت افزار',
            'مدار',
            'تجهیزات الکترونیکی',
            'electronics',
            'hardware',
        ],

        'ROBOTICS_AUTOMATION' => [
            'رباتیک',
            'اتوماسیون',
            'کنترل',
            'ربات',
            'robotics',
            'automation',
        ],

        'ADVANCED_MATERIALS_NANO' => [
            'مواد پیشرفته',
            'نانوفناوری',
            'متالورژی',
            'مواد',
            'نانو',
            'metallurgy',
            'nanotechnology',
        ],

        'BIOTECH_MEDICAL' => [
            'زیست فناوری',
            'بیوتکنولوژی',
            'پزشکی',
            'تجهیزات پزشکی',
            'دارو',
            'biotechnology',
            'medical',
        ],

        'ENERGY_ENVIRONMENT' => [
            'انرژی',
            'محیط زیست',
            'آب',
            'پسماند',
            'تجدیدپذیر',
            'energy',
            'environment',
        ],

        'CHEMICAL_PROCESS' => [
            'شیمی',
            'فرایند',
            'فرآیند',
            'پتروشیمی',
            'مواد شیمیایی',
            'chemical',
            'process',
        ],

        'AGRI_FOOD' => [
            'کشاورزی',
            'صنایع غذایی',
            'غذا',
            'زراعت',
            'agriculture',
            'food',
        ],

        'ADVANCED_MANUFACTURING' => [
            'ساخت و تولید',
            'تولید صنعتی',
            'ماشین سازی',
            'طراحی صنعتی',
            'manufacturing',
            'industrial design',
        ],
    ];

    /**
     * وزن معیارهای تطبیق
     */
    private const WEIGHTS = [
        'specialty' => 33,
        'industry' => 22,
        'services' => 33,
        'experience' => 12,
    ];

    /**
     * حداقل درصد لازم برای نمایش متخصص
     */
    private const MINIMUM_MATCH = 20;

    /**
     * دریافت متخصصان متناسب با نیاز شرکت
     */
    public function matchForCompany(CompanyProfile $company): Collection
    {
        if (!$company->exists || !$company->is_completed) {
            return collect();
        }

        if ($company->no_current_need) {
            return collect();
        }

        $companyDomains = array_values(array_unique(array_filter(
            array_merge(
                [$company->main_domain],
                $company->secondary_domains ?? []
            )
        )));

        if (empty($companyDomains)) {
            return collect();
        }

        $specialists = User::query()
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Specialist');
            })
            ->whereHas('specialistProfile', function ($query) {
                $query
                    ->where('is_completed', true)
                    ->where('profile_consent', true)
                    ->where('availability', '!=', 'NOT_AVAILABLE');
            })
            ->with('specialistProfile')
            ->get();

        return $specialists
            ->map(function (User $user) use ($company, $companyDomains) {

                $profile = $user->specialistProfile;

                $scores = [
                    'specialty' => $this->calculateSpecialtyScore(
                        $profile->main_specialty,
                        $companyDomains
                    ),

                    'industry' => $this->calculateIndustryScore(
                        $profile->industry_experience ?? [],
                        $companyDomains
                    ),

                    'services' => $this->calculateServiceScore(
                        $profile->collaboration_services ?? [],
                        $company->specialist_needs ?? []
                    ),

                    'experience' => $this->calculateExperienceScore(
                        $profile->work_experience ?? [],
                        $company,
                        $companyDomains
                    ),
                ];

                $total = 0;

                foreach (self::WEIGHTS as $criterion => $weight) {
                    $total += ($scores[$criterion] * $weight) / 100;
                }

                $user->setAttribute(
                    'match_percentage',
                    round($total, 2)
                );

                $user->setAttribute(
                    'match_details',
                    $scores
                );

                return $user;
            })
            ->filter(function (User $user) {
                return $user->match_percentage >= self::MINIMUM_MATCH;
            })
            ->sortByDesc('match_percentage')
            ->values();
    }

    /**
     * محاسبه امتیاز تخصص اصلی
     *
     * تخصص منطبق با حوزه اصلی شرکت: 100
     * تخصص منطبق با حوزه فرعی شرکت: 75
     */
    private function calculateSpecialtyScore(
        ?string $specialty,
        array $companyDomains
    ): float {

        if (!$specialty) {
            return 0;
        }

        $mainDomain = $companyDomains[0] ?? null;

        if (
            $mainDomain &&
            in_array(
                $specialty,
                self::SPECIALTY_MAP[$mainDomain] ?? [],
                true
            )
        ) {
            return 100;
        }

        foreach (array_slice($companyDomains, 1) as $domain) {

            if (
                in_array(
                    $specialty,
                    self::SPECIALTY_MAP[$domain] ?? [],
                    true
                )
            ) {
                return 75;
            }
        }

        return 0;
    }

    /**
     * محاسبه امتیاز تجربه صنعتی
     *
     * تعداد صنایع منطبق بر تعداد کل صنایع موردنیاز
     */
    private function calculateIndustryScore(
        array $specialistIndustries,
        array $companyDomains
    ): float {

        if (empty($specialistIndustries)) {
            return 0;
        }

        $requiredIndustries = [];

        foreach ($companyDomains as $domain) {

            $requiredIndustries = array_merge(
                $requiredIndustries,
                self::INDUSTRY_MAP[$domain] ?? []
            );
        }

        $requiredIndustries = array_values(
            array_unique($requiredIndustries)
        );

        if (empty($requiredIndustries)) {
            return 0;
        }

        $matched = array_intersect(
            $requiredIndustries,
            $specialistIndustries
        );

        return round(
            count($matched) / count($requiredIndustries) * 100,
            2
        );
    }

    /**
     * محاسبه امتیاز خدمات قابل ارائه
     *
     * تمام نیازهای انتخاب‌شده شرکت در مخرج محاسبه هستند.
     * نیازهای فاقد نگاشت، امتیاز تطبیق دریافت نمی‌کنند.
     */
    private function calculateServiceScore(
        array $specialistServices,
        array $companyNeeds
    ): float {

        $companyNeeds = array_values(array_unique(
            array_map('strval', $companyNeeds)
        ));

        if (empty($companyNeeds)) {
            return 0;
        }

        $matchedCount = 0;

        foreach ($companyNeeds as $need) {

            $requiredServices = self::SERVICE_MAP[$need] ?? [];

            if (empty($requiredServices)) {
                continue;
            }

            if (
                !empty(
                array_intersect(
                    $requiredServices,
                    $specialistServices
                )
                )
            ) {
                $matchedCount++;
            }
        }

        return round(
            $matchedCount / count($companyNeeds) * 100,
            2
        );
    }

    /**
     * محاسبه امتیاز سوابق کاری
     *
     * از معیار Dice برای سنجش شباهت متنی استفاده می‌شود.
     * این روش مانع از آن می‌شود که وجود تنها یک کلمه مشترک
     * به‌تنهایی امتیاز 100 ایجاد کند.
     */
    private function calculateExperienceScore(
        array $workExperiences,
        CompanyProfile $company,
        array $companyDomains
    ): float {

        if (empty($workExperiences)) {
            return 0;
        }

        $specialistText = '';

        foreach ($workExperiences as $experience) {

            if (!is_array($experience)) {
                continue;
            }

            $specialistText .= ' ' . ($experience['title'] ?? '');
            $specialistText .= ' ' . ($experience['duration'] ?? '');
            $specialistText .= ' ' . ($experience['organization'] ?? '');
        }

        $specialistWords = $this->extractWords($specialistText);

        if (empty($specialistWords)) {
            return 0;
        }

        $targetText = '';

        foreach ($companyDomains as $domain) {

            $targetText .= ' ' . implode(
                    ' ',
                    self::DOMAIN_KEYWORDS[$domain] ?? []
                );
        }

        $targetText .= ' ' . ($company->company_summary ?? '');
        $targetText .= ' ' . ($company->need_description ?? '');

        $targetText .= ' ' . $this->flattenArray(
                $company->offerings ?? []
            );

        $targetWords = $this->extractWords($targetText);

        if (empty($targetWords)) {
            return 0;
        }

        $matchedWords = array_intersect(
            $specialistWords,
            $targetWords
        );

        $matchedCount = count($matchedWords);

        if ($matchedCount === 0) {
            return 0;
        }

        $diceScore = (
                2 * $matchedCount
            ) / (
                count($specialistWords) + count($targetWords)
            );

        return round(
            $diceScore * 100,
            2
        );
    }

    /**
     * تبدیل آرایه چندسطحی به متن
     */
    private function flattenArray(array $items): string
    {
        $result = [];

        array_walk_recursive(
            $items,
            function ($value) use (&$result) {

                if (is_string($value) || is_numeric($value)) {
                    $result[] = (string) $value;
                }
            }
        );

        return implode(' ', $result);
    }

    /**
     * یکسان‌سازی و استخراج کلمات
     */
    private function extractWords(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');

        $text = str_replace(
            ['ي', 'ك', '‌', '-', '_'],
            ['ی', 'ک', ' ', ' ', ' '],
            $text
        );

        $words = preg_split(
            '/[^\p{L}\p{N}]+/u',
            $text,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $stopWords = [
            'و',
            'در',
            'از',
            'با',
            'برای',
            'به',
            'شرکت',
            'سازمان',
            'the',
            'and',
            'of',
            'for',
            'in',
            'at',
        ];

        return array_values(array_unique(
            array_filter(
                $words,
                function ($word) use ($stopWords) {

                    return mb_strlen($word, 'UTF-8') > 1
                        && !in_array($word, $stopWords, true);
                }
            )
        ));
    }
}
