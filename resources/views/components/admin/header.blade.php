@php
    $admin = auth()->user();

    $adminFullName = trim(
        ($admin->first_name ?? '') . ' ' . ($admin->last_name ?? '')
    );

    $adminRole = $admin->roles->first()?->display_name
        ?? $admin->getRoleNames()->first()
        ?? 'بدون نقش';

    $adminAvatar = mb_substr(
        $admin->first_name ?: $admin->last_name ?: 'م',
        0,
        1,
        'UTF-8'
    );
@endphp

<header class="topbar">

    <div class="search">
        <span>⌕</span>
        <input placeholder="جستجو در پنل مدیریت..." />
    </div>

    <div class="top-actions">

        <a class="top-icon" href="{{ route('admin.notifications') }}">
            <i class="fa-light fa-bell"></i>
            <i class="dot"></i>
        </a>

        <a class="top-icon" href="{{ route('admin.support') }}">
            <i class="fa-light fa-message"></i>
        </a>

        <div class="admin-dropdown">
            <button class="admin" id="adminDropdownBtn" type="button"
                    aria-expanded="false" aria-controls="adminDropdownMenu">

                <span class="avatar">{{ $adminAvatar }}</span>

                <div class="admin-info">
                    <b>{{ $adminFullName }}</b>
                    <small>{{ $adminRole }}</small>
                </div>

                <i class="fa-light fa-chevron-down dropdown-arrow"></i>
            </button>

            <div class="admin-menu" id="adminDropdownMenu">

                <a href="{{route('admin.profile')}}" class="admin-menu-item">
                    <i class="fa-light fa-user-pen"></i>
                    <span>ویرایش پروفایل</span>
                </a>

                <div class="admin-menu-divider"></div>


                <a href="{{ route('logout') }}" class="logout-link admin-menu-item logout-item"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa-light fa-arrow-right-from-bracket"></i>
                    <span>خروج از حساب</span>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>

        <button
            class="sidebar-toggle"
            id="sidebarToggle"
            type="button"
            aria-label="باز کردن منو"
            aria-expanded="false"
            aria-controls="mainSidebar"
        >
            <i class="fa-light fa-bars"></i>
        </button>

    </div>

</header>

