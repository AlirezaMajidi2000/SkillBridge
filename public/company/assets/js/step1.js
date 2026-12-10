
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('companyForm');

    if (!form) {
        return;
    }

    const saveUrl = form.dataset.saveUrl;
    const provincesUrl = form.dataset.provincesUrl;
    const citiesUrl = form.dataset.citiesUrl;

    const provinceSelect = document.getElementById('province_id');
    const citySelect = document.getElementById('city_id');

    const saveDraftButton = document.getElementById('saveDraft');
    const nextButton = document.getElementById('nextStep');

    const messageBox = document.getElementById('formMessage');

    const innovationStatus = document.getElementById('innovation_status');
    const proofWrap = document.getElementById('proofWrap');
    const proofInput = document.getElementById('innovation_proof');

    const existingProof = proofWrap?.dataset.existingProof === '1';

    function showMessage(message, type = 'success') {
        if (!messageBox) {
            return;
        }

        messageBox.textContent = message;
        messageBox.classList.remove('success', 'error');
        messageBox.classList.add(type);
    }

    function clearMessage() {
        if (!messageBox) {
            return;
        }

        messageBox.textContent = '';
        messageBox.classList.remove('success', 'error');
    }

    function clearErrors() {
        form.querySelectorAll('[data-error]').forEach(element => {
            element.textContent = '';
        });

        form.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });
    }

    function showErrors(errors) {
        clearErrors();

        Object.entries(errors || {}).forEach(([field, messages]) => {
            const errorElement = form.querySelector(`[data-error="${field}"]`);
            const inputElement = form.querySelector(`[name="${field}"]`);

            if (errorElement) {
                errorElement.textContent = Array.isArray(messages)
                    ? messages[0]
                    : messages;
            }

            if (inputElement) {
                inputElement.classList.add('is-invalid');
            }
        });
    }

    function setLoading(button, loading, originalText) {
        if (!button) {
            return;
        }

        if (button.tagName === 'A') {
            button.classList.toggle('is-loading', loading);
            button.setAttribute('aria-disabled', loading ? 'true' : 'false');
            return;
        }

        button.disabled = loading;

        if (loading) {
            button.dataset.originalText = button.textContent.trim();
            button.textContent = 'در حال ذخیره...';
        } else {
            button.textContent = originalText || button.dataset.originalText || '';
        }
    }

    function addOption(select, value, text, selected = false) {
        const option = document.createElement('option');

        option.value = value;
        option.textContent = text;
        option.selected = selected;

        select.appendChild(option);
    }

    async function loadProvinces() {
        if (!provinceSelect) {
            return;
        }

        const selectedProvince = provinceSelect.dataset.selected;

        try {
            const response = await fetch(provincesUrl, {
                headers: {
                    Accept: 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('دریافت استان‌ها ناموفق بود.');
            }

            const provinces = await response.json();

            provinceSelect.innerHTML = '';
            addOption(provinceSelect, '', 'انتخاب استان');

            provinces.forEach(province => {
                addOption(
                    provinceSelect,
                    province.id,
                    province.name,
                    String(province.id) === String(selectedProvince)
                );
            });

            if (selectedProvince) {
                await loadCities(selectedProvince);
            }
        } catch (error) {
            provinceSelect.innerHTML = '';
            addOption(provinceSelect, '', 'خطا در دریافت استان‌ها');
            showMessage('دریافت فهرست استان‌ها با مشکل مواجه شد.', 'error');
        }
    }

    async function loadCities(provinceId) {
        if (!citySelect) {
            return;
        }

        const selectedCity = citySelect.dataset.selected;

        citySelect.disabled = true;
        citySelect.innerHTML = '';
        addOption(citySelect, '', 'در حال دریافت شهرها...');

        if (!provinceId) {
            citySelect.innerHTML = '';
            addOption(citySelect, '', 'ابتدا استان را انتخاب کنید');
            return;
        }

        try {
            const response = await fetch(
                `${citiesUrl}/${encodeURIComponent(provinceId)}/cities`,
                {
                    headers: {
                        Accept: 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('دریافت شهرها ناموفق بود.');
            }

            const cities = await response.json();

            citySelect.innerHTML = '';
            addOption(citySelect, '', 'انتخاب شهر');

            cities.forEach(city => {
                addOption(
                    citySelect,
                    city.id,
                    city.name,
                    String(city.id) === String(selectedCity)
                );
            });

            citySelect.disabled = false;
        } catch (error) {
            citySelect.innerHTML = '';
            addOption(citySelect, '', 'خطا در دریافت شهرها');
            showMessage('دریافت فهرست شهرها با مشکل مواجه شد.', 'error');
        }
    }

    provinceSelect?.addEventListener('change', async () => {
        citySelect.dataset.selected = '';
        await loadCities(provinceSelect.value);
    });

    function updateProofVisibility() {
        if (!innovationStatus || !proofWrap) {
            return;
        }

        const needsProof = innovationStatus.value !== ''
            && innovationStatus.value !== 'NONE';

        proofWrap.classList.toggle('hidden', !needsProof);

        if (proofInput) {
            proofInput.required = needsProof && !existingProof;
        }
    }

    innovationStatus?.addEventListener('change', updateProofVisibility);

    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', () => {
            const nameElement = document.getElementById(`${input.id}Name`);

            if (nameElement) {
                nameElement.textContent = input.files?.length
                    ? input.files[0].name
                    : 'فایلی انتخاب نشده است';
            }
        });
    });



    function validateBeforeContinue() {
        clearErrors();
        clearMessage();

        if (window.CompanyForm?.validate) {
            const errors = window.CompanyForm.validate(1);

            if (errors.length > 0) {
                const fieldErrors = {};

                (errors.inputErrors || []).forEach(error => {
                    fieldErrors[error.field] = [error.message];
                });

                (errors.controlErrors || []).forEach(error => {
                    fieldErrors[error.field] = [error.message];
                });

                showErrors(fieldErrors);

                showMessage(
                    'لطفاً خطاهای مشخص‌شده در فرم را اصلاح کنید.',
                    'error'
                );

                form.querySelector('.is-invalid')?.focus();

                return false;
            }
        }

        if (
            innovationStatus?.value &&
            innovationStatus.value !== 'NONE' &&
            !proofInput?.files?.length &&
            !existingProof
        ) {
            showErrors({
                innovation_proof: [
                    'بارگذاری مدرک تأییدیه الزامی است.'
                ]
            });

            showMessage(
                'برای وضعیت تأییدیه انتخاب‌شده باید مدرک بارگذاری کنید.',
                'error'
            );

            proofInput?.focus();

            return false;
        }

        return true;
    }

    async function saveForm(intent, button = null) {
        clearMessage();

        if (intent === 'continue' && !validateBeforeContinue()) {
            return false;
        }

        const formData = new FormData(form);
        formData.set('_intent', intent);

        setLoading(
            button,
            true,
            intent === 'draft' ? 'ذخیره پیش‌نویس' : 'مرحله بعد'
        );

        try {
            const response = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 422 && result.errors) {
                    showErrors(result.errors);
                    showMessage(
                        result.message || 'لطفاً اطلاعات واردشده را بررسی کنید.',
                        'error'
                    );
                    return false;
                }

                throw new Error(
                    result.message || 'ذخیره اطلاعات با مشکل مواجه شد.'
                );
            }

            showMessage(
                result.message || 'اطلاعات با موفقیت ذخیره شد.',
                'success'
            );

            if (intent === 'draft') {
                return true;
            }

            if (result.redirect) {
                window.location.href = result.redirect;
            }

            return true;

        } catch (error) {
            showMessage(
                error.message || 'ارتباط با سرور برقرار نشد.',
                'error'
            );

            return false;

        } finally {
            setLoading(
                button,
                false,
                intent === 'draft' ? 'ذخیره پیش‌نویس' : 'مرحله بعد'
            );
        }
    }

    if (saveDraftButton) {
        const cleanButton = saveDraftButton.cloneNode(true);
        saveDraftButton.replaceWith(cleanButton);

        cleanButton.addEventListener('click', async () => {
            await saveForm('draft', cleanButton);
        });
    }

    nextButton?.addEventListener('click', async event => {
        event.preventDefault();

        await saveForm('continue', nextButton);
    });

    form.addEventListener('input', event => {
        const field = event.target;

        if (!field.name) {
            return;
        }

        const errorElement = form.querySelector(
            `[data-error="${field.name}"]`
        );

        if (errorElement) {
            errorElement.textContent = '';
        }

        field.classList.remove('is-invalid');
    });

    updateProofVisibility();
    loadProvinces();
});
