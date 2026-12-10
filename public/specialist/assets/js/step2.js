
const fieldOfStudy = document.getElementById('field_of_study');
const fieldOfStudyMsg = document.querySelector('.field_of_study');

const university = document.getElementById('university');
const universityMsg = document.querySelector('.university');

const skillsSummary = document.getElementById('skills_summary');
const skillsSummaryMsg = document.querySelector('.skills_summary');

(() => {
    const bindCount = (fieldId, countId) => {
        const field = document.getElementById(fieldId);
        const count = document.getElementById(countId);

        if (!field || !count) return;

        const update = () => {
            count.textContent = String(field.value.length).replace(
                /\d/g,
                (d) => "۰۱۲۳۴۵۶۷۸۹"[d]
            );
        };

        field.addEventListener("input", update);
        update();
    };

    bindCount("skills_summary", "skillsCount");
    bindCount("key_experiences", "experienceCount");

    const file = document.getElementById("cv_file_id");

    file?.addEventListener("change", () => {
        const selected = file.files?.[0];

        if (!selected) return;

        const allowed = [
            "application/pdf",
            "application/msword",
            "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
        ];

        const ext = selected.name.split(".").pop().toLowerCase();
        const validExt = ["pdf", "doc", "docx"].includes(ext);
        const error = document.querySelector('[data-error="cv_file_id"]');
        const fileName = document.getElementById("cvFileName");

        if (selected.size > 10 * 1024 * 1024) {
            file.value = "";

            fileName.textContent =
                "PDF، DOC یا DOCX — حداکثر ۱۰ مگابایت";

            if (error) {
                error.textContent = "حجم فایل نباید بیشتر از ۱۰ مگابایت باشد.";
            }

            return;
        }

        if (!validExt || (selected.type && !allowed.includes(selected.type))) {
            file.value = "";

            fileName.textContent =
                "PDF، DOC یا DOCX — حداکثر ۱۰ مگابایت";

            if (error) {
                error.textContent = "فرمت فایل انتخاب‌شده مجاز نیست.";
            }

            return;
        }

        if (error) error.textContent = "";

        fileName.textContent = selected.name;
    });
})();

const experienceTableBody = document.getElementById("experienceTableBody");
const addExperienceBtn = document.getElementById("addExperienceBtn");
const experienceEmpty = document.getElementById("experienceEmpty");

function addExperienceRow(experience = null, focus = true) {
    const row = document.createElement("tr");

    row.innerHTML = `
        <td class="row-number"></td>

        <td>
            <input
                type="text"
                data-field="title"
                placeholder="مثلاً برنامه‌نویس فرانت‌اند"
                aria-label="عنوان سابقه کاری"
            >
            <small
                class="field-error"
                data-error="title"
            ></small>
        </td>

        <td>
            <input
                type="text"
                data-field="duration"
                placeholder="مثلاً ۲"
                minlength="1"
                maxlength="20"
                aria-label="میزان سابقه به سال"
            >
            <small
                class="field-error"
                data-error="duration"
            ></small>
        </td>

        <td>
            <input
                type="text"
                data-field="organization"
                placeholder="نام سازمان یا شرکت"
                aria-label="نام سازمان یا شرکت"
            >
            <small
                class="field-error"
                data-error="organization"
            ></small>
        </td>

        <td class="delete-column">
            <button
                type="button"
                class="delete-experience-btn"
                aria-label="حذف این سابقه کاری"
                title="حذف ردیف"
            >
                <i class="fa-light fa-trash-can"></i>
            </button>
        </td>
    `;

    if (experience) {
        row.querySelector('[data-field="title"]').value =
            experience.title ?? "";

        row.querySelector('[data-field="duration"]').value =
            experience.duration ?? "";

        row.querySelector('[data-field="organization"]').value =
            experience.organization ?? "";
    }

    experienceTableBody.appendChild(row);

    updateExperienceRows();

    if (focus) {
        row.querySelector('[data-field="title"]').focus();
    }
}

function updateExperienceRows() {
    const rows = experienceTableBody.querySelectorAll("tr");

    rows.forEach((row, index) => {
        row.querySelector(".row-number").textContent = index + 1;

        row.querySelectorAll("[data-field]").forEach((input) => {
            const field = input.dataset.field;

            input.name = `work_experiences[${index}][${field}]`;
        });
    });

    experienceEmpty.style.display =
        rows.length === 0 ? "flex" : "none";
}

addExperienceBtn.addEventListener("click", () => {
    addExperienceRow();
});

experienceTableBody.addEventListener("click", function (event) {
    const deleteBtn = event.target.closest(".delete-experience-btn");

    if (!deleteBtn) return;

    const row = deleteBtn.closest("tr");

    if (row) {
        row.remove();
        updateExperienceRows();
    }
});

const savedExperiences = Array.isArray(window.specialistWorkExperiences)
    ? window.specialistWorkExperiences
    : [];

savedExperiences.forEach((experience) => {
    addExperienceRow(experience, false);
});

updateExperienceRows();

fieldOfStudy.addEventListener('input', function () {
    if (!validateInput(fieldOfStudy.value.trim(), regexPatterns.organization)) {
        fieldOfStudyMsg.innerHTML = 'ورودی نامعتبر';
        fieldOfStudyMsg.style.color = 'var(--danger)';
    } else {
        fieldOfStudyMsg.innerHTML = '';
    }
});

university.addEventListener('input', function () {
    if (!validateInput(university.value.trim(), regexPatterns.organization)) {
        universityMsg.innerHTML = 'ورودی نامعتبر';
        universityMsg.style.color = 'var(--danger)';
    } else {
        universityMsg.innerHTML = '';
    }
});

skillsSummary.addEventListener('input', function () {
    if (!validateInput(skillsSummary.value.trim(), regexPatterns.skillsSummary)) {
        skillsSummaryMsg.innerHTML = 'ورودی نامعتبر';
        skillsSummaryMsg.style.color = 'var(--danger)';
    } else {
        skillsSummaryMsg.innerHTML = '';
    }
});

experienceTableBody.addEventListener('input', function (event) {
    const input = event.target;

    const field = input.dataset.field;

    if (!['title', 'duration', 'organization'].includes(field)) {
        return;
    }

    const row = input.closest('tr');
    const errorMsg = row.querySelector(`[data-error="${field}"]`);

    if (!input.value.trim()) {
        errorMsg.textContent = '';
        input.classList.remove('is-invalid');
        return;
    }

    let regex;

    switch (field) {
        case 'title':
            regex = /^[\u0600-\u06FFa-zA-Z\s]{2,50}$/;
            break;

        case 'duration':
            regex = /^[\u0600-\u06FF\u06F0-\u06F9\u0660-\u0669a-zA-Z0-9\s‌٫.،_-]{1,20}$/;
            break;

        case 'organization':
            regex = /^[\u0600-\u06FF\u06F0-\u06F9\u0660-\u0669a-zA-Z0-9\s‌.,،؛:\\/@#?&=%_+()-]{2,150}$/;
            break;
    }

    if (!validateInput(input.value.trim(), regex)) {
        errorMsg.textContent = 'ورودی نامعتبر است.';
        errorMsg.style.color = 'var(--danger)';
        input.classList.add('is-invalid');
    } else {
        errorMsg.textContent = '';
        input.classList.remove('is-invalid');
    }
});
