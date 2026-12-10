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
</script>
