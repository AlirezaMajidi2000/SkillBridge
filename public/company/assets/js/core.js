
(() => {
    "use strict";

    const $ = (selector) => document.querySelector(selector);
    const $$ = (selector) => [...document.querySelectorAll(selector)];

    const domainFallback = [
        ["AI_ML", "هوش مصنوعی و یادگیری ماشین"],
        ["SOFTWARE_IT", "نرم‌افزار و فناوری اطلاعات"],
        ["IOT_SMART_SYSTEMS", "اینترنت اشیا و سامانه‌های هوشمند"],
        ["ELECTRONICS_HARDWARE", "الکترونیک و سخت‌افزار"],
        ["ROBOTICS_AUTOMATION", "رباتیک و اتوماسیون"],
        ["ADVANCED_MATERIALS_NANO", "مواد پیشرفته و نانوفناوری"],
        ["BIOTECH_MEDICAL", "زیست‌فناوری و فناوری پزشکی"],
        ["ENERGY_ENVIRONMENT", "انرژی و محیط زیست"],
        ["CHEMICAL_PROCESS", "فناوری‌های شیمیایی و فرایندی"],
        ["AGRI_FOOD", "کشاورزی و صنایع غذایی"],
        ["ADVANCED_MANUFACTURING", "ساخت و تولید پیشرفته"],
        ["OTHER", "سایر"],
    ];

    const development = [
        ["IDEA_RESEARCH", "ایده و تحقیق"],
        ["LAB_SAMPLE", "نمونه آزمایشگاهی"],
        ["PROTOTYPE", "نمونه اولیه"],
        ["READY_COMMERCIALIZATION", "آماده تجاری‌سازی"],
        ["COMMERCIAL_SALES", "دارای فروش تجاری"],
    ];

    const state = {
        fields: {},
        products: [],
        secondary_domains: [],
        team_specialties: [],
        specialist_needs: [],
        collaboration_types: [],
        company_offerings: [],
        files: {},
        step: 1,
    };

    const rules = {
        logo_file_id: {
            count: 1,
            size: 5,
            types: ["image/png", "image/jpeg", "image/webp"],
        },
        innovation_proof: {
            count: 1,
            size: 10,
            types: ["application/pdf", "image/jpeg", "image/png"],
        },
        certificate_files: {
            count: 5,
            size: 10,
            types: ["application/pdf", "image/jpeg", "image/png"],
        },
        brochure_file_id: {
            count: 1,
            size: 15,
            types: ["application/pdf"],
        },
        image_file_ids: {
            count: 5,
            size: 5,
            types: ["image/jpeg", "image/png", "image/webp"],
        },
    };

    function digits(value) {
        return String(value ?? "")
            .replace(/[۰-۹]/g, (d) => "۰۱۲۳۴۵۶۷۸۹".indexOf(d))
            .replace(/[٠-٩]/g, (d) => "٠١٢٣٤٥٦٧٨٩".indexOf(d));
    }

    function esc(value) {
        return String(value ?? "").replace(
            /[&<>"']/g,
            (char) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[char],
        );
    }

    function clearMessage() {
        const el = $("#formMessage");

        if (!el) return;

        el.textContent = "";
        el.className = "form-message";
    }

    function message(msg, type = "error") {
        if (typeof msg !== "string" || !msg.trim()) return;

        const el = $("#formMessage");

        if (!el) return;

        el.textContent = msg;
        el.className = `form-message show ${type}`;

        el.scrollIntoView({
            behavior: "smooth",
            block: "nearest",
        });
    }

    function opts(el, items) {
        if (!el) return;

        el.innerHTML =
            '<option value="">انتخاب کنید</option>' +
            items
                .map(
                    ([value, title]) =>
                        `<option value="${esc(value)}">${esc(title)}</option>`,
                )
                .join("");
    }

    function checkboxes(el, items, key, max) {
        if (!el) return;

        el.innerHTML = items
            .map(
                ([value, title]) => `
                    <label class="choice">
                        <input
                            type="checkbox"
                            name="${key}"
                            value="${esc(value)}"
                        >
                        <span>${esc(title)}</span>
                    </label>
                `,
            )
            .join("");

        el.addEventListener("change", (event) => {
            if (!event.target.matches('input[type="checkbox"]')) return;

            const checked = el.querySelectorAll(
                'input[type="checkbox"]:checked',
            );

            if (checked.length > max) {
                event.target.checked = false;
                message(`حداکثر ${max} گزینه مجاز است.`);
            }

            syncArrays();
        });
    }

    function collect() {
        const fields = { ...state.fields };

        $$("#companyForm input:not([type=file]):not([type=checkbox]):not([type=radio]), #companyForm select, #companyForm textarea")
            .forEach((el) => {
                if (el.name) {
                    fields[el.name] = el.value;
                }
            });

        $$("#companyForm input[type=radio]:checked").forEach((el) => {
            fields[el.name] = el.value;
        });

        return fields;
    }

    function syncArrays() {
        for (const key of [
            "secondary_domains",
            "team_specialties",
            "specialist_needs",
            "collaboration_types",
            "company_offerings",
        ]) {
            state[key] = $$(`input[name="${key}"]:checked`).map(
                (el) => el.value,
            );
        }
    }

    function detectStep() {
        if ($("#company_name")) return 1;
        if ($("#main_domain")) return 2;
        if ($("#technical_team_size")) return 3;
        if ($("#no_current_need") || $$('input[name="no_current_need"]').length)
            return 4;

        return 1;
    }

    function showReferenceHint(id, text) {
        const el = $("#" + id);

        if (!el || el.querySelector('input[type="checkbox"]')) return;

        el.innerHTML = `<p class="hint">${esc(text)}</p>`;
    }

    function setupLocalLists() {
        if ($("#main_domain")) {
            opts($("#main_domain"), domainFallback);
        }

        if ($("#development_stage")) {
            opts($("#development_stage"), development);
        }

        if ($("#secondary_domains")) {
            checkboxes(
                $("#secondary_domains"),
                domainFallback,
                "secondary_domains",
                5,
            );
        }

        /*
         * فهرست تخصص‌ها، نوع همکاری و ظرفیت‌های قابل ارائه
         * در HTML ارسالی گزینه مشخصی ندارند.
         * بنابراین گزینه‌ای به‌صورت حدسی اضافه نمی‌کنیم.
         */
        showReferenceHint(
            "team_specialties",
            "فهرست تخصص‌ها هنوز به داده‌های محلی متصل نشده است.",
        );

        showReferenceHint(
            "collaboration_types",
            "فهرست انواع همکاری هنوز به داده‌های محلی متصل نشده است.",
        );

        showReferenceHint(
            "company_offerings",
            "فهرست ظرفیت‌های قابل ارائه هنوز به داده‌های محلی متصل نشده است.",
        );
    }

    function setupExistingCheckboxes() {
        const groups = [
            {
                name: "specialist_needs",
                max: 8,
            },
        ];

        groups.forEach(({ name, max }) => {
            $$(`input[name="${name}"]`).forEach((el) => {
                el.addEventListener("change", () => {
                    const checked = $$(
                        `input[name="${name}"]:checked`,
                    );

                    if (checked.length > max) {
                        el.checked = false;
                        message(`حداکثر ${max} گزینه مجاز است.`);
                    }

                    syncArrays();
                });
            });
        });
    }

    function setupFileInputs() {
        $$('input[type="file"]').forEach((el) => {
            el.addEventListener("change", () => fileChanged(el));
        });
    }

    function fileChanged(el) {
        const rule = rules[el.id];

        if (!rule) return;

        const files = [...el.files];

        const invalid =
            files.length > rule.count ||
            files.some(
                (file) =>
                    !rule.types.includes(file.type) ||
                    file.size > rule.size * 1048576,
            );

        if (invalid) {
            message(
                `فایل انتخاب‌شده با محدودیت تعداد، فرمت یا حجم این بخش مطابقت ندارد.`,
            );

            el.value = "";
            delete state.files[el.id];

            const label = $("#" + el.id + "Name");

            if (label) {
                label.textContent = "فایلی انتخاب نشده است";
            }

            if (el.id === "certificate_files") {
                renderCertificateMeta();
            }

            return;
        }

        if (files.length) {
            state.files[el.id] = files;
        } else {
            delete state.files[el.id];
        }

        const label = $("#" + el.id + "Name");

        if (label) {
            label.textContent =
                files.map((file) => file.name).join("، ") ||
                "فایلی انتخاب نشده است";
        }

        if (el.id === "certificate_files") {
            renderCertificateMeta();
        }
    }


    function renderCertificateMeta() {
        const el = $("#certificateMeta");

        if (!el) return;

        const files = state.files.certificate_files || [];

        el.innerHTML = files
            .map(
                (_, index) => `
                    <div class="certificate-row">
                        <div class="field">
                            <input
                                aria-label="عنوان مدرک ${index + 1}"
                                placeholder="عنوان کوتاه مدرک"
                                data-certificate-field="title"
                            >
                            <small class="field-error"></small>
                        </div>

                        <div class="field">
                            <input
                                aria-label="مرجع صادرکننده ${index + 1}"
                                placeholder="مرجع صادرکننده"
                                data-certificate-field="issuer"
                            >
                            <small class="field-error"></small>
                        </div>

                        <div class="field">
                            <input
                                aria-label="تاریخ انقضا ${index + 1}"
                                placeholder="تاریخ انقضا (در صورت وجود)"
                                data-certificate-field="expiry"
                            >
                            <small class="field-error"></small>
                        </div>
                    </div>
                `,
            )
            .join("");

        // اعتبارسنجی فیلدهای داینامیک
        el.querySelectorAll(".certificate-row").forEach((row) => {
            const fields = [
                {
                    name: "title",
                    pattern: regexPatterns.organ,
                },
                {
                    name: "issuer",
                    pattern: regexPatterns.organ,
                },
                {
                    name: "expiry",
                    pattern: regexPatterns.duration,
                },
            ];

            fields.forEach(({ name, pattern }) => {
                const input = row.querySelector(
                    `[data-certificate-field="${name}"]`
                );

                const error = input.nextElementSibling;

                input.addEventListener("input", () => {
                    const value = input.value.trim();

                    // این سه فیلد در حال حاضر اختیاری هستند.
                    const isValid = value === "" || validateInput(value, pattern);

                    if (!isValid) {
                        error.textContent = "ورودی نامعتبر";
                        error.style.color = "var(--danger)";
                        input.setAttribute("aria-invalid", "true");
                    } else {
                        error.textContent = "";
                        input.removeAttribute("aria-invalid");
                    }
                });
            });
        });
    }


    function renderOfferings() {
        const el = $("#offeringsList");

        if (!el) return;

        el.innerHTML = state.products
            .map(
                (product, index) => `
                    <article class="offering-card">
                        <div>
                            <b>${esc(product.offering_name)}</b>
                            <small>
                                ${
                                    product.offering_type === "PRODUCT"
                                        ? "محصول"
                                        : "خدمت"
                                }
                                ${
                                    product.offering_description
                                        ? " · " +
                                          esc(product.offering_description)
                                        : ""
                                }
                            </small>
                        </div>

                        <div class="offering-actions">
                            <button
                                type="button"
                                class="text-action"
                                data-edit="${index}"
                            >
                                ویرایش
                            </button>

                            <button
                                type="button"
                                class="text-action danger"
                                data-delete="${index}"
                            >
                                حذف
                            </button>
                        </div>
                    </article>
                `,
            )
            .join("");

        el.querySelectorAll("[data-edit]").forEach((button) => {
            button.onclick = () =>
                editOffering(Number(button.dataset.edit));
        });

        el.querySelectorAll("[data-delete]").forEach((button) => {
            button.onclick = () => {
                if (
                    confirm(
                        "از حذف این محصول/خدمت مطمئن هستید؟",
                    )
                ) {
                    state.products.splice(
                        Number(button.dataset.delete),
                        1,
                    );

                    renderOfferings();
                }
            };
        });
    }

    function editOffering(index = null) {
        if (index === null && state.products.length >= 10) {
            message("حداکثر ۱۰ محصول یا خدمت می‌توانید ثبت کنید.");
            return;
        }

        const product =
            index === null
                ? {
                      offering_name: "",
                      offering_type: "PRODUCT",
                      offering_description: "",
                  }
                : state.products[index];

        const wrap = document.createElement("div");

        wrap.className = "modal-backdrop";

        wrap.innerHTML = `
            <div class="modal" role="dialog" aria-modal="true">
                <h3>
                    ${
                        index === null
                            ? "افزودن محصول یا خدمت"
                            : "ویرایش محصول یا خدمت"
                    }
                </h3>

                <div class="fields-grid">
                    <div class="field full">
                        <label>نام محصول/خدمت *</label>
                        <input
                            id="ofName"
                            maxlength="150"
                            minlength="2"
                            value="${esc(product.offering_name)}"
                        >
                        <small
                            class="field-error ofName"
                            data-error="ofName"
                        ></small>
                    </div>

                    <div class="field full">
                        <label>نوع *</label>
                        <select id="ofType">
                            <option
                                value="PRODUCT"
                                ${
                                    product.offering_type === "PRODUCT"
                                        ? "selected"
                                        : ""
                                }
                            >
                                محصول
                            </option>

                            <option
                                value="SERVICE"
                                ${
                                    product.offering_type === "SERVICE"
                                        ? "selected"
                                        : ""
                                }
                            >
                                خدمت
                            </option>
                        </select>
                    </div>

                    <div class="field full">
                        <label>کاربرد یا توضیح کوتاه</label>
                        <textarea
                            id="ofDesc"
                            maxlength="500"
                        >${esc(product.offering_description || "")}</textarea>
                        <small
                            class="field-error ofDesc"
                            data-error="ofDesc"
                        ></small>
                    </div>
                </div>

                <div class="modal-actions">
                    <button
                        type="button"
                        class="btn btn-ghost"
                        id="ofCancel"
                    >
                        انصراف
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="ofSave"
                    >
                        ثبت مورد
                    </button>
                </div>
            </div>
        `;

        document.body.append(wrap);

        $("#ofCancel").onclick = () => wrap.remove();


        const ofName = $("#ofName");
        const ofDesc = $("#ofDesc");
        const ofNameMsg = $(".ofName");
        const ofDescMsg = $(".ofDesc");

        function showFieldError(input, messageElement, isValid, message = "ورودی نامعتبر") {
            if (!isValid) {
                messageElement.textContent = message;
                messageElement.style.color = "var(--danger)";
                input.setAttribute("aria-invalid", "true");
            } else {
                messageElement.textContent = "";
                input.removeAttribute("aria-invalid");
            }
        }

        // اعتبارسنجی نام محصول هنگام تایپ
        ofName.addEventListener("input", () => {
            const value = ofName.value.trim();
            const isValid = validateInput(value, regexPatterns.offeringName);

            showFieldError(ofName, ofNameMsg, isValid);
        });

        // اعتبارسنجی توضیحات هنگام تایپ
        ofDesc.addEventListener("input", () => {
            const value = ofDesc.value.trim();
            const isValid = validateInput(value, regexPatterns.offeringDescription);

            showFieldError(ofDesc, ofDescMsg, isValid);
        });

        // ثبت محصول یا خدمت
        $("#ofSave").onclick = () => {
            const name = ofName.value.trim();
            const description = ofDesc.value.trim();

            const validName = validateInput(name, regexPatterns.offeringName);
            const validDescription = validateInput(
                description,
                regexPatterns.offeringDescription
            );

            showFieldError(ofName, ofNameMsg, validName);
            showFieldError(ofDesc, ofDescMsg, validDescription);

            if (!validName || !validDescription) {
                return;
            }

            const item = {
                offering_name: name,
                offering_type: $("#ofType").value,
                offering_description: description,
            };

            if (index === null) {
                state.products.push(item);
            } else {
                state.products[index] = item;
            }

            wrap.remove();
            renderOfferings();
        };

    }

    function validNationalId(code) {
        if (/^([0-9])\1{10}$/.test(code)) return false;

        const check = +code[10];
        let sum = 0;

        for (let i = 0; i < 10; i++) {
            sum += +code[i] * (10 - i);
        }

        const remainder = sum % 11;

        return (
            (remainder < 2 && check === remainder) ||
            (remainder >= 2 && check === 11 - remainder)
        );
    }


    function validate(step) {
        clearMessage();

        const fields = collect();

        const inputErrors = [];
        const controlErrors = [];

        const inputError = (field, text) => {
            inputErrors.push({ field, message: text });
        };

        const controlError = (field, text) => {
            controlErrors.push({ field, message: text });
        };

        const requiredInput = (key, title) => {
            if (!String(fields[key] ?? "").trim()) {
                inputError(key, `${title} الزامی است.`);
            }
        };

        const requiredControl = (key, title) => {
            if (!String(fields[key] ?? "").trim()) {
                controlError(key, `${title} الزامی است.`);
            }
        };

        if (step === 1) {
            requiredInput("company_name", "نام شرکت");

            const companyName = (fields.company_name || "").trim();

            if (companyName.length < 2 || companyName.length > 150) {
                inputError(
                    "company_name",
                    "نام شرکت باید ۲ تا ۱۵۰ نویسه باشد."
                );
            }

            // const nationalId = digits(fields.national_id || "");
            //
            // if (
            //     !/^\d{11}$/.test(nationalId) ||
            //     !validNationalId(nationalId)
            // ) {
            //     inputError(
            //         "national_id",
            //         "شناسه ملی باید ۱۱ رقم معتبر با رقم کنترلی صحیح باشد."
            //     );
            // }

            requiredInput("establishment_year", "سال تأسیس");

            const year = +digits(fields.establishment_year);

            if (!Number.isInteger(year) || year < 1300 || year > 1405) {
                inputError(
                    "establishment_year",
                    "سال تأسیس باید از ۱۳۰۰ تا سال جاری باشد."
                );
            }

            requiredControl("province_id", "استان");
            requiredControl("city_id", "شهر");
            requiredControl("innovation_status", "وضعیت تأییدیه");

            requiredInput("ceo_name", "نام مدیرعامل");
            requiredInput("contact_mobile", "شماره همراه رابط");
            requiredInput("company_email", "ایمیل رسمی شرکت");

            if (
                !/^[\u0600-\u06FF\s‌]{2,100}$/.test(
                    fields.ceo_name || ""
                )
            ) {
                inputError(
                    "ceo_name",
                    "نام مدیرعامل باید ۲ تا ۱۰۰ نویسه و شامل حروف فارسی باشد."
                );
            }

            const mobile = digits(fields.contact_mobile || "")
                .replace(/[\s()-]/g, "")
                .replace(/^\+98/, "0");

            if (!/^09\d{9}$/.test(mobile)) {
                inputError(
                    "contact_mobile",
                    "شماره همراه باید ۱۱ رقم و با ۰۹ شروع شود."
                );
            }

            if (
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
                    fields.company_email || ""
                )
            ) {
                inputError(
                    "company_email",
                    "ایمیل رسمی معتبر نیست."
                );
            }

            if (
                fields.website_url &&
                !/^https?:\/\/.+/i.test(fields.website_url)
            ) {
                inputError(
                    "website_url",
                    "وب‌سایت باید با http یا https شروع شود."
                );
            }
        }

        if (step === 2) {
            requiredControl("main_domain", "حوزه اصلی فعالیت");
            requiredControl("development_stage", "وضعیت توسعه");

            if (!state.products.length) {
                controlError(
                    "products",
                    "ثبت حداقل یک محصول یا خدمت الزامی است."
                );
            }

            if (state.products.length > 10) {
                controlError(
                    "products",
                    "حداکثر ۱۰ محصول یا خدمت مجاز است."
                );
            }

            if (state.secondary_domains.includes(fields.main_domain)) {
                controlError(
                    "secondary_domains",
                    "حوزه اصلی نباید در حوزه‌های فرعی تکرار شود."
                );
            }
        }

        if (step === 3) {
            requiredInput(
                "technical_team_size",
                "تعداد اعضای تیم تخصصی"
            );

            const count = +digits(fields.technical_team_size);

            if (
                !Number.isInteger(count) ||
                count < 1 ||
                count > 100000
            ) {
                inputError(
                    "technical_team_size",
                    "تعداد اعضای تیم باید عدد صحیح بین ۱ تا ۱۰۰٬۰۰۰ باشد."
                );
            }

            if (
                state.team_specialties.length < 1 ||
                state.team_specialties.length > 8
            ) {
                controlError(
                    "team_specialties",
                    "حداقل ۱ و حداکثر ۸ تخصص برای تیم انتخاب کنید."
                );
            }
        }

        if (step === 4) {
            requiredControl("no_current_need", "وضعیت نیاز تخصصی");

            if (fields.no_current_need === "false") {
                if (
                    state.specialist_needs.length < 1 ||
                    state.specialist_needs.length > 8
                ) {
                    controlError(
                        "specialist_needs",
                        "در صورت داشتن نیاز، حداقل ۱ و حداکثر ۸ زمینه نیاز انتخاب کنید."
                    );
                }

                const description = (
                    fields.need_description || ""
                ).trim();

                if (
                    description.length < 30 ||
                    description.length > 800
                ) {
                    inputError(
                        "need_description",
                        "شرح نیاز باید بین ۳۰ تا ۸۰۰ نویسه باشد."
                    );
                }

                if (!state.collaboration_types.length) {
                    controlError(
                        "collaboration_types",
                        "حداقل یک نوع همکاری انتخاب کنید."
                    );
                }
            }

            if (state.company_offerings.length > 8) {
                controlError(
                    "company_offerings",
                    "حداکثر ۸ ظرفیت قابل ارائه مجاز است."
                );
            }

            requiredControl(
                "share_with_experts",
                "اجازه معرفی اطلاعات به متخصصان"
            );
        }

        const errors = [];

        if (controlErrors.length || inputErrors.length) {
            errors.push("فرم دارای خطا است.");
        }

        errors.inputErrors = inputErrors;
        errors.controlErrors = controlErrors;

        console.log({
            inputErrors,
            controlErrors,
            fields
        });

        return errors;
    }

    function payload(final = false) {
        state.fields = collect();
        syncArrays();

        return {
            profile_type: "company",
            status: final ? "SUBMITTED" : "DRAFT",
            current_step: state.step,
            company: {
                ...state.fields,
                secondary_domains: state.secondary_domains,
                products: state.products,
                team_specialties: state.team_specialties,
                specialist_needs: state.specialist_needs,
                collaboration_types: state.collaboration_types,
                company_offerings: state.company_offerings,
            },
        };
    }

    function setupDraftButton() {
        const button = $("#saveDraft");

        if (!button) return;

        button.addEventListener("click", () => {
            message(
                "ذخیره پیش‌نویس در نسخه فعلی غیرفعال است؛ ذخیره اطلاعات باید پس از اتصال بک‌اند انجام شود.",
                "error",
            );
        });
    }

    function setupSubmit() {
        const form = $("#companyForm");

        if (!form) return;

        form.addEventListener("submit", (event) => {
            event.preventDefault();

            syncArrays();

            const errors = validate(state.step);

            if (errors.controlErrors.length) {
                message("لطفاً تمام فیلدهای الزامی را تکمیل کنید.");
                return;
            }

            // Input نامعتبر است؛ فرم متوقف می‌شود، اما پیامی نمایش داده نمی‌شود.
            if (errors.length) {
                return;
            }

            const data = payload(true);

            console.log("Company form payload:", data);

            message(
                "اعتبارسنجی این مرحله انجام شد؛ برای ثبت نهایی اطلاعات باید بک‌اند متصل شود.",
                "success",
            );
        });
    }

    function init() {
        if (document.documentElement.dataset.companyFormInitialized) {
            return;
        }

        document.documentElement.dataset.companyFormInitialized = "true";

        state.step = detectStep();

        setupLocalLists();
        setupExistingCheckboxes();
        setupFileInputs();
        setupDraftButton();
        setupSubmit();

        if ($("#addOffering")) {
            $("#addOffering").addEventListener("click", () => {
                editOffering();
            });
        }

        renderOfferings();
        renderCertificateMeta();
        syncArrays();
    }

    window.CompanyForm = {
        init,
        validate,
        payload,
        state,
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
