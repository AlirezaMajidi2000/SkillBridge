
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("companyForm");
    const saveDraftButton = document.getElementById("saveDraft");
    const submitButton = document.getElementById("submitForm");
    const formMessage = document.getElementById("formMessage");
    const needFields = document.getElementById("needFields");
    const brochureInput = document.getElementById("brochure_file_id");
    const imagesInput = document.getElementById("image_file_ids");

    if (!form) return;

    let isSubmitting = false;

    const getValue = (name) => {
        return form.querySelector(`[name="${name}"]:checked`)?.value ?? "";
    };

    const showMessage = (message, type = "error") => {
        if (!formMessage) return;

        formMessage.textContent = message;
        formMessage.className = `form-message show ${type}`;

        formMessage.scrollIntoView({
            behavior: "smooth",
            block: "nearest"
        });
    };

    const clearErrors = () => {
        form.querySelectorAll(".field-error").forEach((element) => {
            element.textContent = "";
        });

        form.querySelectorAll(".is-invalid").forEach((element) => {
            element.classList.remove("is-invalid");
        });

        if (formMessage) {
            formMessage.textContent = "";
            formMessage.className = "form-message";
        }
    };

    const showFieldError = (name, message) => {
        const errorElement = form.querySelector(`[data-error="${name}"]`);

        if (errorElement) {
            errorElement.textContent = message;
        }

        let selector;

        if (name === "specialist_needs") {
            selector = '[name="specialist_needs[]"]';
        } else if (name === "image_file_ids") {
            selector = '[name="image_file_ids[]"]';
        } else {
            selector = `[name="${name}"]`;
        }

        form.querySelectorAll(selector).forEach((element) => {
            element.classList.add("is-invalid");
        });
    };

    const updateNeedFields = () => {
        const hasNeed = getValue("no_current_need") === "false";

        if (needFields) {
            needFields.classList.toggle("hidden", !hasNeed);

            needFields.querySelectorAll("input, textarea, select").forEach((element) => {
                element.disabled = !hasNeed;
            });
        }

        const description = document.getElementById("need_description");

        if (description) {
            description.required = hasNeed;
        }

        form.querySelectorAll('[name="specialist_needs[]"]').forEach((element) => {
            element.required = false;
        });
    };

    const validate = () => {
        clearErrors();

        const errors = [];

        const noCurrentNeed = getValue("no_current_need");
        const profileConsent = getValue("profile_consent");

        if (!noCurrentNeed) {
            errors.push({
                name: "no_current_need",
                message: "وضعیت نیاز تخصصی شرکت را مشخص کنید."
            });
        }

        if (noCurrentNeed === "false") {
            const needs = form.querySelectorAll(
                '[name="specialist_needs[]"]:checked'
            );

            const description = document.getElementById("need_description");
            const descriptionValue = description?.value.trim() ?? "";

            if (needs.length < 1 || needs.length > 8) {
                errors.push({
                    name: "specialist_needs",
                    message: "حداقل یک و حداکثر هشت زمینه تخصصی انتخاب کنید."
                });
            }

            if (descriptionValue.length < 30 || descriptionValue.length > 800) {
                errors.push({
                    name: "need_description",
                    message: "شرح نیاز باید حداقل ۳۰ و حداکثر ۸۰۰ کاراکتر باشد."
                });
            }
        }

        if (!profileConsent) {
            errors.push({
                name: "profile_consent",
                message: "وضعیت رضایت‌نامه را مشخص کنید."
            });
        }

        if (errors.length) {
            errors.forEach((error) => {
                showFieldError(error.name, error.message);
            });

            showMessage(errors[0].message);

            return false;
        }

        return true;
    };

    const validateFiles = () => {
        if (brochureInput?.files.length) {
            const file = brochureInput.files[0];
            const extension = file.name.split(".").pop().toLowerCase();

            if (extension !== "pdf") {
                showFieldError(
                    "brochure_file_id",
                    "فایل کاتالوگ باید دارای پسوند PDF باشد."
                );

                showMessage("فرمت فایل کاتالوگ معتبر نیست.");

                return false;
            }

            if (file.type && ![
                "application/pdf",
                "application/x-pdf",
                "application/octet-stream"
            ].includes(file.type)) {
                showFieldError(
                    "brochure_file_id",
                    "نوع فایل انتخاب‌شده PDF نیست."
                );

                showMessage("فایل انتخاب‌شده باید PDF باشد.");

                return false;
            }

            if (file.size > 15 * 1024 * 1024) {
                showFieldError(
                    "brochure_file_id",
                    "حجم کاتالوگ نباید بیشتر از ۱۵ مگابایت باشد."
                );

                showMessage("حجم فایل کاتالوگ بیش از حد مجاز است.");

                return false;
            }
        }

        if (imagesInput?.files.length) {
            if (imagesInput.files.length > 5) {
                showFieldError(
                    "image_file_ids",
                    "حداکثر پنج تصویر می‌توانید انتخاب کنید."
                );

                showMessage("تعداد تصاویر انتخاب‌شده بیش از حد مجاز است.");

                return false;
            }

            const allowedTypes = [
                "image/jpeg",
                "image/png",
                "image/webp"
            ];

            const allowedExtensions = [
                "jpg",
                "jpeg",
                "png",
                "webp"
            ];

            for (const file of imagesInput.files) {
                const extension = file.name.split(".").pop().toLowerCase();

                if (
                    !allowedExtensions.includes(extension) ||
                    !allowedTypes.includes(file.type)
                ) {
                    showFieldError(
                        "image_file_ids",
                        "فرمت تصاویر باید JPG، PNG یا WEBP باشد."
                    );

                    showMessage("یکی از تصاویر فرمت مجاز ندارد.");

                    return false;
                }

                if (file.size > 5 * 1024 * 1024) {
                    showFieldError(
                        "image_file_ids",
                        "حجم هر تصویر نباید بیشتر از پنج مگابایت باشد."
                    );

                    showMessage("حجم یکی از تصاویر بیش از حد مجاز است.");

                    return false;
                }
            }
        }

        return true;
    };

    const setLoading = (loading) => {
        if (saveDraftButton) {
            saveDraftButton.disabled = loading;
        }

        if (submitButton) {
            submitButton.disabled = loading;
        }

        if (submitButton) {
            submitButton.dataset.originalText ??= submitButton.innerHTML;

            submitButton.innerHTML = loading
                ? "در حال ارسال اطلاعات..."
                : submitButton.dataset.originalText;
        }
    };

    const displayServerErrors = (errors) => {
        Object.entries(errors || {}).forEach(([name, messages]) => {
            let fieldName = name.replace(/\.\d+$/, "");

            if (fieldName === "specialist_needs.*") {
                fieldName = "specialist_needs";
            }

            if (fieldName === "image_file_ids.*") {
                fieldName = "image_file_ids";
            }

            showFieldError(
                fieldName,
                Array.isArray(messages) ? messages[0] : messages
            );
        });
    };

    const saveStep = async (intent) => {
        if (isSubmitting) return;

        clearErrors();
        updateNeedFields();

        if (intent === "continue") {
            if (!validate()) {
                return;
            }

            if (!validateFiles()) {
                return;
            }
        }

        const formData = new FormData(form);

        formData.set("_intent", intent);

        isSubmitting = true;
        setLoading(true);

        try {
            const response = await fetch(
                form.dataset.saveUrl || form.action,
                {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: formData,
                    credentials: "same-origin"
                }
            );

            const data = await response.json().catch(() => ({}));

            if (response.status === 422) {
                displayServerErrors(data.errors);

                showMessage(
                    data.message || "اطلاعات واردشده معتبر نیست."
                );

                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.message || "ذخیره اطلاعات با خطا مواجه شد."
                );
            }

            showMessage(
                data.message || (
                    intent === "draft"
                        ? "پیش‌نویس با موفقیت ذخیره شد."
                        : "اطلاعات مرحله چهارم با موفقیت ثبت شد."
                ),
                "success"
            );

            if (data.redirect) {
                window.location.href = data.redirect;
            }

        } catch (error) {
            showMessage(
                error.message || "ارتباط با سرور برقرار نشد."
            );
        } finally {
            isSubmitting = false;
            setLoading(false);
        }
    };

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        event.stopImmediatePropagation();

        saveStep("continue");
    }, true);

    saveDraftButton?.addEventListener("click", (event) => {
        event.preventDefault();
        event.stopImmediatePropagation();

        saveStep("draft");
    }, true);

    form.querySelectorAll('[name="no_current_need"]').forEach((radio) => {
        radio.addEventListener("change", updateNeedFields);
    });

    brochureInput?.addEventListener("change", () => {
        const file = brochureInput.files[0];
        const label = document.getElementById("brochure_file_idName");

        if (label) {
            label.textContent = file ? file.name : "فقط PDF";
        }

        clearErrors();
    });

    imagesInput?.addEventListener("change", () => {
        const label = document.getElementById("image_file_idsName");

        if (label) {
            const files = Array.from(imagesInput.files);

            label.textContent = files.length
                ? `${files.length} تصویر انتخاب شده است`
                : "JPG، PNG یا WEBP";
        }

        clearErrors();
    });

    form.querySelectorAll('[name="specialist_needs[]"]').forEach((checkbox) => {
        checkbox.addEventListener("change", () => {
            const checked = form.querySelectorAll(
                '[name="specialist_needs[]"]:checked'
            );

            if (checked.length > 8) {
                checkbox.checked = false;

                showFieldError(
                    "specialist_needs",
                    "حداکثر هشت زمینه تخصصی می‌توانید انتخاب کنید."
                );

                showMessage("حداکثر هشت زمینه تخصصی مجاز است.");

                return;
            }

            const errorElement = form.querySelector(
                '[data-error="specialist_needs"]'
            );

            if (errorElement) {
                errorElement.textContent = "";
            }
        });
    });

    updateNeedFields();
});
