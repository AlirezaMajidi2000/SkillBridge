
(() => {
    "use strict";

    const form = document.getElementById("companyForm");
    const saveDraftButton = document.getElementById("saveDraft");
    const technicalTeamSize = document.getElementById("technical_team_size");
    const certificateFiles = document.getElementById("certificate_files");
    const certificateMeta = document.getElementById("certificateMeta");
    const formMessage = document.getElementById("formMessage");

    if (!form) return;

    let isSaving = false;

    function digits(value) {
        return String(value ?? "")
            .replace(/[۰-۹]/g, (digit) => "۰۱۲۳۴۵۶۷۸۹".indexOf(digit))
            .replace(/[٠-٩]/g, (digit) => "٠١٢٣٤٥٦٧٨٩".indexOf(digit));
    }

    function showMessage(text, type = "error") {
        if (!formMessage) return;

        formMessage.textContent = text;
        formMessage.className = `form-message show ${type}`;

        formMessage.scrollIntoView({
            behavior: "smooth",
            block: "nearest",
        });
    }

    function clearMessage() {
        if (!formMessage) return;

        formMessage.textContent = "";
        formMessage.className = "form-message";
    }

    function clearFieldErrors() {
        form.querySelectorAll(".field-error").forEach((element) => {
            element.textContent = "";
        });

        form.querySelectorAll('[aria-invalid="true"]').forEach((element) => {
            element.removeAttribute("aria-invalid");
        });
    }

    function showServerErrors(errors) {
        clearFieldErrors();

        if (!errors || typeof errors !== "object") {
            return;
        }

        let firstMessage = "";

        Object.entries(errors).forEach(([key, messages]) => {
            const errorMessage = Array.isArray(messages)
                ? messages[0]
                : messages;

            if (!firstMessage && errorMessage) {
                firstMessage = errorMessage;
            }

            let selector = null;

            if (key.startsWith("certificate_meta.")) {
                const parts = key.split(".");
                const index = Number(parts[1]);
                const field = parts[2];

                if (Number.isInteger(index) && field) {
                    selector = `.certificate-row:nth-child(${index + 1}) [data-certificate-field="${field}"]`;
                }
            } else if (key.startsWith("certificate_files")) {
                selector = '[data-error="certificate_files"]';
            } else {
                selector = `[data-error="${key}"]`;
            }

            const input = selector ? form.querySelector(selector) : null;

            if (input) {
                input.textContent = errorMessage;
                input.style.color = "var(--danger)";

                if (input.matches("input, textarea, select")) {
                    input.setAttribute("aria-invalid", "true");
                }
            }
        });

        if (firstMessage) {
            showMessage(firstMessage, "error");
        }
    }

    function validateStep() {
        if (!window.CompanyForm) {
            showMessage("اعتبارسنجی فرم بارگذاری نشده است.");
            return false;
        }

        const state = window.CompanyForm.state;

        const previousSpecialties = [...state.team_specialties];

        state.team_specialties = ["__not_required__"];

        const errors = window.CompanyForm.validate(3);

        state.team_specialties = previousSpecialties;

        if (errors.length) {
            const firstError =
                errors.inputErrors?.[0] ||
                errors.controlErrors?.[0] ||
                "لطفاً اطلاعات الزامی را بررسی کنید.";

            showMessage(firstError);

            return false;
        }

        const count = Number(digits(technicalTeamSize?.value).trim());

        if (!Number.isInteger(count) || count < 1 || count > 100000) {
            showMessage("تعداد اعضای تیم باید عدد صحیح بین ۱ تا ۱۰۰٬۰۰۰ باشد.");
            technicalTeamSize?.focus();
            return false;
        }

        clearMessage();

        return true;
    }

    function appendCertificateMetadata(formData) {
        if (!certificateMeta) return;

        const rows = certificateMeta.querySelectorAll(".certificate-row");

        rows.forEach((row, index) => {
            ["title", "issuer", "expiry"].forEach((field) => {
                const input = row.querySelector(
                    `[data-certificate-field="${field}"]`
                );

                formData.append(
                    `certificate_meta[${index}][${field}]`,
                    input?.value?.trim() || ""
                );
            });
        });
    }

    function setSavingState(saving) {
        isSaving = saving;

        if (saveDraftButton) {
            saveDraftButton.disabled = saving;
            saveDraftButton.textContent = saving
                ? "در حال ذخیره..."
                : "ذخیره پیش‌نویس";
        }

        form.querySelectorAll(".btn-primary").forEach((button) => {
            if (button.tagName === "BUTTON") {
                button.disabled = saving;
            }

            button.style.pointerEvents = saving ? "none" : "";
            button.style.opacity = saving ? "0.6" : "";
        });
    }

    async function saveStep(intent) {
        if (isSaving) return;

        if (intent === "continue" && !validateStep()) {
            return;
        }

        clearMessage();
        clearFieldErrors();

        const url = form.dataset.saveUrl || form.action;

        if (!url) {
            showMessage("آدرس ذخیره‌سازی فرم مشخص نشده است.");
            return;
        }

        const formData = new FormData(form);

        formData.set("_intent", intent);

        formData.set(
            "technical_team_size",
            digits(technicalTeamSize?.value || "")
        );

        appendCertificateMetadata(formData);

        setSavingState(true);

        try {
            const response = await fetch(url, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: formData,
                credentials: "same-origin",
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422 && data.errors) {
                    showServerErrors(data.errors);
                } else {
                    showMessage(
                        data.message || "ذخیره اطلاعات با خطا مواجه شد."
                    );
                }

                return;
            }

            if (!data.success) {
                showMessage(
                    data.message || "ذخیره اطلاعات انجام نشد."
                );

                return;
            }

            showMessage(
                data.message || "اطلاعات با موفقیت ذخیره شد.",
                "success"
            );

            if (intent === "continue") {
                window.location.href = data.redirect || "/company/step4";
            }

        } catch (error) {
            console.error("Company step 3 save error:", error);

            showMessage(
                "ارتباط با سرور برقرار نشد. اتصال اینترنت و وضعیت سرور را بررسی کنید."
            );
        } finally {
            setSavingState(false);
        }
    }

    function initialize() {
        if (technicalTeamSize) {
            technicalTeamSize.addEventListener("input", () => {
                const value = digits(technicalTeamSize.value).trim();
                const error = form.querySelector(
                    '[data-error="technical_team_size"]'
                );

                if (!value || /^\d+$/.test(value)) {
                    if (error) error.textContent = "";
                    technicalTeamSize.removeAttribute("aria-invalid");
                } else {
                    if (error) {
                        error.textContent = "فقط عدد وارد کنید.";
                        error.style.color = "var(--danger)";
                    }

                    technicalTeamSize.setAttribute("aria-invalid", "true");
                }
            });
        }

        if (certificateFiles) {
            certificateFiles.addEventListener("change", () => {
                clearMessage();
                const error = form.querySelector(
                    '[data-error="certificate_files"]'
                );

                if (error) error.textContent = "";
            });
        }

        document.addEventListener(
            "click",
            (event) => {
                const draftButton = event.target.closest("#saveDraft");

                const nextButton = event.target.closest("#nextStep");

                if (draftButton) {
                    event.preventDefault();
                    event.stopPropagation();
                    event.stopImmediatePropagation();

                    saveStep("draft");
                    return;
                }

                if (nextButton) {
                    event.preventDefault();
                    event.stopPropagation();
                    event.stopImmediatePropagation();

                    saveStep("continue");
                }
            },
            true
        );

        document.addEventListener(
            "submit",
            (event) => {
                if (event.target !== form) return;

                event.preventDefault();
                event.stopPropagation();
                event.stopImmediatePropagation();

                saveStep("continue");
            },
            true
        );
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initialize, {
            once: true,
        });
    } else {
        initialize();
    }
})();
