document.addEventListener("DOMContentLoaded", () => {
    const table = document.querySelector(".applications-table");
    const tableBody = table?.querySelector("tbody");

    const searchInput = document.querySelector(".datatable-search");
    const limitSelect = document.querySelector(".datatable-limit");
    const infoElement = document.querySelector(".datatable-info");
    const paginationElement = document.querySelector(".datatable-pagination");

    if (!table || !tableBody) return;

    // =========================================
    // 01. Initial Data
    // =========================================

    let specialists = Array.isArray(window.companySuggestedSpecialists)
        ? window.companySuggestedSpecialists
        : [];

    const storeUrl = table.dataset.storeUrl;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const specialtyLabels = {
        MECHANICAL: "مهندسی مکانیک",
        ELECTRICAL_ELECTRONICS: "مهندسی برق و الکترونیک",
        COMPUTER_SOFTWARE: "مهندسی کامپیوتر و نرم‌افزار",
        AI_DATA_SCIENCE: "هوش مصنوعی و علم داده",
        MATERIALS_METALLURGY: "مواد و متالورژی",
        CHEMICAL_PROCESS: "مهندسی شیمی و فرایند",
        BIOTECHNOLOGY: "زیست‌فناوری",
        MEDICAL_EQUIPMENT: "تجهیزات پزشکی",
        ENERGY_ENVIRONMENT: "انرژی و محیط زیست",
        ROBOTICS_CONTROL: "رباتیک و کنترل",
        AGRI_FOOD: "کشاورزی و صنایع غذایی",
        TECH_MANAGEMENT: "مدیریت فناوری",
        INDUSTRIAL_DESIGN: "طراحی صنعتی",
        OTHER: "سایر"
    };

    let currentPage = 1;
    let rowsPerPage = Number(limitSelect?.value) || 5;

    let sortField = "name";
    let sortDirection = "asc";

    const collator = new Intl.Collator("fa");

    // =========================================
    // 02. General Helpers
    // =========================================

    function toPersianNumber(value) {
        return String(value).replace(
            /\d/g,
            digit => "۰۱۲۳۴۵۶۷۸۹"[digit]
        );
    }

    function toEnglishNumber(value) {
        return String(value)
            .replace(/[۰-۹]/g, digit =>
                "۰۱۲۳۴۵۶۷۸۹".indexOf(digit)
            )
            .replace(/[٠-٩]/g, digit =>
                "٠١٢٣٤٥٦٧٨٩".indexOf(digit)
            );
    }

    function getSpecialtyLabel(specialty) {
        return specialtyLabels[specialty] || specialty || "ثبت نشده";
    }

    function getSpecialistName(specialist) {
        return String(specialist.name || "بدون نام");
    }

    function getFilteredSpecialists() {
        const searchTerm = searchInput?.value
            .trim()
            .toLowerCase() || "";

        let result = specialists.filter(specialist => {
            const searchableText = [
                specialist.name,
                specialist.specialty,
                getSpecialtyLabel(specialist.specialty)
            ].join(" ").toLowerCase();

            return searchableText.includes(searchTerm);
        });

        if (sortField) {
            result.sort((a, b) => {
                let firstValue = a[sortField] || "";
                let secondValue = b[sortField] || "";

                if (sortField === "specialty") {
                    firstValue = getSpecialtyLabel(firstValue);
                    secondValue = getSpecialtyLabel(secondValue);
                }

                const comparison = collator.compare(
                    String(firstValue),
                    String(secondValue)
                );

                return sortDirection === "asc"
                    ? comparison
                    : -comparison;
            });
        }

        return result;
    }

    // =========================================
    // 03. Table Rendering
    // =========================================

    function renderTable() {
        const filteredSpecialists = getFilteredSpecialists();

        const totalItems = filteredSpecialists.length;

        const totalPages = Math.max(
            1,
            Math.ceil(totalItems / rowsPerPage)
        );

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const startIndex = (currentPage - 1) * rowsPerPage;

        const visibleSpecialists = filteredSpecialists.slice(
            startIndex,
            startIndex + rowsPerPage
        );

        tableBody.innerHTML = "";

        if (visibleSpecialists.length === 0) {
            const row = document.createElement("tr");

            row.innerHTML = `
                <td colspan="4" class="empty-table">
                    متخصص پیشنهادی برای نمایش وجود ندارد.
                </td>
            `;

            tableBody.appendChild(row);
        } else {
            visibleSpecialists.forEach((specialist, index) => {
                const row = document.createElement("tr");

                const rowNumber = startIndex + index + 1;

                const numberCell = document.createElement("td");
                numberCell.textContent = toPersianNumber(rowNumber);

                const nameCell = document.createElement("td");
                nameCell.textContent = getSpecialistName(specialist);

                const specialtyCell = document.createElement("td");
                specialtyCell.textContent = getSpecialtyLabel(
                    specialist.specialty
                );

                const actionsCell = document.createElement("td");

                const actions = document.createElement("div");
                actions.className = "actions";

                // View button
                const viewButton = document.createElement("button");

                viewButton.type = "button";
                viewButton.className = "action";
                viewButton.dataset.action = "view";
                viewButton.dataset.id = specialist.id;
                viewButton.title = "مشاهده متخصص";
                viewButton.setAttribute(
                    "aria-label",
                    "مشاهده متخصص"
                );

                viewButton.innerHTML = `
                    <i class="fa-light fa-eye"></i>
                `;

                // Schedule button
                const scheduleButton = document.createElement("button");

                scheduleButton.type = "button";
                scheduleButton.className = "action";
                scheduleButton.dataset.action = "schedule";
                scheduleButton.dataset.id = specialist.id;
                scheduleButton.title = "تعیین زمان مصاحبه";
                scheduleButton.setAttribute(
                    "aria-label",
                    "تعیین زمان مصاحبه"
                );

                scheduleButton.innerHTML = `
                    <i class="fa-light fa-calendar-clock"></i>
                `;

                // Remove button
                const removeButton = document.createElement("button");

                removeButton.type = "button";
                removeButton.className = "action";
                removeButton.dataset.action = "remove";
                removeButton.dataset.id = specialist.id;
                removeButton.title = "حذف از فهرست";
                removeButton.setAttribute(
                    "aria-label",
                    "حذف از فهرست"
                );

                removeButton.innerHTML = `
                    <i class="fa-light fa-trash"></i>
                `;

                actions.appendChild(viewButton);
                actions.appendChild(scheduleButton);
                actions.appendChild(removeButton);

                actionsCell.appendChild(actions);

                row.appendChild(numberCell);
                row.appendChild(nameCell);
                row.appendChild(specialtyCell);
                row.appendChild(actionsCell);

                tableBody.appendChild(row);
            });
        }

        renderPagination(totalPages, totalItems);
    }

    // =========================================
    // 04. Pagination
    // =========================================

    function renderPagination(totalPages, totalItems) {
        if (!paginationElement || !infoElement) return;

        const startItem = totalItems === 0
            ? 0
            : (currentPage - 1) * rowsPerPage + 1;

        const endItem = Math.min(
            currentPage * rowsPerPage,
            totalItems
        );

        infoElement.textContent =
            `نمایش ${toPersianNumber(startItem)} تا ` +
            `${toPersianNumber(endItem)} از ` +
            `${toPersianNumber(totalItems)} متخصص`;

        paginationElement.innerHTML = "";

        if (totalItems === 0) return;

        function createPageButton(
            label,
            page,
            disabled = false,
            active = false
        ) {
            const button = document.createElement("button");

            button.type = "button";
            button.className = active ? "active" : "";
            button.textContent = label;
            button.disabled = disabled;

            button.addEventListener("click", () => {
                currentPage = page;
                renderTable();
            });

            paginationElement.appendChild(button);
        }

        createPageButton(
            "قبلی",
            currentPage - 1,
            currentPage === 1
        );

        for (let page = 1; page <= totalPages; page++) {
            createPageButton(
                toPersianNumber(page),
                page,
                false,
                page === currentPage
            );
        }

        createPageButton(
            "بعدی",
            currentPage + 1,
            currentPage === totalPages
        );
    }

    // =========================================
    // 05. Search and Sorting
    // =========================================

    searchInput?.addEventListener("input", () => {
        currentPage = 1;
        renderTable();
    });

    limitSelect?.addEventListener("change", () => {
        rowsPerPage = Number(limitSelect.value) || 5;
        currentPage = 1;
        renderTable();
    });

    table.querySelectorAll("th[data-sort]").forEach(header => {
        header.style.cursor = "pointer";

        header.addEventListener("click", () => {
            const field = header.dataset.sort;

            if (!field) return;

            if (sortField === field) {
                sortDirection = sortDirection === "asc"
                    ? "desc"
                    : "asc";
            } else {
                sortField = field;
                sortDirection = "asc";
            }

            currentPage = 1;
            renderTable();
        });
    });

    // =========================================
    // 06. Table Actions
    // =========================================

    tableBody.addEventListener("click", event => {
        const actionButton = event.target.closest("[data-action]");

        if (!actionButton) return;

        const specialistId = Number(actionButton.dataset.id);
        const action = actionButton.dataset.action;

        const specialist = specialists.find(
            item => Number(item.id) === specialistId
        );

        if (!specialist) return;

        if (action === "view") {
            showSpecialistDetails(specialist);
        }

        if (action === "schedule") {
            openInterviewCalendar(specialist);
        }

        if (action === "remove") {
            removeSpecialistFromList(specialist);
        }
    });

    // =========================================
    // 07. View Specialist Details
    // =========================================

    function formatInterviewDateTime(value) {
        if (!value) return "ثبت نشده";

        const normalizedValue = String(value).replace(" ", "T");

        const date = new Date(normalizedValue);

        if (Number.isNaN(date.getTime())) {
            return value;
        }

        return new Intl.DateTimeFormat(
            "fa-IR-u-ca-persian",
            {
                year: "numeric",
                month: "long",
                day: "numeric",
                hour: "2-digit",
                minute: "2-digit"
            }
        ).format(date);
    }

    function showSpecialistDetails(specialist) {
        const interviews = Array.isArray(specialist.interviews)
            ? specialist.interviews
            : [];

        let details =
            `نام متخصص: ${getSpecialistName(specialist)}\n` +
            `تخصص اصلی: ${getSpecialtyLabel(specialist.specialty)}\n\n` +
            `------------------------------\n` +
            `زمان‌های تعیین‌شده مصاحبه\n` +
            `------------------------------\n\n`;

        if (interviews.length === 0) {
            details += "هنوز زمانی برای مصاحبه تعیین نشده است.";
        } else {
            interviews.forEach((interview, index) => {
                details +=
                    `مصاحبه ${toPersianNumber(index + 1)}\n` +
                    `تاریخ و ساعت: ${formatInterviewDateTime(
                        interview.scheduled_at
                    )}\n`;

                if (interview.company_message) {
                    details +=
                        `پیام شرکت: ${interview.company_message}\n`;
                }

                details += "\n";
            });
        }

        alert(details);
    }

    // =========================================
    // 08. Remove Specialist From Current List
    // =========================================

    function removeSpecialistFromList(specialist) {
        const confirmed = confirm(
            `آیا می‌خواهید «${getSpecialistName(specialist)}» ` +
            `را از فهرست متخصصان پیشنهادی حذف کنید؟\n\n` +
            `این عملیات اطلاعات متخصص را از سامانه حذف نمی‌کند.`
        );

        if (!confirmed) return;

        specialists = specialists.filter(
            item => Number(item.id) !== Number(specialist.id)
        );

        renderTable();
    }

    // =========================================
    // 09. Jalali Calendar Helpers
    // =========================================

    const persianDateFormatter = new Intl.DateTimeFormat(
        "en-US-u-ca-persian",
        {
            year: "numeric",
            month: "numeric",
            day: "numeric"
        }
    );

    function getPersianParts(date) {
        const parts = persianDateFormatter.formatToParts(date);

        const result = {};

        parts.forEach(part => {
            if (part.type !== "literal") {
                result[part.type] = Number(
                    toEnglishNumber(part.value)
                );
            }
        });

        return {
            year: result.year,
            month: result.month,
            day: result.day
        };
    }

    function jalaliToGregorian(year, month, day) {
        let dayOffset = 0;

        if (month <= 6) {
            dayOffset = (month - 1) * 31 + day - 1;
        } else if (month <= 11) {
            dayOffset = 186 + (month - 7) * 30 + day - 1;
        } else {
            dayOffset = 336 + day - 1;
        }

        const approximateDate = new Date(
            year + 621,
            2,
            20 + dayOffset,
            12
        );

        for (let offset = -5; offset <= 5; offset++) {
            const date = new Date(approximateDate);

            date.setDate(date.getDate() + offset);

            const parts = getPersianParts(date);

            if (
                parts.year === year &&
                parts.month === month &&
                parts.day === day
            ) {
                return date;
            }
        }

        return null;
    }

    function getMonthDays(year, month) {
        let days = 0;

        for (let day = 1; day <= 31; day++) {
            if (!jalaliToGregorian(year, month, day)) {
                break;
            }

            days++;
        }

        return days;
    }

    function getWeekDay(year, month, day) {
        const date = jalaliToGregorian(year, month, day);

        if (!date) return 0;

        return (date.getDay() + 1) % 7;
    }

    function formatJalaliDate(year, month, day) {
        return [
            toPersianNumber(year),
            toPersianNumber(String(month).padStart(2, "0")),
            toPersianNumber(String(day).padStart(2, "0"))
        ].join("/");
    }

    function getTodayJalali() {
        return getPersianParts(new Date());
    }

    function isPastDate(year, month, day) {
        const selectedDate = jalaliToGregorian(
            year,
            month,
            day
        );

        if (!selectedDate) return true;

        const today = new Date();

        today.setHours(0, 0, 0, 0);
        selectedDate.setHours(0, 0, 0, 0);

        return selectedDate < today;
    }

    function getGregorianDateTime(year, month, day, hour, minute) {
        const date = jalaliToGregorian(year, month, day);

        if (!date) return null;

        const yearValue = date.getFullYear();
        const monthValue = String(date.getMonth() + 1).padStart(2, "0");
        const dayValue = String(date.getDate()).padStart(2, "0");

        return (
            `${yearValue}-${monthValue}-${dayValue} ` +
            `${hour}:${minute}`
        );
    }

    const persianMonths = [
        "فروردین",
        "اردیبهشت",
        "خرداد",
        "تیر",
        "مرداد",
        "شهریور",
        "مهر",
        "آبان",
        "آذر",
        "دی",
        "بهمن",
        "اسفند"
    ];

    const weekDays = [
        "ش",
        "ی",
        "د",
        "س",
        "چ",
        "پ",
        "ج"
    ];

    // =========================================
    // 10. Calendar Elements
    // =========================================

    const calendarDialog = document.createElement("dialog");

    calendarDialog.className = "interview-calendar-backdrop";

    document.body.appendChild(calendarDialog);

    let activeSpecialist = null;

    let calendarYear;
    let calendarMonth;

    let selectedDay = null;

    // =========================================
    // 11. Calendar Markup
    // =========================================

    function createCalendarMarkup() {
        calendarDialog.innerHTML = `
            <div class="interview-calendar-header">

                <div>
                    <span class="interview-calendar-title">
                        تعیین زمان مصاحبه
                    </span>

                    <span class="interview-calendar-company"></span>
                </div>

                <button
                    type="button"
                    class="interview-calendar-close"
                    aria-label="بستن"
                >
                    <i class="fa-light fa-xmark"></i>
                </button>

            </div>

            <div class="interview-calendar-body">

                <div class="interview-calendar-month">

                    <button
                        type="button"
                        class="interview-calendar-prev"
                        aria-label="ماه قبل"
                    >
                        <i class="fa-light fa-chevron-right"></i>
                    </button>

                    <div class="interview-calendar-month-label"></div>

                    <button
                        type="button"
                        class="interview-calendar-next"
                        aria-label="ماه بعد"
                    >
                        <i class="fa-light fa-chevron-left"></i>
                    </button>

                </div>

                <div class="interview-calendar-weekdays">
                    ${weekDays.map(day => `
                        <div class="interview-calendar-weekday">
                            ${day}
                        </div>
                    `).join("")}
                </div>

                <div class="interview-calendar-grid"></div>

                <div class="interview-calendar-time">

                    <div class="interview-calendar-time-title">
                        <i class="fa-light fa-clock"></i>
                        انتخاب ساعت مصاحبه
                    </div>

                    <div class="interview-calendar-time-fields">

                        <div class="interview-calendar-time-field">
                            <label for="interviewHour">ساعت</label>

                            <select id="interviewHour">
                                ${Array.from({ length: 24 }, (_, i) => `
                                    <option value="${String(i).padStart(2, "0")}">
                                        ${toPersianNumber(
            String(i).padStart(2, "0")
        )}
                                    </option>
                                `).join("")}
                            </select>
                        </div>

                        <span class="interview-calendar-time-separator">
                            :
                        </span>

                        <div class="interview-calendar-time-field">
                            <label for="interviewMinute">دقیقه</label>

                            <select id="interviewMinute">
                                ${Array.from({ length: 12 }, (_, i) => {
            const minute = String(i * 5)
                .padStart(2, "0");

            return `
                                        <option value="${minute}">
                                            ${toPersianNumber(minute)}
                                        </option>
                                    `;
        }).join("")}
                            </select>
                        </div>

                    </div>

                </div>

                <div class="interview-calendar-selected">
                    <i class="fa-light fa-calendar-check"></i>

                    <span class="interview-calendar-selected-text">
                        ابتدا یک تاریخ انتخاب کنید.
                    </span>
                </div>

                <div class="interview-calendar-error"></div>

                <div class="interview-calendar-actions">

                    <button
                        type="button"
                        class="interview-calendar-cancel"
                    >
                        انصراف
                    </button>

                    <button
                        type="button"
                        class="interview-calendar-confirm"
                        disabled
                    >
                        ثبت زمان مصاحبه
                    </button>

                </div>

            </div>
        `;
    }

    createCalendarMarkup();

    // =========================================
    // 12. Calendar Rendering
    // =========================================

    function renderCalendar() {
        const monthLabel = calendarDialog.querySelector(
            ".interview-calendar-month-label"
        );

        const grid = calendarDialog.querySelector(
            ".interview-calendar-grid"
        );

        monthLabel.textContent =
            `${persianMonths[calendarMonth - 1]} ` +
            `${toPersianNumber(calendarYear)}`;

        grid.innerHTML = "";

        const firstDay = getWeekDay(
            calendarYear,
            calendarMonth,
            1
        );

        const daysInMonth = getMonthDays(
            calendarYear,
            calendarMonth
        );

        for (let i = 0; i < firstDay; i++) {
            const emptyCell = document.createElement("div");

            emptyCell.className = "interview-calendar-empty";

            grid.appendChild(emptyCell);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const button = document.createElement("button");

            button.type = "button";
            button.className = "interview-calendar-day";
            button.textContent = toPersianNumber(day);
            button.dataset.day = day;

            const today = getTodayJalali();

            const isToday =
                today.year === calendarYear &&
                today.month === calendarMonth &&
                today.day === day;

            if (isToday) {
                button.classList.add("today");
            }

            if (selectedDay === day) {
                button.classList.add("selected");
            }

            if (isPastDate(calendarYear, calendarMonth, day)) {
                button.disabled = true;
                button.classList.add("disabled");
            }

            button.addEventListener("click", () => {
                selectedDay = day;

                renderCalendar();
                updateSelectedDate();
            });

            grid.appendChild(button);
        }

        updateSelectedDate();
    }

    function updateSelectedDate() {
        const selectedText = calendarDialog.querySelector(
            ".interview-calendar-selected-text"
        );

        const confirmButton = calendarDialog.querySelector(
            ".interview-calendar-confirm"
        );

        if (selectedDay) {
            selectedText.textContent =
                `تاریخ انتخاب‌شده: ${formatJalaliDate(
                    calendarYear,
                    calendarMonth,
                    selectedDay
                )}`;

            confirmButton.disabled = false;
        } else {
            selectedText.textContent =
                "ابتدا یک تاریخ انتخاب کنید.";

            confirmButton.disabled = true;
        }
    }

    function showCalendarError(message) {
        const errorElement = calendarDialog.querySelector(
            ".interview-calendar-error"
        );

        errorElement.textContent = message;
    }

    // =========================================
    // 13. Calendar Navigation
    // =========================================

    calendarDialog.querySelector(
        ".interview-calendar-prev"
    ).addEventListener("click", () => {
        calendarMonth--;

        if (calendarMonth < 1) {
            calendarMonth = 12;
            calendarYear--;
        }

        renderCalendar();
    });

    calendarDialog.querySelector(
        ".interview-calendar-next"
    ).addEventListener("click", () => {
        calendarMonth++;

        if (calendarMonth > 12) {
            calendarMonth = 1;
            calendarYear++;
        }

        renderCalendar();
    });

    // =========================================
    // 14. Open Calendar
    // =========================================

    function openInterviewCalendar(specialist) {
        activeSpecialist = specialist;

        const today = getTodayJalali();

        calendarYear = today.year;
        calendarMonth = today.month;

        selectedDay = null;

        calendarDialog.querySelector(
            ".interview-calendar-company"
        ).textContent = getSpecialistName(specialist);

        calendarDialog.querySelector("#interviewHour").value = "10";

        calendarDialog.querySelector("#interviewMinute").value = "00";

        showCalendarError("");

        renderCalendar();

        if (!calendarDialog.open) {
            calendarDialog.showModal();
        }
    }

    // =========================================
    // 15. Close Calendar
    // =========================================

    calendarDialog.querySelector(
        ".interview-calendar-close"
    ).addEventListener("click", () => {
        calendarDialog.close();
    });

    calendarDialog.querySelector(
        ".interview-calendar-cancel"
    ).addEventListener("click", () => {
        calendarDialog.close();
    });

    calendarDialog.addEventListener("click", event => {
        if (event.target === calendarDialog) {
            calendarDialog.close();
        }
    });

    // =========================================
    // 16. Submit Interview Request
    // =========================================

    calendarDialog.querySelector(
        ".interview-calendar-confirm"
    ).addEventListener("click", async () => {

        if (!activeSpecialist || !selectedDay) {
            return;
        }

        const confirmButton = calendarDialog.querySelector(
            ".interview-calendar-confirm"
        );

        if (!storeUrl || !csrfToken) {
            showCalendarError(
                "اطلاعات لازم برای ارسال درخواست در دسترس نیست."
            );

            return;
        }

        const specialistId = Number(activeSpecialist.id);

        if (!Number.isInteger(specialistId) || specialistId <= 0) {
            showCalendarError(
                "شناسه متخصص معتبر نیست. صفحه را مجدداً بارگذاری کنید."
            );

            return;
        }

        const hour = calendarDialog.querySelector(
            "#interviewHour"
        ).value;

        const minute = calendarDialog.querySelector(
            "#interviewMinute"
        ).value;

        const scheduledAt = getGregorianDateTime(
            calendarYear,
            calendarMonth,
            selectedDay,
            hour,
            minute
        );

        if (!scheduledAt) {
            showCalendarError(
                "تاریخ انتخاب‌شده معتبر نیست."
            );

            return;
        }

        const selectedDateTime = new Date(
            scheduledAt.replace(" ", "T")
        );

        if (
            Number.isNaN(selectedDateTime.getTime()) ||
            selectedDateTime <= new Date()
        ) {
            showCalendarError(
                "زمان مصاحبه باید در آینده باشد."
            );

            return;
        }

        confirmButton.disabled = true;
        confirmButton.textContent = "در حال ثبت...";

        showCalendarError("");

        try {
            const formData = new URLSearchParams();

            formData.append(
                "specialist_id",
                String(specialistId)
            );

            formData.append(
                "scheduled_at",
                `${scheduledAt}:00`
            );

            const response = await fetch(storeUrl, {
                method: "POST",

                credentials: "same-origin",

                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest"
                },

                body: formData.toString()
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                let message = result.message ||
                    "ثبت درخواست مصاحبه با خطا مواجه شد.";

                if (result.errors) {
                    const firstError = Object.values(
                        result.errors
                    )[0];

                    if (firstError?.length) {
                        message = firstError[0];
                    }
                }

                throw new Error(message);
            }

            const specialistName = getSpecialistName(
                activeSpecialist
            );

            const interviewDate = formatJalaliDate(
                calendarYear,
                calendarMonth,
                selectedDay
            );

            // اضافه کردن مصاحبه ثبت‌شده به اطلاعات متخصص
            if (!Array.isArray(activeSpecialist.interviews)) {
                activeSpecialist.interviews = [];
            }

            activeSpecialist.interviews.unshift({
                scheduled_at: result.data?.scheduled_at || scheduledAt,
                company_message: null
            });

            calendarDialog.close();

            alert(
                `درخواست مصاحبه برای متخصص «${specialistName}» ` +
                `با موفقیت ثبت شد.\n\n` +
                `تاریخ: ${interviewDate}\n` +
                `ساعت: ${toPersianNumber(`${hour}:${minute}`)}`
            );

        } catch (error) {
            showCalendarError(
                error.message ||
                "ارتباط با سرور برقرار نشد. دوباره تلاش کنید."
            );

        } finally {
            confirmButton.disabled = !selectedDay;

            confirmButton.textContent = "ثبت زمان مصاحبه";
        }
    });

    // =========================================
    // 17. Public Table API
    // =========================================

    window.companySuggestedSpecialistsTable = {
        setData(data) {
            specialists = Array.isArray(data) ? data : [];

            currentPage = 1;

            renderTable();
        },

        refresh() {
            renderTable();
        },

        getData() {
            return [...specialists];
        }
    };

    // =========================================
    // 18. Initial Render
    // =========================================

    renderTable();
});
