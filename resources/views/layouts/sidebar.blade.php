{{-- Sidebar shared by all roles. The menu items come from layouts/menus/<role>.blade.php --}}
<style>
    .app-sidebar,
    .app-sidebar .main-sidebar,
    .app-sidebar .main-sidebar-header {
        background: #0e1c3e !important;
    }

    .app-sidebar {
        border: 0 !important;
    }

    .app-sidebar .main-sidebar-header {
        padding: 0 !important;
        border: 0 !important;
    }

    .app-sidebar .main-sidebar-header .header-logo {
        display: flex;
        width: 100%;
        height: 100%;
        align-items: center;
        justify-content: center;
        padding: 0 !important;
        background-color: #0e1c3e !important;
    }

    .app-sidebar .main-sidebar-header .sidebar-brand-logo {
        display: block !important;
        width: auto;
        max-width: 100%;
        height: 2rem;
        object-fit: contain;
    }

    .app-sidebar .slide__category,
    .app-sidebar .category-name {
        color: #e6ebf7;
    }

    .app-sidebar .side-menu__item,
    .app-sidebar .side-menu__item .side-menu__icon,
    .app-sidebar .side-menu__item .side-menu__label {
        color: #ffffff !important; 
        fill: #ffffff !important;
    }

    .app-sidebar .side-menu__item:hover {
        background: rgba(255, 255, 255, .07);
    }

    .app-sidebar .side-menu__item.active,
    .app-sidebar .side-menu__item.active:hover {
        border-radius: 0 !important;
        background: #1f5fd1;
        color: #ffffff;
        fill: #ffffff;
    }

    html.dark .app-sidebar .side-menu__item.active,
    html.dark .app-sidebar .side-menu__item.active:hover {
        border-radius: 0 !important;
        background: #3b82f6 !important;
        color: #ffffff !important;
        fill: #ffffff !important;
    }

    html.dark .app-sidebar .side-menu__item.active .side-menu__label,
    html.dark .app-sidebar .side-menu__item.active .side-menu__icon,
    html.dark .app-sidebar .side-menu__item.active:hover .side-menu__label,
    html.dark .app-sidebar .side-menu__item.active:hover .side-menu__icon {
        color: #ffffff !important;
        fill: #ffffff !important;
    }

    .app-sidebar .side-menu__item.active .side-menu__icon,
    .app-sidebar .side-menu__item.active .side-menu__label,
    .app-sidebar .side-menu__item.active:hover .side-menu__icon,
    .app-sidebar .side-menu__item.active:hover .side-menu__label {
        color: #ffffff !important;
        fill: #ffffff !important;
    }

    .app-sidebar .side-menu__item.active::before {
        display: none;
        content: none;
    }
</style>

@php $sidebarUser = auth()->user(); @endphp

<!-- Start::main-sidebar-header -->
<div class="main-sidebar-header" style="background-color: #0e1c3e !important;">
    <a href="{{ route('dashboard') }}" class="header-logo">
        <img src="{{ asset('backend/assets/images/brand-logos/desktop-sidebar.png') }}" alt="ScholarPath" class="sidebar-brand-logo">
    </a>
</div>
<!-- End::main-sidebar-header -->

<!-- Start::main-sidebar -->
<div class="main-sidebar" id="sidebar-scroll">

    <!-- Start::nav -->
    <nav class="main-menu-container nav nav-pills flex-column sub-open">
        <div class="slide-left" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
            </svg></div>

        <ul class="main-menu">
            @if ($sidebarUser->hasRole(\App\Enums\Role::Admin))
                @include('layouts.menus.admin')
            @elseif ($sidebarUser->hasRole(\App\Enums\Role::Evaluator))
                @include('layouts.menus.evaluator')
            @else
                @include('layouts.menus.applicant')
            @endif

          
        </ul>

        <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
            </svg></div>
    </nav>
    <!-- End::nav -->

</div>
<!-- End::main-sidebar -->
