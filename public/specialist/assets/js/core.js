
(() => {
    const $ = (selector, root = document) => root.querySelector(selector);

    const $$ = (selector, root = document) => [
        ...root.querySelectorAll(selector),
    ];

    const faDigits = (value) =>
        String(value ?? "")
            .replace(/[۰-۹]/g, (d) => "۰۱۲۳۴۵۶۷۸۹".indexOf(d))
            .replace(/[٠-٩]/g, (d) => "٠١٢٣٤٥٦٧٨٩".indexOf(d));

    const clean = (value) => String(value ?? "").trim();

    // ============================================
    // نمایش پیام
    // ============================================

    const showMessage = (message, type = "error") => {
        const box = $("#formMessage");

        if (!box) return;

        box.textContent = message;
        box.className = `form-message show ${type}`;

        box.scrollIntoView({
            behavior: "smooth",
            block: "nearest",
        });
    };

    const clearMessage = () => {
        const box = $("#formMessage");

        if (box) {
            box.textContent = "";
            box.className = "form-message";
        }

        $$(".field-error").forEach((item) => {
            item.textContent = "";
        });
    };

    // ============================================
    // نمایش خطای فیلد
    // ============================================

    const setError = (name, message) => {
        const field = $(`[name="${name}"]`);

        const errorBox = $(`[data-error="${name}"]`);

        if (errorBox) {
            errorBox.textContent = message;
        }

        if (field) {
            field.setAttribute("aria-invalid", "true");
        }
    };

    // ============================================
    // اعتبارسنجی فیلد
    // ============================================

    const validateField = (field) => {
        const name = field.name || field.id;

        if (!name || field.disabled) return true;

        const value = clean(field.value);

        let error = "";

        if (field.required && !value) {
            error = "تکمیل این فیلد الزامی است.";
        } else if (
            value &&
            field.type === "email" &&
            !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)
        ) {
            error = "ساختار ایمیل واردشده معتبر نیست.";
        } else if (
            value &&
            field.type === "url" &&
            !/^https?:\/\/.+\..+/i.test(value)
        ) {
            error = "لطفاً نشانی معتبر با http یا https وارد کنید.";
        } else if (
            value &&
            field.minLength > 0 &&
            value.length < field.minLength
        ) {
            error = `حداقل ${field.minLength} نویسه وارد کنید.`;
        } else if (
            value &&
            field.maxLength > 0 &&
            value.length > field.maxLength
        ) {
            error = `حداکثر ${field.maxLength} نویسه مجاز است.`;
        } else if (
            value &&
            field.dataset.pattern === "iran-mobile" &&
            !/^(?:09\d{9}|\+989\d{9})$/.test(
                faDigits(value).replace(/[\s-]/g, "")
            )
        ) {
            error = "شماره همراه باید با 09 یا +98 و به‌صورت معتبر وارد شود.";
        } else if (
            value &&
            field.dataset.pattern === "national-year" &&
            (!/^\d{4}$/.test(faDigits(value)) ||
                Number(faDigits(value)) < 1300 ||
                Number(faDigits(value)) > 1405)
        ) {
            error = "سال را به‌صورت چهاررقمی و معتبر وارد کنید.";
        } else if (
            value &&
            field.dataset.integer === "true" &&
            (!/^\d+$/.test(faDigits(value)) ||
                Number(faDigits(value)) < Number(field.min || 0) ||
                Number(faDigits(value)) > Number(field.max || 60))
        ) {
            error = `عدد صحیحی بین ${field.min || 0} تا ${field.max || 60} وارد کنید.`;
        }

        field.setAttribute("aria-invalid", error ? "true" : "false");

        const errorBox = $(`[data-error="${name}"]`);

        if (errorBox) {
            errorBox.textContent = error;
        }

        return !error;
    };

    // ============================================
    // اعتبارسنجی کل فرم
    // ============================================

    const validateForm = (form) => {
        clearMessage();

        let valid = true;

        $$(
            "input:not([type=checkbox]):not([type=radio]),select,textarea",
            form
        ).forEach((field) => {
            if (!validateField(field)) {
                valid = false;
            }
        });

        $$("[data-min-checks]", form).forEach((group) => {
            const count = $$(
                "input:checked",
                group
            ).length;

            const min = Number(group.dataset.minChecks);

            const max = Number(group.dataset.maxChecks || Infinity);

            const key = group.dataset.groupName;

            let error = "";

            if (count < min) {
                error = `حداقل ${min} گزینه را انتخاب کنید.`;
            } else if (count > max) {
                error = `حداکثر ${max} گزینه را انتخاب کنید.`;
            }

            const out = key
                ? $(`[data-error="${key}"]`, form)
                : null;

            if (out) {
                out.textContent = error;
            }

            if (error) {
                valid = false;
            }
        });

        const consent = $(
            '[name="profile_consent"]:checked',
            form
        );

        if (
            form.dataset.step === "3" &&
            !consent
        ) {
            setError(
                "profile_consent",
                "برای ارسال پروفایل، اعلام رضایت الزامی است."
            );

            valid = false;
        }

        return valid;
    };

    // ============================================
    // ساخت اطلاعات فرم
    // ============================================

    const getFormData = (form) => {
        const formData = new FormData(form);

        const data = {};

        formData.forEach((value, key) => {
            if (Object.prototype.hasOwnProperty.call(data, key)) {
                if (!Array.isArray(data[key])) {
                    data[key] = [data[key]];
                }

                data[key].push(value);
            } else {
                data[key] = value;
            }
        });

        return data;
    };

    // ============================================
    // ذخیره اطلاعات در Laravel
    // ============================================

    const saveToServer = async (form, intent = "draft") => {
        const url = form.dataset.saveUrl;

        const token = $('input[name="_token"]', form)?.value;

        if (!url || !token) {
            throw new Error(
                "آدرس ذخیره‌سازی یا توکن امنیتی فرم پیدا نشد."
            );
        }

        const formData = new FormData(form);

        formData.append("_intent", intent);

        const response = await fetch(url, {
            method: "POST",

            headers: {
                "X-CSRF-TOKEN": token,
                "Accept": "application/json",
            },

            body: formData,
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                clearMessage();

                Object.entries(result.errors).forEach(
                    ([field, messages]) => {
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
                    }
                );

                throw new Error(
                    result.message || "اطلاعات واردشده معتبر نیست."
                );
            }

            throw new Error(
                result.message || "ذخیره اطلاعات با خطا مواجه شد."
            );
        }

        if (!result.success) {
            throw new Error(
                result.message || "ذخیره اطلاعات انجام نشد."
            );
        }

        return result;
    };

    // ============================================
    // کنترل وضعیت دکمه‌ها
    // ============================================

    const setLoading = (buttons, loading) => {
        buttons.forEach((button) => {
            if (!button) return;

            button.disabled = loading;

            if (loading) {
                button.dataset.originalText = button.innerHTML;

                button.textContent = "در حال ذخیره...";
            } else if (button.dataset.originalText) {
                button.innerHTML = button.dataset.originalText;

                delete button.dataset.originalText;
            }
        });
    };

    // ============================================
    // مقداردهی فرم
    // ============================================

    const form = $("form[data-step]");

    if (form) {
        let saving = false;

        form.addEventListener("input", (event) => {
            if (event.target.matches("input,textarea,select")) {
                validateField(event.target);
                clearMessage();
            }
        });

        form.addEventListener("change", (event) => {
            if (event.target.matches("input,textarea,select")) {
                validateField(event.target);
                clearMessage();
            }
        });

        form.addEventListener("submit", (event) => {
            event.preventDefault();
        });

        const next = $("#nextStep");

        const save = $("#saveDraft");

        // ============================================
        // ذخیره پیش‌نویس
        // ============================================

        if (save) {
            save.addEventListener("click", async () => {
                if (saving) return;

                saving = true;

                setLoading([save, next], true);

                try {
                    const detail = {
                        step: Number(form.dataset.step),
                        formData: getFormData(form),
                        selectedGroups: {},
                    };

                    $$("[data-group-name]", form).forEach((group) => {
                        detail.selectedGroups[group.dataset.groupName] =
                            $$("input:checked", group).map(
                                (input) => input.value
                            );
                    });

                    document.dispatchEvent(
                        new CustomEvent("specialist:save-draft", {
                            detail,
                        })
                    );

                    const result = await saveToServer(form, "draft");

                    showMessage(
                        result.message || "پیش‌نویس با موفقیت ذخیره شد.",
                        "success"
                    );
                } catch (error) {
                    showMessage(
                        error.message || "خطا در ذخیره اطلاعات."
                    );
                } finally {
                    saving = false;

                    setLoading([save, next], false);
                }
            });
        }

        // ============================================
        // ذخیره و رفتن به مرحله بعد
        // ============================================

        if (next) {
            next.addEventListener("click", async () => {
                if (saving) return;

                if (!validateForm(form)) {
                    showMessage(
                        "لطفاً فیلدهای الزامی را به‌درستی تکمیل کنید."
                    );

                    return;
                }

                const target = next.dataset.next;

                if (!target) return;

                saving = true;

                setLoading([save, next], true);

                try {
                    const result = await saveToServer(form, "continue");

                    showMessage(
                        result.message || "اطلاعات ذخیره شد.",
                        "success"
                    );

                    window.location.href = target;
                } catch (error) {
                    showMessage(
                        error.message || "ذخیره اطلاعات با خطا مواجه شد."
                    );
                } finally {
                    saving = false;

                    setLoading([save, next], false);
                }
            });
        }

        // ============================================
        // بازگشت به مرحله قبل
        // ============================================

        const back = $("#previousStep");

        if (back) {
            back.addEventListener("click", () => {
                if (back.dataset.previous) {
                    window.location.href = back.dataset.previous;
                }
            });
        }
    }

    // ============================================
    // نمایش نام فایل انتخاب‌شده
    // ============================================

    $$("input[type=file][data-file-name]").forEach((input) => {
        input.addEventListener("change", () => {
            const target = $(input.dataset.fileName);

            if (target) {
                target.textContent =
                    input.files?.[0]?.name || "فایلی انتخاب نشده است";
            }
        });
    });

    // ============================================
    // محدودیت تعداد چک‌باکس‌ها
    // ============================================

    $$("[data-max-checks]").forEach((group) => {
        group.addEventListener("change", (event) => {
            if (!event.target.matches("input[type=checkbox]")) {
                return;
            }

            const max = Number(group.dataset.maxChecks);

            const checked = $$("input:checked", group);

            if (checked.length > max) {
                event.target.checked = false;

                showMessage(
                    `حداکثر ${max} گزینه در این بخش قابل انتخاب است.`
                );
            }
        });
    });

    // ============================================
    // رضایت مثبت و منفی به‌صورت انتخاب انحصاری
    // ============================================

    const consentYes = $("#consentYes");

    const consentNo = $("#consentNo");

    if (consentYes && consentNo) {
        consentYes.addEventListener("change", () => {
            if (consentYes.checked) {
                consentNo.checked = false;
            }
        });

        consentNo.addEventListener("change", () => {
            if (consentNo.checked) {
                consentYes.checked = false;
            }
        });
    }
})();
