(() => {
    "use strict";

    const form = document.getElementById("companyForm");
    const companySummary = document.getElementById("company_summary");
    const companySummaryMsg = document.querySelector(".company_summary");

    if (!form) return;

    const initial = window.companyStep2Initial || {};

    if (window.CompanyForm?.state) {
        window.CompanyForm.state.products = Array.isArray(initial.products)
            ? initial.products
            : [];
    }

    function showMessage(message, type = "error") {
        const element = document.getElementById("formMessage");

        if (!element) return;

        element.textContent = message;
        element.className = `form-message show ${type}`;

        element.scrollIntoView({
            behavior: "smooth",
            block: "nearest",
        });
    }

    function clearMessage() {
        const element = document.getElementById("formMessage");

        if (!element) return;

        element.textContent = "";
        element.className = "form-message";
    }

    function restoreSelections() {
        const mainDomain = document.getElementById("main_domain");
        const developmentStage = document.getElementById("development_stage");
        const secondaryDomains = document.getElementById("secondary_domains");

        if (mainDomain) {
            mainDomain.value = mainDomain.dataset.selected || "";
        }

        if (developmentStage) {
            developmentStage.value = developmentStage.dataset.selected || "";
        }

        if (secondaryDomains) {
            let selected = [];

            try {
                selected = JSON.parse(secondaryDomains.dataset.selected || "[]");
            } catch (error) {
                selected = [];
            }

            secondaryDomains
                .querySelectorAll('input[name="secondary_domains"]')
                .forEach((checkbox) => {
                    checkbox.checked = selected.includes(checkbox.value);
                });
        }

        window.CompanyForm?.state && (
            window.CompanyForm.state.secondary_domains =
                secondaryDomains
                    ? [...secondaryDomains.querySelectorAll(
                        'input[name="secondary_domains"]:checked'
                    )].map((checkbox) => checkbox.value)
                    : []
        );
    }

    function validateSummary() {
        const value = companySummary?.value.trim() || "";

        if (value.length < 50 || value.length > 1000) {
            return "معرفی کوتاه شرکت باید بین ۵۰ تا ۱۰۰۰ نویسه باشد.";
        }

        if (
            typeof validateInput === "function" &&
            typeof regexPatterns !== "undefined" && regexPatterns.skillsSummary &&
            !validateInput(value, regexPatterns.skillsSummary)
        ) {
            return "متن معرفی شرکت دارای ورودی نامعتبر است.";
        }

        return null;
    }

    function showServerErrors(data) {
        if (data?.errors) {
            const firstError = Object.values(data.errors).flat()[0];

            if (firstError) {
                showMessage(firstError);
                return;
            }
        }

        showMessage(data?.message || "ذخیره اطلاعات با خطا مواجه شد.");
    }

    async function saveStep(intent, button) {
        clearMessage();

        const isDraft = intent === "draft";

        if (!isDraft) {
            const errors = window.CompanyForm?.validate(2) || [];

            if (errors.length) {
                showMessage(
                    errors[0] ||
                    errors.controlErrors?.[0] ||
                    errors.inputErrors?.[0] ||
                    "لطفاً اطلاعات مرحله دوم را بررسی کنید."
                );

                return;
            }

            const summaryError = validateSummary();

            if (summaryError) {
                showMessage(summaryError);
                companySummary?.focus();
                return;
            }
        }

        const formData = new FormData(form);

        formData.set("_intent", intent);

        formData.delete("secondary_domains");
        formData.delete("secondary_domains[]");
        formData.delete("offerings");

        const selectedDomains = [
            ...document.querySelectorAll(
                'input[name="secondary_domains"]:checked'
            )
        ];

        selectedDomains.forEach((checkbox) => {
            formData.append("secondary_domains[]", checkbox.value);
        });

        const products = window.CompanyForm?.state?.products || [];

        products.forEach((product, index) => {
            formData.append(
                `offerings[${index}][offering_name]`,
                product.offering_name || ""
            );

            formData.append(
                `offerings[${index}][offering_type]`,
                product.offering_type || "PRODUCT"
            );

            formData.append(
                `offerings[${index}][offering_description]`,
                product.offering_description || ""
            );
        });

        const originalText = button?.textContent;

        if (button) {
            button.disabled = true;
            button.textContent = "در حال ذخیره...";
        }

        try {
            const response = await fetch(form.dataset.saveUrl, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                showServerErrors(data);
                return;
            }

            showMessage(
                data.message ||
                (isDraft
                    ? "پیش‌نویس با موفقیت ذخیره شد."
                    : "اطلاعات مرحله دوم با موفقیت ذخیره شد."),
                "success"
            );

            if (!isDraft) {
                window.location.href = data.redirect || "/company/step3";
                return;
            }

        } catch (error) {
            console.error("Save step 2 error:", error);

            showMessage(
                "ارتباط با سرور برقرار نشد. لطفاً دوباره تلاش کنید."
            );

        } finally {
            if (button) {
                button.disabled = false;
                button.textContent = originalText;
            }
        }
    }

    document.addEventListener("DOMContentLoaded", () => {
        restoreSelections();

        if (companySummary && companySummaryMsg) {
            companySummary.addEventListener("input", () => {
                const value = companySummary.value.trim();

                const valid =
                    value.length >= 50 &&
                    value.length <= 1000 &&
                    (
                        typeof validateInput !== "function" ||
                        !typeof regexPatterns !== "undefined" && regexPatterns.skillsSummary ||
                        validateInput(value, regexPatterns.skillsSummary)
                    );

                if (!valid) {
                    companySummaryMsg.textContent = "معرفی شرکت باید بین ۵۰ تا ۱۰۰۰ نویسه و معتبر باشد.";
                    companySummaryMsg.style.color = "var(--danger)";
                } else {
                    companySummaryMsg.textContent = "";
                }
            });
        }

        const draftButton = document.getElementById("saveDraft");

        if (draftButton) {
            const newDraftButton = draftButton.cloneNode(true);

            draftButton.replaceWith(newDraftButton);

            newDraftButton.addEventListener("click", () => {
                saveStep("draft", newDraftButton);
            });
        }

        const nextButton = document.getElementById("nextStep");

        if (nextButton) {
            nextButton.addEventListener("click", (event) => {
                event.preventDefault();

                saveStep("continue", nextButton);
            });
        }

        form.addEventListener("submit", (event) => {
            event.preventDefault();
        });
    });
})();
