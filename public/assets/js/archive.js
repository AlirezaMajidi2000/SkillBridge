const regexPatterns = {
    firstName: /^[\u0600-\u06FFa-zA-Z\s]{2,50}$/,
    lastName: /^[\u0600-\u06FFa-zA-Z\s]{2,70}$/,
    username: /^[a-zA-Z][a-zA-Z0-9_]{3,19}$/,
    phone: /^09\d{9}$/,
    email: /^[a-zA-Z0-9._%+-]{1,64}@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
    password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[-A-Za-z\d@$!%*?&#_]{8,64}$/,

    offeringName: /^[\s\S]{2,150}$/,
    offeringDescription: /^[\s\S]{0,500}$/,
    teamSize: /^[0-9۰-۹٠-٩]{1,6}$/,
    capabilities: /^[\s\S]{0,2000}$/
};

function validateInput(value, pattern) {
    return pattern.test(value);
}

// toast alert

function showToast(message, type = "success", duration = 4000) {
    const container = document.getElementById("toast-container");

    if (!container) {
        console.error("Toast container not found!");
        return;
    }

    const toastTypes = {
        success: {
            title: "عملیات موفق",
            icon: "fa-circle-check",
        },
        error: {
            title: "خطا",
            icon: "fa-circle-xmark",
        },
        warning: {
            title: "توجه",
            icon: "fa-triangle-exclamation",
        },
        info: {
            title: "اطلاع‌رسانی",
            icon: "fa-circle-info",
        },
    };

    const config = toastTypes[type] || toastTypes.info;

    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;

    const icon = document.createElement("i");
    icon.className = `fa-light ${config.icon} toast-icon`;
    icon.setAttribute("aria-hidden", "true");

    const content = document.createElement("div");
    content.className = "toast-content";

    const title = document.createElement("div");
    title.className = "toast-title";
    title.textContent = config.title;

    const text = document.createElement("div");
    text.className = "toast-message";
    text.textContent = message;

    const closeButton = document.createElement("button");
    closeButton.className = "toast-close";
    closeButton.type = "button";
    closeButton.setAttribute("aria-label", "بستن پیام");
    closeButton.innerHTML = "&times;";

    const progress = document.createElement("div");
    progress.className = "toast-progress";

    content.append(title, text);
    toast.append(icon, content, closeButton, progress);

    container.appendChild(toast);

    let timeout;

    function removeToast() {
        if (!toast.isConnected) return;

        clearTimeout(timeout);

        toast.style.animation = "toast-out 0.3s ease forwards";

        toast.addEventListener(
            "animationend",
            () => toast.remove(),
            { once: true }
        );
    }

    closeButton.addEventListener("click", removeToast);

    if (duration > 0) {
        progress.style.animationDuration = `${duration}ms`;

        timeout = setTimeout(removeToast, duration);
    } else {
        progress.remove();
    }

    return {
        close: removeToast,
    };
}

// نمایش یا مخفی کردن رمز عبور
function togglePasswordVisibility(button, input) {
    button.addEventListener("click", function () {
        let isPassword = input.type === "password";

        input.type = isPassword ? "text" : "password";

        this.innerHTML = isPassword
            ? '<i class="fa-regular fa-eye-slash"></i>'
            : '<i class="fa-regular fa-eye"></i>';

        this.setAttribute(
            "aria-label",
            isPassword ? "مخفی کردن رمز عبور" : "نمایش رمز عبور"
        );
    });
}
