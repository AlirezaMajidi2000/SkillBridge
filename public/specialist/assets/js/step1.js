
// ============================================
// Step 1
// ============================================


// ============================================
// DOM Elements
// ============================================

const organization = document.getElementById('organization');
const organizationMsg = document.querySelector('.organization');

const jobTitle = document.getElementById('job_title');
const jobTitleMsg = document.querySelector('.job_title');

const provinceSelect = document.getElementById('province_id');
const citySelect = document.getElementById('city_id');


// ============================================
// Validation Patterns
// ============================================

const step1Patterns = {
    organization: /^[\u0600-\u06FFa-zA-Z0-9\s‌\-.,()&]{2,150}$/,
    jobTitle: /^[\u0600-\u06FFa-zA-Z0-9\s‌\-.,()&]{2,120}$/
};


// ============================================
// Mobile and Email
// ============================================

(() => {

    const mobile = document.querySelector("#mobile");
    const email = document.querySelector("#email");

    const toEnglish = (value) =>
        String(value)
            .replace(/[۰-۹]/g, (d) => "۰۱۲۳۴۵۶۷۸۹".indexOf(d))
            .replace(/[٠-٩]/g, (d) => "٠١٢٣٤٥٦٧٨٩".indexOf(d));

    mobile?.addEventListener("blur", () => {
        mobile.value = toEnglish(mobile.value).replace(/[\s-]/g, "");
    });

    email?.addEventListener("blur", () => {
        email.value = email.value.trim().toLowerCase();
    });

})();


// ============================================
// Select Helper
// ============================================

function addOption(select, value, text) {

    const option = document.createElement("option");

    option.value = value;
    option.textContent = text;

    select.appendChild(option);
}


// ============================================
// Reset City Select
// ============================================

function resetCitySelect(message = "ابتدا استان را انتخاب کنید") {

    citySelect.replaceChildren();

    addOption(citySelect, "", message);

    citySelect.disabled = true;
}


// ============================================
// Load Cities
// ============================================

async function loadCities(provinceId, selectedCityId = "") {

    citySelect.replaceChildren();

    if (!provinceId) {

        resetCitySelect();

        return;
    }

    addOption(
        citySelect,
        "",
        "در حال دریافت شهرها..."
    );

    citySelect.disabled = true;

    try {

        const response = await fetch(
            `/locations/provinces/${provinceId}/cities`
        );

        if (!response.ok) {
            throw new Error("خطا در دریافت شهرها");
        }

        const cities = await response.json();

        // جلوگیری از نمایش پاسخ استان قبلی
        if (provinceSelect.value !== String(provinceId)) {
            return;
        }

        citySelect.replaceChildren();

        if (cities.length === 0) {

            resetCitySelect("شهری برای این استان ثبت نشده");

            return;
        }

        addOption(
            citySelect,
            "",
            "شهرستان را انتخاب کنید"
        );

        cities.forEach(city => {

            addOption(
                citySelect,
                city.id,
                city.name
            );

        });

        // انتخاب شهر ذخیره‌شده قبلی
        if (selectedCityId) {

            const cityExists = Array.from(citySelect.options)
                .some(option => option.value === String(selectedCityId));

            if (cityExists) {
                citySelect.value = String(selectedCityId);
            }

        }

        citySelect.disabled = false;

    } catch (error) {

        console.error("City loading error:", error);

        // جلوگیری از نمایش خطای مربوط به استان قبلی
        if (provinceSelect.value !== String(provinceId)) {
            return;
        }

        resetCitySelect("خطا در دریافت شهرها");
    }

}


// ============================================
// Load Provinces from Database
// ============================================

async function loadProvinces() {

    provinceSelect.replaceChildren();

    addOption(
        provinceSelect,
        "",
        "در حال دریافت استان‌ها..."
    );

    provinceSelect.disabled = true;

    resetCitySelect();

    try {

        const response = await fetch('/locations/provinces');

        if (!response.ok) {
            throw new Error("خطا در دریافت استان‌ها");
        }

        const provinces = await response.json();

        provinceSelect.replaceChildren();

        addOption(
            provinceSelect,
            "",
            "استان را انتخاب کنید"
        );

        provinces.forEach(province => {

            addOption(
                provinceSelect,
                province.id,
                province.name
            );

        });

        provinceSelect.disabled = false;


        // ========================================
        // Restore Previous Province and City
        // ========================================

        const savedProvinceId = provinceSelect.dataset.selected;
        const savedCityId = citySelect.dataset.selected;

        if (savedProvinceId) {

            const provinceExists = Array.from(provinceSelect.options)
                .some(option => option.value === String(savedProvinceId));

            if (provinceExists) {

                provinceSelect.value = String(savedProvinceId);

                // ابتدا شهرهای استان قبلی دریافت می‌شوند
                // سپس شهر قبلی انتخاب می‌شود
                await loadCities(savedProvinceId, savedCityId);
            }

        }

    } catch (error) {

        console.error("Province loading error:", error);

        provinceSelect.replaceChildren();

        addOption(
            provinceSelect,
            "",
            "خطا در دریافت استان‌ها"
        );

        provinceSelect.disabled = true;

        resetCitySelect();
    }

}


// ============================================
// Province Change Event
// ============================================

provinceSelect.addEventListener("change", async function () {

    const selectedProvinceId = this.value;

    // هنگام تغییر استان، شهر قبلی نباید باقی بماند
    await loadCities(selectedProvinceId);

});


// ============================================
// Initialize Province List
// ============================================

loadProvinces();


// ============================================
// Validation for Step 1
// ============================================

organization?.addEventListener('input', function () {

    const value = organization.value.trim();

    if (value !== "" && !step1Patterns.organization.test(value)) {

        organizationMsg.textContent = 'ورودی نامعتبر';

        organizationMsg.style.color = 'var(--danger)';

    } else {

        organizationMsg.textContent = '';

    }

});


jobTitle?.addEventListener('input', function () {

    const value = jobTitle.value.trim();

    if (!step1Patterns.jobTitle.test(value)) {

        jobTitleMsg.textContent = 'ورودی نامعتبر';

        jobTitleMsg.style.color = 'var(--danger)';

    } else {

        jobTitleMsg.textContent = '';

    }

});
