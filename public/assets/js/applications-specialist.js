
// =========================================
// Specialist Applications
// =========================================

document.addEventListener("DOMContentLoaded", () => {

    // =========================================
    // 01. DOM Elements
    // =========================================

    const tableBody = document.querySelector(".applications-table tbody");
    const searchInput = document.querySelector(".datatable-search");
    const limitSelect = document.querySelector(".datatable-limit");
    const infoElement = document.querySelector(".datatable-info");
    const paginationElement = document.querySelector(".datatable-pagination");

    if (!tableBody) return;

    // =========================================
    // 02. Real Database Data
    // =========================================

    let applications = Array.isArray(window.specialistInterviewRequests)
        ? window.specialistInterviewRequests
        : [];

    let currentPage = 1;
    let rowsPerPage = Number(limitSelect?.value) || 5;
    let sortField = "date";
    let sortDirection = "desc";

    const collator = new Intl.Collator("fa");

    // =========================================
    // 03. Helpers
    // =========================================

    function toPersianNumber(value) {
        return String(value ?? "").replace(
            /\d/g,
            digit => "۰۱۲۳۴۵۶۷۸۹"[digit]
        );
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

    // =========================================
    // 04. Filtering and Sorting
    // =========================================

    function getFilteredApplications() {
        const searchTerm = searchInput?.value.trim().toLowerCase() || "";

        const filtered = applications.filter(application => {
            return String(application.company ?? "")
                .toLowerCase()
                .includes(searchTerm);
        });

        filtered.sort((a, b) => {
            let firstValue = a[sortField];
            let secondValue = b[sortField];

            if (sortField === "date") {
                firstValue = a.scheduled_at || "";
                secondValue = b.scheduled_at || "";
            }

            let result;

            if (sortField === "date") {
                result = String(firstValue ?? "").localeCompare(
                    String(secondValue ?? "")
                );
            } else {
                result = collator.compare(
                    String(firstValue ?? ""),
                    String(secondValue ?? "")
                );
            }

            return sortDirection === "asc" ? result : -result;
        });

        return filtered;
    }

    // =========================================
    // 05. Render Table
    // =========================================

    function renderTable() {
        const filteredApplications = getFilteredApplications();

        const totalItems = filteredApplications.length;

        const totalPages = Math.max(
            1,
            Math.ceil(totalItems / rowsPerPage)
        );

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
                <tr class="empty-row">
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="fa-light fa-inbox"></i>
                            <h3>درخواستی دریافت نکرده‌اید</h3>
                            <p>
                                در حال حاضر هیچ درخواست مصاحبه‌ای
                                از طرف شرکت‌ها برای شما ثبت نشده است.
                            </p>
                        </div>
                    </td>
                </tr>
            `;
        } else {
            visibleApplications.forEach((application, index) => {
                const rowNumber = startIndex + index + 1;

                const row = document.createElement("tr");

                row.innerHTML = `
                    <td>${toPersianNumber(rowNumber)}</td>

                    <td>${escapeHTML(application.company)}</td>

                    <td>${escapeHTML(application.date)}</td>

                    <td>${escapeHTML(toPersianNumber(application.time))}</td>

                    <td>
                        <div class="actions">
                            <button
                                type="button"
                                class="action"
                                data-action="interview"
                                data-id="${Number(application.id)}"
                                title="مشاهده اطلاعات مصاحبه"
                                aria-label="مشاهده اطلاعات مصاحبه"
                            >
                                <i class="fa-light fa-eye"></i>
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
    // 06. Pagination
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
    // 07. Search and Sorting Events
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

    document.querySelectorAll(
        ".applications-table th[data-sort]"
    ).forEach(header => {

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
    // 08. Interview Information Modal
    // =========================================

    let interviewModal = document.querySelector(".interview-info-modal");

    if (!interviewModal) {
        interviewModal = document.createElement("div");
        interviewModal.className = "interview-info-modal";
        document.body.appendChild(interviewModal);
    }

    function closeInterviewModal() {
        interviewModal.classList.remove("show");

        setTimeout(() => {
            if (!interviewModal.classList.contains("show")) {
                interviewModal.innerHTML = "";
            }
        }, 200);
    }

    function openInterviewModal(application) {
        interviewModal.innerHTML = `
            <div class="interview-info-content">

                <div class="interview-info-icon">
                    <i class="fa-light fa-calendar-clock"></i>
                </div>

                <div class="interview-info-header">

                    <h3>اطلاعات مصاحبه</h3>

                    <button
                        type="button"
                        class="interview-info-close"
                        aria-label="بستن"
                    >
                        <i class="fa-light fa-xmark"></i>
                    </button>

                </div>

                <div class="interview-info-body">

                    <p class="interview-info-description">
                        زمان مصاحبه شما توسط شرکت تعیین شده است.
                    </p>

                    <div class="interview-info-company">
                        ${escapeHTML(application.company)}
                    </div>

                    <div class="interview-info-details">

                        <div class="interview-info-item">
                            <span class="interview-info-label">
                                <i class="fa-light fa-calendar"></i>
                                تاریخ مصاحبه
                            </span>

                            <strong>
                                ${escapeHTML(application.date)}
                            </strong>
                        </div>

                        <div class="interview-info-item">
                            <span class="interview-info-label">
                                <i class="fa-light fa-clock"></i>
                                ساعت مصاحبه
                            </span>

                            <strong>
                                ${escapeHTML(toPersianNumber(application.time))}
                            </strong>
                        </div>

                    </div>

                    ${
            application.company_message
                ? `
                                <div class="interview-info-message">
                                    <span>پیام شرکت</span>
                                    <p>${escapeHTML(application.company_message)}</p>
                                </div>
                            `
                : ""
        }

                </div>

                <div class="interview-info-actions">

                    <button
                        type="button"
                        class="interview-info-confirm"
                    >
                        متوجه شدم
                    </button>

                </div>

            </div>
        `;

        requestAnimationFrame(() => {
            interviewModal.classList.add("show");
        });

        interviewModal.querySelector(".interview-info-close")
            .addEventListener("click", closeInterviewModal);

        interviewModal.querySelector(".interview-info-confirm")
            .addEventListener("click", closeInterviewModal);

        interviewModal.addEventListener("click", function handleBackdrop(event) {
            if (event.target === interviewModal) {
                closeInterviewModal();
            }
        }, { once: true });
    }

    // =========================================
    // 09. Table Actions
    // =========================================

    tableBody.addEventListener("click", event => {
        const actionButton = event.target.closest("[data-action]");

        if (!actionButton) return;

        const applicationId = Number(actionButton.dataset.id);

        const application = applications.find(
            item => Number(item.id) === applicationId
        );

        if (!application) return;

        if (actionButton.dataset.action === "interview") {
            openInterviewModal(application);
        }
    });

    // =========================================
    // 10. Public Table API
    // =========================================

    window.specialistApplicationsTable = {

        refresh() {
            renderTable();
        },

        getData() {
            return [...applications];
        }
    };

    // =========================================
    // 11. Initial Render
    // =========================================

    renderTable();

});