<script>
    // خروج و ویرایش حساب کاربری
    const adminDropdownBtn = document.getElementById('adminDropdownBtn');
    const adminDropdownMenu = document.getElementById('adminDropdownMenu');

    adminDropdownBtn.addEventListener('click', function (e) {
        e.stopPropagation();

        const isOpen = adminDropdownMenu.classList.toggle('active');

        adminDropdownBtn.setAttribute('aria-expanded', isOpen);
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.admin-dropdown')) {
            adminDropdownMenu.classList.remove('active');
            adminDropdownBtn.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            adminDropdownMenu.classList.remove('active');
            adminDropdownBtn.setAttribute('aria-expanded', 'false');
            adminDropdownBtn.focus();
        }
    });

    // چیزهایی که اضافه شدن قسمت اعلانات و پیام ها

    document.addEventListener("DOMContentLoaded", () => {

        /* =========================================
           01. Elements
        ========================================= */

        const dropdowns = document.querySelectorAll(".top-dropdown");

        const notificationList = document.getElementById("notificationList");
        const unreadCount = document.getElementById("unreadCount");
        const notificationDot = document.querySelector(
            '[data-dropdown="notifications"] .dot'
        );
        const markAllReadBtn = document.getElementById("markAllRead");

        const supportMessageList = document.getElementById("supportMessageList");
        const supportUnreadCount = document.getElementById("supportUnreadCount");
        const supportDot = document.querySelector(
            '[data-dropdown="support"] .support-dot'
        );


        /* =========================================
           02. Demo Notifications
        ========================================= */

        const notifications = [

            {
                id: 1,
                title: "ثبت شرکت جدید",
                message: "یک شرکت جدید در سامانه ثبت‌نام کرده است.",
                time: "۱۰ دقیقه پیش",
                type: "company",
                unread: true
            },

            {
                id: 2,
                title: "درخواست جلسه جدید",
                message: "یک درخواست جلسه برای بررسی ثبت شده است.",
                time: "۳۰ دقیقه پیش",
                type: "meeting",
                unread: true
            },

            {
                id: 3,
                title: "ثبت متخصص جدید",
                message: "یک متخصص جدید به سامانه اضافه شده است.",
                time: "۱ ساعت پیش",
                type: "user",
                unread: true
            },

            {
                id: 4,
                title: "پیام جدید پشتیبانی",
                message: "یک پیام جدید از بخش پشتیبانی دریافت شد.",
                time: "دیروز",
                type: "support",
                unread: false
            }

        ];


        /* =========================================
           03. Demo Support Messages
        ========================================= */

        const supportMessages = [

            {
                id: 1,
                sender: "علی رضایی",
                subject: "مشکل در ثبت‌نام شرکت",
                message: "هنگام ثبت اطلاعات شرکت، در مرحله بارگذاری مدارک با خطا مواجه می‌شوم.",
                time: "۵ دقیقه پیش",
                unread: true
            },

            {
                id: 2,
                sender: "سارا محمدی",
                subject: "پیگیری درخواست پشتیبانی",
                message: "سلام، می‌خواستم وضعیت درخواست قبلی خودم را پیگیری کنم.",
                time: "۲۰ دقیقه پیش",
                unread: true
            },

            {
                id: 3,
                sender: "محمد کریمی",
                subject: "سؤال درباره جلسات",
                message: "آیا امکان تغییر زمان جلسه پس از تأیید شرکت وجود دارد؟",
                time: "۱ ساعت پیش",
                unread: true
            },

            {
                id: 4,
                sender: "نگار احمدی",
                subject: "مشکل ورود به حساب کاربری",
                message: "رمز عبور خودم را فراموش کرده‌ام و امکان ورود ندارم.",
                time: "۳ ساعت پیش",
                unread: false
            },

            {
                id: 5,
                sender: "رضا حسینی",
                subject: "راهنمای تکمیل پروفایل",
                message: "برای تکمیل اطلاعات تخصصی حساب کاربری به راهنمایی نیاز دارم.",
                time: "دیروز",
                unread: false
            }

        ];


        /* =========================================
           04. Dropdown Management
        ========================================= */

        function closeAllDropdowns() {

            dropdowns.forEach(dropdown => {

                const trigger = dropdown.querySelector(".dropdown-trigger");
                const menu = dropdown.querySelector(".dropdown-menu");

                if (!trigger || !menu) return;

                menu.hidden = true;
                trigger.setAttribute("aria-expanded", "false");

            });

        }


        dropdowns.forEach(dropdown => {

            const trigger = dropdown.querySelector(".dropdown-trigger");
            const menu = dropdown.querySelector(".dropdown-menu");

            if (!trigger || !menu) return;

            trigger.addEventListener("click", event => {

                event.preventDefault();

                const isOpen = !menu.hidden;

                closeAllDropdowns();

                if (!isOpen) {

                    menu.hidden = false;
                    trigger.setAttribute("aria-expanded", "true");

                }

            });

        });


        // Close when clicking outside

        document.addEventListener("click", event => {

            const clickedInside = [...dropdowns].some(dropdown =>
                dropdown.contains(event.target)
            );

            if (!clickedInside) {
                closeAllDropdowns();
            }

        });


        // Close with Escape

        document.addEventListener("keydown", event => {

            if (event.key === "Escape") {

                const openedDropdown = [...dropdowns].find(dropdown =>
                    !dropdown.querySelector(".dropdown-menu")?.hidden
                );

                closeAllDropdowns();

                openedDropdown?.querySelector(".dropdown-trigger")?.focus();

            }

        });


        /* =========================================
           05. Notification Management
        ========================================= */

        function updateNotificationCount() {

            if (!notificationList) return;

            const unreadItems = notificationList.querySelectorAll(
                ".notification-item.unread"
            );

            const count = unreadItems.length;

            if (unreadCount) {
                unreadCount.textContent = count;
            }

            if (notificationDot) {
                notificationDot.style.display = count > 0 ? "block" : "none";
            }

            if (markAllReadBtn) {

                markAllReadBtn.disabled = count === 0;

                markAllReadBtn.style.opacity =
                    count === 0 ? ".5" : "1";

                markAllReadBtn.style.cursor =
                    count === 0 ? "default" : "pointer";

            }

        }


        // Mark one notification as read

        if (notificationList) {

            notificationList.addEventListener("click", event => {

                const item = event.target.closest(".notification-item");

                if (!item) return;

                if (item.getAttribute("href") === "#") {
                    event.preventDefault();
                }

                if (item.classList.contains("unread")) {

                    item.classList.remove("unread");

                    item.querySelector(".unread-indicator")?.remove();

                    updateNotificationCount();

                }

            });

        }


        // Mark all notifications as read

        if (markAllReadBtn) {

            markAllReadBtn.addEventListener("click", () => {

                const unreadItems = notificationList.querySelectorAll(
                    ".notification-item.unread"
                );

                unreadItems.forEach(item => {

                    item.classList.remove("unread");

                    item.querySelector(".unread-indicator")?.remove();

                });

                updateNotificationCount();

            });

        }


        /* =========================================
           06. Support Messages Management
        ========================================= */

        function updateSupportCount() {

            const count = supportMessages.filter(
                message => message.unread
            ).length;

            if (supportUnreadCount) {
                supportUnreadCount.textContent = count;
            }

            if (supportDot) {
                supportDot.style.display = count > 0 ? "block" : "none";
            }

        }


        // Render latest 3 support messages

        function renderSupportMessages() {

            if (!supportMessageList) return;

            const latestMessages = [...supportMessages]
                .sort((a, b) => b.id - a.id)
                .slice(0, 3);

            supportMessageList.innerHTML = "";

            // Empty state

            if (latestMessages.length === 0) {

                const emptyState = document.createElement("div");

                emptyState.className = "support-empty";

                emptyState.innerHTML = `
                <i class="fa-light fa-inbox"></i>
                <p>در حال حاضر پیامی ندارید.</p>
            `;

                supportMessageList.appendChild(emptyState);

                updateSupportCount();

                return;

            }


            // Create message items

            latestMessages.forEach(message => {

                const item = document.createElement("a");

                item.className = "support-message-item";
                item.href = "support.html";
                item.dataset.messageId = message.id;

                if (message.unread) {
                    item.classList.add("unread");
                }


                const avatar = document.createElement("span");

                avatar.className = "support-avatar";

                avatar.innerHTML = `
                <i class="fa-light fa-user"></i>
            `;


                const content = document.createElement("span");

                content.className = "support-message-content";


                const top = document.createElement("span");

                top.className = "support-message-top";


                const sender = document.createElement("strong");

                sender.textContent = message.sender;


                const time = document.createElement("small");

                time.textContent = message.time;


                top.append(sender, time);


                const subject = document.createElement("span");

                subject.className = "support-message-subject";

                subject.textContent = message.subject;


                const preview = document.createElement("span");

                preview.className = "support-message-preview";

                preview.textContent = message.message;


                content.append(top, subject, preview);

                item.append(avatar, content);


                // Unread indicator

                if (message.unread) {

                    const indicator = document.createElement("span");

                    indicator.className = "support-message-status";

                    item.appendChild(indicator);

                }


                // Mark message as read

                item.addEventListener("click", () => {

                    message.unread = false;

                    updateSupportCount();

                });


                supportMessageList.appendChild(item);

            });


            updateSupportCount();

        }


        /* =========================================
           07. Initial Render
        ========================================= */

        updateNotificationCount();

        renderSupportMessages();

    });

</script>
