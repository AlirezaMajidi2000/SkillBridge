
(() => {
    const $ = (selector, root = document) =>
        root.querySelector(selector);

    const $$ = (selector, root = document) =>
        [...root.querySelectorAll(selector)];

    const form = $("#specialistForm3");

    if (!form) return;

    const additionalInfo = $("#additional_info");
    const additionalCount = $("#additionalCount");
    const submitButton = $("#submitProfile");
    const message = $("#formMessage");

    // ============================================
    // نمایش پیام
    // ============================================

    const showMessage = (text, type = "error") => {
        if (!message) return;

        message.textContent = text;
        message.className = `form-message show ${type}`;

        message.scrollIntoView({
            behavior: "smooth",
            block: "nearest",
        });
    };

    // ============================================
    // پاک کردن خطاها
    // ============================================

    const clearErrors = () => {
        $$(".field-error", form).forEach((item) => {
            item.textContent = "";
        });

        $$("[aria-invalid='true']", form).forEach((item) => {
            item.removeAttribute("aria-invalid");
        });

        if (message) {
            message.textContent = "";
            message.className = "form-message";
        }
    };

    // ============================================
    // شمارنده توضیحات تکمیلی
    // ============================================

    const updateAdditionalCount = () => {
        if (!additionalInfo || !additionalCount) return;

        additionalCount.textContent = String(
            additionalInfo.value.length
        ).replace(/\d/g, (digit) => "۰۱۲۳۴۵۶۷۸۹"[digit]);
    };

    additionalInfo?.addEventListener(
        "input",
        updateAdditionalCount
    );

    updateAdditionalCount();

    // ============================================
    // اعتبارسنجی نهایی
    // ============================================

    const validateFinalForm = () => {
        clearErrors();

        let valid = true;

        // بررسی فیلدهای الزامی معمولی
        $$(
            "input[required]:not([type=radio]):not([type=checkbox]), select[required], textarea[required]",
            form
        ).forEach((field) => {
            if (!String(field.value || "").trim()) {
                field.setAttribute("aria-invalid", "true");
                valid = false;
            }
        });

        // بررسی تعداد گزینه‌های انتخاب‌شده
        $$("[data-min-checks]", form).forEach((group) => {
            const count = $$("input:checked", group).length;

            const min = Number(group.dataset.minChecks || 0);

            const max = Number(
                group.dataset.maxChecks || Infinity
            );

            const key = group.dataset.groupName;

            let error = "";

            if (count < min) {
                error = `حداقل ${min} گزینه را انتخاب کنید.`;
            } else if (count > max) {
                error = `حداکثر ${max} گزینه مجاز است.`;
            }

            if (error) {
                valid = false;
            }

            if (key) {
                const errorBox = $(
                    `[data-error="${key}"]`,
                    form
                );

                if (errorBox) {
                    errorBox.textContent = error;
                }
            }
        });

        // برای ارسال نهایی، رضایت مثبت الزامی است
        const consentYes = $("#consentYes");

        if (!consentYes?.checked) {
            const errorBox = $(
                '[data-error="profile_consent"]',
                form
            );

            if (errorBox) {
                errorBox.textContent =
                    "برای ثبت نهایی پروفایل باید با رضایت‌نامه موافقت کنید.";
            }

            valid = false;
        }

        if (!valid) {
            showMessage(
                "لطفاً فیلدهای الزامی را تکمیل کنید و رضایت‌نامه را تأیید کنید."
            );
        }

        return valid;
    };

    // ============================================
    // نمایش خطاهای دریافتی از سرور
    // ============================================

    const showServerErrors = (errors) => {
        clearErrors();

        Object.entries(errors).forEach(([field, messages]) => {
            const key = field.split(".")[0];

            const errorBox = $(
                `[data-error="${key}"]`,
                form
            );

            if (errorBox) {
                errorBox.textContent = Array.isArray(messages)
                    ? messages[0]
                    : messages;
            }

            const input = $(`[name="${field}"]`, form);

            if (input) {
                input.setAttribute("aria-invalid", "true");
            }
        });
    };

    // ============================================
    // ثبت نهایی پروفایل
    // ============================================

    submitButton?.addEventListener("click", async () => {
        if (submitButton.disabled) return;

        if (!validateFinalForm()) return;

        const url = form.dataset.saveUrl;

        const token = $('input[name="_token"]', form)?.value;

        if (!url || !token) {
            showMessage(
                "آدرس ذخیره‌سازی یا توکن امنیتی فرم پیدا نشد."
            );

            return;
        }

        const originalText = submitButton.innerHTML;

        submitButton.disabled = true;

        submitButton.textContent = "در حال ثبت پروفایل...";

        try {
            const formData = new FormData(form);

            formData.append("_intent", "submit");

            const response = await fetch(url, {
                method: "POST",

                headers: {
                    "X-CSRF-TOKEN": token,
                    Accept: "application/json",
                },

                body: formData,
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                if (response.status === 422 && result.errors) {
                    showServerErrors(result.errors);

                    throw new Error(
                        result.message ||
                        "اطلاعات واردشده معتبر نیست."
                    );
                }

                throw new Error(
                    result.message ||
                    "ثبت پروفایل با خطا مواجه شد."
                );
            }

            if (!result.success) {
                throw new Error(
                    result.message ||
                    "ثبت پروفایل انجام نشد."
                );
            }

            showMessage(
                result.message || "پروفایل با موفقیت ثبت شد.",
                "success"
            );

        } catch (error) {
            showMessage(
                error.message || "خطا در ثبت اطلاعات."
            );
        } finally {
            submitButton.disabled = false;

            submitButton.innerHTML = originalText;
        }
    });
})();
