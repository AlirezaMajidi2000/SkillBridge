
<aside class="sidebar" id="mainSidebar">

    <a class="brand" href="{{ auth()->user()->hasRole('Admin') ? route('admin.dashboard') : (auth()->user()->hasRole('CompanyAdmin') ? route('company.dashboard') : route('specialist.dashboard')) }}">
        <span class="brand-mark">آ</span>
        <span>
            <strong>آژمان</strong>
            <small>پنل مدیریت سامانه</small>
        </span>
    </a>

    @role('Admin')
    <div class="nav-label">نمای کلی</div>

    <div class="nav">
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">
            <i class="fa-light fa-table-columns ico"></i>
            داشبورد
        </a>
    </div>

    <div class="nav-label">مدیریت اعضا</div>

    <div class="nav">
        <a class="{{ request()->routeIs('admin.users') ? 'active' : '' }}"
           href="{{ route('admin.users') }}">
            <i class="fa-regular fa-users"></i>
            کاربران
        </a>

        <a class="{{ request()->routeIs('admin.roles') ? 'active' : '' }}"
           href="{{ route('admin.roles') }}">
            <i class="fa-light fa-user-shield ico"></i>
            نقش‌ها و دسترسی‌ها
        </a>
    </div>
    @endrole

    @hasanyrole('Admin|CompanyAdmin|Specialist')
    <div class="nav-label">فرصت‌ها و تعاملات</div>

    <div class="nav">
        <a class="{{ request()->routeIs('admin.opportunities') ? 'active' : '' }}"
           href="{{ route('admin.opportunities') }}">
            <i class="fa-light fa-briefcase ico"></i>
            فرصت‌های همکاری
        </a>

        <a class="{{ request()->routeIs('admin.applications') ? 'active' : '' }}"
           href="{{ route('admin.applications') }}">
            <i class="fa-light fa-clipboard-list ico"></i>
            درخواست‌ها
            <span class="count">۱۲</span>
        </a>

        <a class="{{ request()->routeIs('admin.skills') ? 'active' : '' }}"
           href="{{ route('admin.skills') }}">
            <i class="fa-light fa-shapes ico"></i>
            مهارت‌ها و دسته‌بندی‌ها
        </a>
    </div>

    <div class="nav-label">ارتباط با کاربران</div>

    <div class="nav">
        <a class="{{ request()->routeIs('admin.support') ? 'active' : '' }}"
           href="{{ route('admin.support') }}">
            <i class="fa-light fa-message ico"></i>
            پشتیبانی و پیام‌ها
        </a>

        <a class="{{ request()->routeIs('admin.notifications') ? 'active' : '' }}"
           href="{{ route('admin.notifications') }}">
            <i class="fa-light fa-bell ico"></i>
            اعلان‌ها
        </a>
    </div>
    @endhasanyrole

    @role('Admin')
    <div class="nav-label">تحلیل و پیکربندی</div>

    <div class="nav">
        <a class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"
           href="{{ route('admin.reports') }}">
            <i class="fa-light fa-chart-column ico"></i>
            گزارش‌ها
        </a>

        <a class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}"
           href="{{ route('admin.settings') }}">
            <i class="fa-light fa-gear ico"></i>
            تنظیمات سامانه
        </a>

        <a class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}"
           href="{{ route('admin.profile') }}">
            <i class="fa-light fa-user-tie ico"></i>
            پروفایل مدیر
        </a>
    </div>
    @endrole

    <div class="sidebar-bottom">
        <b>پنل مدیریت آژمان</b>
        <br>
        نسخه طراحی اولیه · رابط کاربری
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const sidebar = document.getElementById("mainSidebar");
        const toggleBtn = document.getElementById("sidebarToggle");
        const overlay = document.getElementById("sidebarOverlay");

        if (!sidebar || !toggleBtn || !overlay) return;

        const toggleIcon = toggleBtn.querySelector("i");

        function openSidebar() {
            sidebar.classList.add("active");
            overlay.classList.add("active");
            document.body.classList.add("menu-open");

            toggleBtn.setAttribute("aria-expanded", "true");
            toggleBtn.setAttribute("aria-label", "بستن منو");

            if (toggleIcon) {
                toggleIcon.className = "fa-light fa-xmark";
            }
        }

        function closeSidebar() {
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
            document.body.classList.remove("menu-open");

            toggleBtn.setAttribute("aria-expanded", "false");
            toggleBtn.setAttribute("aria-label", "باز کردن منو");

            if (toggleIcon) {
                toggleIcon.className = "fa-light fa-bars";
            }
        }

        toggleBtn.addEventListener("click", () => {
            if (sidebar.classList.contains("active")) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener("click", closeSidebar);

        sidebar.querySelectorAll(".nav a").forEach(link => {
            link.addEventListener("click", closeSidebar);
        });

        document.addEventListener("keydown", event => {
            if (event.key === "Escape") {
                closeSidebar();
            }
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth > 991) {
                closeSidebar();
            }
        });
    });
</script>
