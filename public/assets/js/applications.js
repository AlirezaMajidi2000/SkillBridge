
document.addEventListener("DOMContentLoaded", () => {
    const tableBody = document.querySelector(".applications-table tbody");
    const searchInput = document.querySelector(".datatable-search");
    const limitSelect = document.querySelector(".datatable-limit");
    const infoElement = document.querySelector(".datatable-info");
    const paginationElement = document.querySelector(".datatable-pagination");

    if (!tableBody) return;

    // =========================================
    // 01. Sample Data
    // =========================================

    let applications = [
        {
            id: 1,
            company: "شرکت داده‌پردازان نوین",
            specialty: "طراحی رابط کاربری",
            date: "۱۴۰۵/۰۹/۲۸",
            dateValue: new Date(2026, 11, 19).getTime(),
            contact: "علی رضایی",
            description: "درخواست همکاری برای بررسی و توسعه رابط کاربری محصول شرکت.",
            interviewDate: "",
            interviewTime: ""
        },
        {
            id: 2,
            company: "فناوری اطلاعات پارس",
            specialty: "برنامه‌نویسی فرانت‌اند",
            date: "۱۴۰۵/۰۹/۲۶",
            dateValue: new Date(2026, 11, 17).getTime(),
            contact: "محمد احمدی",
            description: "درخواست جلسه برای بررسی توانمندی‌های متخصص فرانت‌اند.",
            interviewDate: "",
            interviewTime: ""
        },
        {
            id: 3,
            company: "گروه نرم‌افزاری آریا",
            specialty: "طراحی تجربه کاربری",
            date: "۱۴۰۵/۰۹/۲۴",
            dateValue: new Date(2026, 11, 15).getTime(),
            contact: "سارا محمدی",
            description: "درخواست برگزاری جلسه برای بررسی تجربه کاربری محصول.",
            interviewDate: "",
            interviewTime: ""
        },
        {
            id: 4,
            company: "شرکت هوشمند گستر",
            specialty: "توسعه وب",
            date: "۱۴۰۵/۰۹/۲۲",
            dateValue: new Date(2026, 11, 13).getTime(),
            contact: "نگار کریمی",
            description: "درخواست همکاری در زمینه توسعه و نگهداری وب‌سایت.",
            interviewDate: "",
            interviewTime: ""
        },
        {
            id: 5,
            company: "راهکارهای دیجیتال سپهر",
            specialty: "برنامه‌نویسی JavaScript",
            date: "۱۴۰۵/۰۹/۲۰",
            dateValue: new Date(2026, 11, 11).getTime(),
            contact: "امیر حسینی",
            description: "درخواست جلسه برای بررسی پروژه‌های JavaScript شرکت.",
            interviewDate: "",
            interviewTime: ""
        }
    ];

    let currentPage = 1;
    let rowsPerPage = Number(limitSelect?.value) || 5;
    let sortField = "date";
    let sortDirection = "desc";

    const collator = new Intl.Collator("fa");

    // =========================================
    // 02. Number Helpers
    // =========================================

    function toPersianNumber(value) {
        return String(value).replace(/\d/g, digit => "۰۱۲۳۴۵۶۷۸۹"[digit]);
    }

    function toEnglishNumber(value) {
        return String(value)
            .replace(/[۰-۹]/g, digit => "۰۱۲۳۴۵۶۷۸۹".indexOf(digit))
            .replace(/[٠-٩]/g, digit => "٠١٢٣٤٥٦٧٨٩".indexOf(digit));
    }

    // =========================================
    // 03. Table Rendering
    // =========================================

    function getFilteredApplications() {
        const searchTerm = searchInput?.value.trim().toLowerCase() || "";

        let filtered = applications.filter(application => {
            const searchableText = [
                application.company,
                application.specialty,
                application.date,
                application.contact
            ].join(" ").toLowerCase();

            return searchableText.includes(searchTerm);
        });

        if (sortField) {
            filtered.sort((a, b) => {
                let firstValue = a[sortField];
                let secondValue = b[sortField];

                if (sortField === "date") {
                    firstValue = a.dateValue;
                    secondValue = b.dateValue;
                }

                let result;

                if (typeof firstValue === "number") {
                    result = firstValue - secondValue;
                } else {
                    result = collator.compare(
                        String(firstValue || ""),
                        String(secondValue || "")
                    );
                }

                return sortDirection === "asc" ? result : -result;
            });
        }

        return filtered;
    }

    function renderTable() {
        const filteredApplications = getFilteredApplications();

        const totalItems = filteredApplications.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / rowsPerPage));

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const startIndex = (currentPage - 1) * rowsPerPage;
        const visibleApplications = filteredApplications.slice(
            startIndex,
            startIndex + rowsPerPage
        );

        tableBody.innerHTML = "";

        if (visibleApplications.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-table">
                        درخواستی برای نمایش وجود ندارد.
                    </td>
                </tr>
            `;
        } else {
            visibleApplications.forEach((application, index) => {
                const rowNumber = startIndex + index + 1;

                const row = document.createElement("tr");

                row.innerHTML = `
                    <td>${toPersianNumber(rowNumber)}</td>

                    <td>${application.specialty}</td>

                    <td>${application.date}</td>

                    <td>
                        <div class="actions">
                            <button
                                type="button"
                                class="action"
                                data-action="view"
                                data-id="${application.id}"
                                title="مشاهده درخواست"
                                aria-label="مشاهده درخواست"
                            >
                                <i class="fa-light fa-eye"></i>
                            </button>

                            <button
                                type="button"
                                class="action"
                                data-action="schedule"
                                data-id="${application.id}"
                                title="تعیین زمان مصاحبه"
                                aria-label="تعیین زمان مصاحبه"
                            >
                                <i class="fa-light fa-calendar-clock"></i>
                            </button>

                            <button
                                type="button"
                                class="action"
                                data-action="delete"
                                data-id="${application.id}"
                                title="حذف درخواست"
                                aria-label="حذف درخواست"
                            >
                                <i class="fa-light fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                `;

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

        const endItem = Math.min(currentPage * rowsPerPage, totalItems);

        infoElement.textContent =
            `نمایش ${toPersianNumber(startItem)} تا ${toPersianNumber(endItem)} از ${toPersianNumber(totalItems)} درخواست`;

        paginationElement.innerHTML = "";

        if (totalItems === 0) return;

        function createPageButton(label, page, disabled = false, active = false) {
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

    document.querySelectorAll(".applications-table th[data-sort]").forEach(header => {
        header.style.cursor = "pointer";

        header.addEventListener("click", () => {
            const field = header.dataset.sort;

            if (!field) return;

            if (sortField === field) {
                sortDirection = sortDirection === "asc" ? "desc" : "asc";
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

        const applicationId = Number(actionButton.dataset.id);
        const action = actionButton.dataset.action;

        const application = applications.find(
            item => item.id === applicationId
        );

        if (!application) return;

        if (action === "view") {
            showApplicationDetails(application);
        }

        if (action === "schedule") {
            openInterviewCalendar(application);
        }

        if (action === "delete") {
            deleteApplication(applicationId);
        }
    });

    function showApplicationDetails(application) {
        const interviewInfo = application.interviewDate
            ? `\nزمان مصاحبه: ${application.interviewDate} - ${application.interviewTime}`
            : "\nزمان مصاحبه هنوز تعیین نشده است.";

        alert(
            `نام شرکت: ${application.company}\n` +
            `تخصص: ${application.specialty}\n` +
            `تاریخ ارسال: ${application.date}\n` +
            `نماینده شرکت: ${application.contact}\n\n` +
            `توضیحات:\n${application.description}` +
            interviewInfo
        );
    }


// =========================================
// Delete Application Modal
// =========================================

    let deleteModal = document.querySelector(".delete-modal");

    if (!deleteModal) {
        deleteModal = document.createElement("div");
        deleteModal.className = "delete-modal";
        document.body.appendChild(deleteModal);
    }

    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, character => {
            const entities = {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            };

            return entities[character];
        });
    }

    function closeModal(modal) {
        modal.classList.remove("show");

        setTimeout(() => {
            if (!modal.classList.contains("show")) {
                modal.innerHTML = "";
            }
        }, 200);
    }

    function openDeleteModal(application) {
        deleteModal.innerHTML = `
        <div class="delete-modal-content">

            <div class="delete-modal-icon">
                <i class="fa-light fa-trash-can"></i>
            </div>

            <div class="delete-modal-header">
                <h3>تأیید حذف درخواست</h3>

                <button
                    type="button"
                    class="delete-modal-close"
                    aria-label="بستن"
                >
                    <i class="fa-light fa-xmark"></i>
                </button>
            </div>

            <div class="delete-modal-body">

                <p>
                    آیا از حذف این درخواست اطمینان دارید؟
                </p>

                <div class="delete-specialist-name">
                    ${escapeHTML(application.company)}
                </div>

                <span class="delete-warning">
                    پس از حذف، این درخواست از فهرست درخواست‌های شرکت‌ها حذف خواهد شد.
                </span>

            </div>

            <div class="delete-modal-actions">

                <button
                    type="button"
                    class="delete-cancel-btn"
                >
                    انصراف
                </button>

                <button
                    type="button"
                    class="delete-confirm-btn"
                >
                    <i class="fa-light fa-trash-can"></i>
                    حذف درخواست
                </button>

            </div>

        </div>
    `;

        // نمایش مدال
        requestAnimationFrame(() => {
            deleteModal.classList.add("show");
        });

        // بستن مدال
        function handleClose() {
            closeModal(deleteModal);
        }

        deleteModal.querySelector(".delete-modal-close")
            .addEventListener("click", handleClose);

        deleteModal.querySelector(".delete-cancel-btn")
            .addEventListener("click", handleClose);

        // تأیید حذف
        deleteModal.querySelector(".delete-confirm-btn")
            .addEventListener("click", () => {
                applications = applications.filter(
                    item => item.id !== application.id
                );

                renderTable();
                closeModal(deleteModal);
            });

        // بستن با کلیک روی فضای بیرون مدال
        deleteModal.addEventListener("click", function handleBackdrop(event) {
            if (event.target === deleteModal) {
                handleClose();
            }
        }, { once: true });
    }

// =========================================
// Delete Application
// =========================================

    function deleteApplication(applicationId) {
        const application = applications.find(
            item => item.id === applicationId
        );

        if (!application) return;

        openDeleteModal(application);
    }


    // =========================================
    // 07. Jalali Calendar Helpers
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
        // تعداد روزهای گذشته از ابتدای سال شمسی
        let dayOffset = 0;

        if (month <= 6) {
            dayOffset = (month - 1) * 31 + day - 1;
        } else if (month <= 11) {
            dayOffset = 186 + (month - 7) * 30 + day - 1;
        } else {
            dayOffset = 336 + day - 1;
        }

        // تاریخ تقریبی شروع سال شمسی در تقویم میلادی
        const approximateDate = new Date(
            year + 621,
            2,
            20 + dayOffset,
            12
        );

        // بررسی چند روز اطراف تاریخ تقریبی برای پیدا کردن تاریخ دقیق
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
            if (!jalaliToGregorian(year, month, day)) break;
            days++;
        }

        return days;
    }

    function getWeekDay(year, month, day) {
        const date = jalaliToGregorian(year, month, day);

        if (!date) return 0;

        // شنبه = ۰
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
    // 08. Calendar Elements
    // =========================================

    let calendarDialog = document.querySelector(
        ".interview-calendar-backdrop"
    );

    if (!calendarDialog) {
        calendarDialog = document.createElement("dialog");
        calendarDialog.className = "interview-calendar-backdrop";
        document.body.appendChild(calendarDialog);
    }

    let activeApplication = null;
    let calendarYear;
    let calendarMonth;
    let selectedDay = null;
    let selectedHour = "10";
    let selectedMinute = "00";

    // =========================================
    // 09. Calendar Markup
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
                        <div class="interview-calendar-weekday">${day}</div>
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
                                        ${toPersianNumber(String(i).padStart(2, "0"))}
                                    </option>
                                `).join("")}
                            </select>
                        </div>

                        <span class="interview-calendar-time-separator">:</span>

                        <div class="interview-calendar-time-field">
                            <label for="interviewMinute">دقیقه</label>
                            <select id="interviewMinute">
                                ${Array.from({ length: 12 }, (_, i) => {
            const minute = String(i * 5).padStart(2, "0");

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
    // 10. Calendar Rendering
    // =========================================

    function renderCalendar() {
        const monthLabel = calendarDialog.querySelector(
            ".interview-calendar-month-label"
        );

        const grid = calendarDialog.querySelector(
            ".interview-calendar-grid"
        );

        const today = getTodayJalali();

        monthLabel.textContent =
            `${persianMonths[calendarMonth - 1]} ${toPersianNumber(calendarYear)}`;

        grid.innerHTML = "";

        const firstDay = getWeekDay(calendarYear, calendarMonth, 1);
        const daysInMonth = getMonthDays(calendarYear, calendarMonth);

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
            selectedText.textContent = "ابتدا یک تاریخ انتخاب کنید.";
            confirmButton.disabled = true;
        }
    }

    // =========================================
    // 11. Calendar Navigation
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
    // 12. Open Calendar
    // =========================================

    function openInterviewCalendar(application) {
        activeApplication = application;

        const today = getTodayJalali();

        calendarYear = today.year;
        calendarMonth = today.month;
        selectedDay = null;

        selectedHour = "10";
        selectedMinute = "00";

        if (application.interviewDate) {
            const dateParts = application.interviewDate
                .split("/")
                .map(part => Number(toEnglishNumber(part)));

            if (dateParts.length === 3) {
                calendarYear = dateParts[0];
                calendarMonth = dateParts[1];
                selectedDay = dateParts[2];
            }
        }

        if (application.interviewTime) {
            const timeParts = application.interviewTime.split(":");
            selectedHour = timeParts[0] || "10";
            selectedMinute = timeParts[1] || "00";
        }

        calendarDialog.querySelector(
            ".interview-calendar-company"
        ).textContent = application.company;

        calendarDialog.querySelector("#interviewHour").value = selectedHour;
        calendarDialog.querySelector("#interviewMinute").value = selectedMinute;

        renderCalendar();

        if (!calendarDialog.open) {
            calendarDialog.showModal();
        }
    }

    // =========================================
    // 13. Calendar Events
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

    calendarDialog.querySelector(
        ".interview-calendar-confirm"
    ).addEventListener("click", () => {
        if (!activeApplication || !selectedDay) return;

        const hour = calendarDialog.querySelector("#interviewHour").value;
        const minute = calendarDialog.querySelector("#interviewMinute").value;

        activeApplication.interviewDate = formatJalaliDate(
            calendarYear,
            calendarMonth,
            selectedDay
        );

        activeApplication.interviewTime =
            `${hour}:${minute}`;

        const companyName = activeApplication.company;
        const interviewDate = activeApplication.interviewDate;
        const interviewTime = activeApplication.interviewTime;

        calendarDialog.close();

        renderTable();

        alert(
            `زمان مصاحبه شرکت «${companyName}» ثبت شد.\n\n` +
            `تاریخ: ${interviewDate}\n` +
            `ساعت: ${toPersianNumber(interviewTime)}`
        );
    });

    // =========================================
    // 14. Close Dialog on Backdrop Click
    // =========================================

    calendarDialog.addEventListener("click", event => {
        if (event.target === calendarDialog) {
            calendarDialog.close();
        }
    });

    // =========================================
    // 15. Public Table API
    // =========================================

    window.adminApplicationsTable = {
        setData(data) {
            applications = Array.isArray(data) ? data : [];
            currentPage = 1;
            renderTable();
        },

        addApplication(application) {
            applications.push({
                ...application,
                id: application.id || Date.now()
            });

            renderTable();
        },

        removeApplication(id) {
            applications = applications.filter(
                application => application.id !== id
            );

            renderTable();
        },

        refresh() {
            renderTable();
        },

        getData() {
            return [...applications];
        }
    };

    // Initial Render
    renderTable();
});
