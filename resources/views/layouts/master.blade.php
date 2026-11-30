<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" class="light" data-header-styles="light" data-menu-styles="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Scholarship System')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="A Tailwind CSS admin template is a pre-designed web page for an admin dashboard. Optimizing it for SEO includes using meta descriptions and ensuring it's responsive and fast-loading.">
    <meta name="keywords" content="dashboard,admin dashboard,template dashboard,html,html dashboard,admin dashboard template,admin template,tailwind ui,admin panel,html and css,html admin template,tailwind framework,html css javascript,tailwind css dashboard,dashboard html css,admin,template admin panel,dashboard html template">

    <!-- Favicon -->
   <link rel="icon" type="image/png" href="{{ asset('backend/assets/images/brand-logos/toggle-logo.png') }}">

    <!-- Main JS -->
    <script src="{{ asset('backend/assets/js/main.js') }}"></script>

    <!-- Style Css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">

    <!-- Simplebar Css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/libs/simplebar/simplebar.min.css') }}">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/libs/@simonwep/pickr/themes/nano.min.css') }}">

    <!-- Sweet Alert -->
    <link rel="stylesheet" href="{{ asset('backend/assets/libs/sweetalert2/sweetalert2.min.css') }}">

    <style>
        html:not(.dark) .content,
        html:not(.dark) .main-content {
            min-height: calc(100vh - 4rem);
            background: radial-gradient(900px 500px at 100% 0%, rgba(100, 160, 255, .65), transparent 75%), radial-gradient(850px 650px at 0% 0%, rgba(145, 80, 255, .55), transparent 75%), radial-gradient(850px 650px at 0% 100%, rgba(145, 80, 255, .55), transparent 75%), radial-gradient(900px 500px at 100% 100%, rgba(100, 160, 255, .65), transparent 75%), #eef3fc;
            background-attachment: fixed;
        }

        html.dark .content,
        html.dark .main-content {
            min-height: calc(100vh - 4rem);
            background: radial-gradient(900px 500px at 100% 0%, rgba(95, 166, 234, .65), transparent 75%), radial-gradient(850px 650px at 0% 0%, rgba(107, 75, 184, .55), transparent 75%), radial-gradient(850px 650px at 0% 100%, rgba(107, 75, 184, .55), transparent 75%), radial-gradient(900px 500px at 100% 100%, rgba(95, 166, 234, .65), transparent 75%), linear-gradient(180deg, #0d1537 0%, #17235a 55%, #25358a 100%);
            background-attachment: fixed;
        }

        html.dark .content,
        html.dark .content *,
        html.dark .main-content,
        html.dark .main-content * {
            color: #ffffff !important;
        }

        html:not(.dark) .main-content .box,
        html:not(.dark) .main-content .card,
        html:not(.dark) .main-content .ev-card,
        html:not(.dark) .main-content .ev-stat-card {
            background-color: #ffffff !important;
            border-color: #e5eaf4 !important;
            color: #0c1f52;
        }

        html.dark .main-content .box,
        html.dark .main-content .card,
        html.dark .main-content .ev-card,
        html.dark .main-content .ev-stat-card {
            background-color: #111d43 !important;
            border: 1px solid rgba(160, 180, 255, .18) !important;
            color: #ffffff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .28);
        }

        html.dark .main-content .ev-info-box {
            background: linear-gradient(90deg, rgba(40, 52, 140, .95), rgba(30, 50, 130, .9)) !important;
            border: 1px solid rgba(140, 165, 255, .7) !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ev-stat-icon {
            background-color: #0e1c3e !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ev-pill-green,
        html.dark .main-content .ap-badge-green,
        html.dark .main-content .ap-step-done {
            background-color: #176345 !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ev-pill-amber,
        html.dark .main-content .ap-badge-amber,
        html.dark .main-content .ap-step-now {
            background-color: #805711 !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ev-pill-grey,
        html.dark .main-content .ap-badge-grey,
        html.dark .main-content .badge {
            background-color: #384774 !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ev-pill-red,
        html.dark .main-content .ap-badge-red,
        html.dark .main-content .ap-step-bad {
            background-color: #7d2c37 !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ev-pill-navy,
        html.dark .main-content .ap-badge-blue {
            background-color: #254c9a !important;
            color: #ffffff !important;
        }

        html.dark .main-content .box-header,
        html.dark .main-content .box-body,
        html.dark .main-content .card-header,
        html.dark .main-content .card-body,
        html.dark .main-content .card-footer {
            background-color: transparent !important;
            color: #ffffff;
        }

        html.dark .main-content .box-title,
        html.dark .main-content .box h1,
        html.dark .main-content .box h2,
        html.dark .main-content .box h3,
        html.dark .main-content .box h4,
        html.dark .main-content .card h1,
        html.dark .main-content .card h2,
        html.dark .main-content .card h3,
        html.dark .main-content .card h4,
        html.dark .main-content .ev-card h1,
        html.dark .main-content .ev-card h2,
        html.dark .main-content .ev-card h3,
        html.dark .main-content .ev-card h4 {
            color: #ffffff !important;
        }

        html.dark .main-content .text-textmuted,
        html.dark .main-content .text-slate-500,
        html.dark .main-content .text-slate-600,
        html.dark .main-content .text-slate-700 {
            color: #c6d0ee !important;
        }

        html.dark .main-content .table,
        html.dark .main-content .table th,
        html.dark .main-content .table td {
            background-color: transparent !important;
            color: #e6ebff;
            border-color: rgba(160, 180, 255, .16) !important;
        }

        html.dark .main-content .form-control,
        html.dark .main-content select,
        html.dark .main-content textarea {
            background-color: #0d1738 !important;
            border-color: rgba(160, 180, 255, .25) !important;
            color: #ffffff !important;
        }

        html.dark .main-content .form-control::placeholder,
        html.dark .main-content textarea::placeholder {
            color: #c6d0ee;
        }

        html.dark .main-content .ti-btn-light,
        html.dark .main-content .btn-light,
        html.dark .main-content .ev-btn-outline {
            background-color: #1b2a5a !important;
            border: 1px solid rgba(220, 230, 255, .65) !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ti-btn-light:hover,
        html.dark .main-content .btn-light:hover,
        html.dark .main-content .ev-btn-outline:hover {
            background-color: #293d78 !important;
        }

        html.dark .main-content .ti-btn-primary,
        html.dark .main-content .ti-btn-primary-full,
        html.dark .main-content .btn-primary,
        html.dark .main-content .ev-btn-navy {
            background-color: #1a6bff !important;
            border-color: #1a6bff !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ti-btn-success,
        html.dark .main-content .ti-btn-success-full,
        html.dark .main-content .btn-success {
            background-color: #147d56 !important;
            border-color: #39b987 !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ti-btn-danger,
        html.dark .main-content .ti-btn-danger-full,
        html.dark .main-content .btn-danger {
            background-color: #9e343b !important;
            border-color: #e87979 !important;
            color: #ffffff !important;
        }

        html.dark .main-content .ti-btn-warning,
        html.dark .main-content .ti-btn-warning-full,
        html.dark .main-content .btn-warning {
            background-color: #8a5a12 !important;
            border-color: #e6b64c !important;
            color: #ffffff !important;
        }

        html.dark .main-content .dropdown-menu,
        html.dark .main-content .ti-dropdown-menu {
            background-color: #111d43 !important;
            border-color: rgba(160, 180, 255, .3) !important;
            color: #ffffff !important;
        }

        html.dark .main-content .form-check-input {
            background-color: #0d1738;
            border-color: rgba(220, 230, 255, .65);
        }

        html:not(.dark) .main-content .form-control,
        html:not(.dark) .main-content select,
        html:not(.dark) .main-content textarea {
            background-color: #ffffff;
            color: #0c1f52;
        }
    </style>

    @stack('styles')
</head>

<body>


  
    <div class="page">
        <!-- Start::Header -->
        <header class="app-header">
          <nav class="main-header" aria-label="Global">
            <div class="main-header-container !px-[0.85rem]">

              <div class="header-content-left">
                

                <!-- End::header-element -->
                <div class="header-element !items-center">
                  <!-- Start::header-link -->
                  <a aria-label="Hide Sidebar"
                    class="sidemenu-toggle animated-arrow header-link  hor-toggle horizontal-navtoggle inline-flex items-center"
                    href="javascript:void(0);"><i class="header-icon fe fe-align-left"></i></a>
                  <div class="main-header-center hidden lg:block">
                    @if (auth()->user()->hasRole(\App\Enums\Role::Applicant) && \Illuminate\Support\Facades\Route::has('applicant.search'))
                    {{-- Applicant: searches scholarships, my applications and my notifications --}}
                    <form method="GET" action="{{ route('applicant.search') }}" role="search" style="display: contents;">
                      <input
                        class="form-control placeholder:!text-headerprimecolor placeholder:opacity-70 placeholder:font-thin placeholder:text-sm"
                        placeholder="Search scholarships, applications..." type="search" name="q" value="{{ request()->routeIs('applicant.search') ? request('q') : '' }}" maxlength="100" autocomplete="off">
                      <button class="btn" type="submit" aria-label="Search"><i class="fa fa-search hidden md:block opacity-[0.5]"></i></button>
                    </form>
                   @elseif (auth()->user()->hasRole(\App\Enums\Role::Admin) || auth()->user()->hasRole(\App\Enums\Role::Evaluator))
                  <form method="GET" action="{{ auth()->user()->hasRole(\App\Enums\Role::Admin) ? route('admin.search') : route('evaluator.search') }}" role="search" style="display: contents;">
                    <input
                      class="form-control placeholder:!text-headerprimecolor placeholder:opacity-70 placeholder:font-thin placeholder:text-sm"
                      placeholder="Search anything..." type="search" name="q" value="{{ request()->routeIs('admin.search', 'evaluator.search') ? request('q') : '' }}" maxlength="100" autocomplete="off">
                    <button class="btn" type="submit" aria-label="Search"><i class="fa fa-search hidden md:block opacity-[0.5]"></i></button>
                  </form>
                  @endif
                  </div>
                  <!-- End::header-link -->
                </div>
              </div>
              <div class="header-content-right">

                <div class="header-element hs-dropdown search-dropdown ti-dropdown  lg:!hidden [--auto-close:inside]">
                  <a
                  href="javascript:void(0);" class="header-link dropdown-toggle" id="hs-dropdown-auto-close-inside"  data-bs-toggle="dropdown" aria-expanded="false"
                 > <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"
                      class="header-link-icon">
                      <path
                        d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z">
                      </path>
                    </svg> </a> 

                    <div class="hs-dropdown-menu ti-dropdown-menu hidden" aria-labelledby="hs-dropdown-auto-close-inside">
                      <div>
                        @if (auth()->user()->hasRole(\App\Enums\Role::Applicant) && \Illuminate\Support\Facades\Route::has('applicant.search'))
                        <form method="GET" action="{{ route('applicant.search') }}" role="search">
                          <div class="input-group w-full p-2"> <input type="search" name="q" class="form-control" placeholder="Search...." maxlength="100" autocomplete="off">
                            <button type="submit" class="ti-btn ti-btn-primary-full !mb-0" aria-label="Search"> <i class="fa fa-search" aria-hidden="true"></i> </button>
                          </div>
                        </form>
                       @elseif (auth()->user()->hasRole(\App\Enums\Role::Admin) || auth()->user()->hasRole(\App\Enums\Role::Evaluator))
                      <form method="GET" action="{{ auth()->user()->hasRole(\App\Enums\Role::Admin) ? route('admin.applications.index') : route('evaluator.applications.index') }}" role="search">
                        <div class="input-group w-full p-2"> <input type="search" name="q" class="form-control" placeholder="Search...." maxlength="100" autocomplete="off">
                          <button type="submit" class="ti-btn ti-btn-primary-full !mb-0" aria-label="Search"> <i class="fa fa-search" aria-hidden="true"></i> </button>
                        </div>
                      </form>
                      @endif
                      </div>
                  </div>
                </div>

           

                <!-- light and dark theme -->
                <div class="header-element header-theme-mode hidden !items-center sm:block !py-[1rem] !px-[0.65rem]">
                  <a aria-label="anchor"
                    class="hs-dark-mode-active:hidden flex hs-dark-mode group flex-shrink-0 justify-center items-center gap-2  rounded-full font-medium transition-all text-xs dark:bg-bodybg dark:hover:bg-black/20 dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                    href="javascript:;" data-hs-theme-click-value="dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24" viewBox="0 -960 960 960"
                      width="24">
                      <path
                        d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Zm0-80q88 0 158-48.5T740-375q-20 5-40 8t-40 3q-123 0-209.5-86.5T364-660q0-20 3-40t8-40q-78 32-126.5 102T200-480q0 116 82 198t198 82Zm-10-270Z" />
                    </svg>
                  </a>
                  <a aria-label="anchor"
                    class="hs-dark-mode-active:flex hidden hs-dark-mode group flex-shrink-0 justify-center items-center gap-2  rounded-full font-medium text-defaulttextcolor  transition-all text-xs dark:bg-bodybg  dark:hover:bg-black/20 dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                    href="javascript:;" data-hs-theme-click-value="light">
                    <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" fill="currentColor" height="24"
                      viewBox="0 -960 960 960" width="24">
                      <path
                        d="M480-360q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35Zm0 80q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T680-480q0 83-58.5 141.5T480-280ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Zm326-268Z" />
                    </svg>
                  </a>
                </div>
                <!-- End light and dark theme -->

                <ul id="header-cart-items-scroll" class="hidden"></ul>

                <!--Header Notifictaion -->
                @php
                    $headerNotifications = auth()->user()->appNotifications()->latest()->take(5)->get();
                    $headerUnread = auth()->user()->appNotifications()->where('is_read', false)->count();
                    $isApplicantUser = auth()->user()->hasRole(\App\Enums\Role::Applicant);
                @endphp
                <div
                  class="header-element py-[1rem] px-[0.65rem] notifications-dropdown header-notification hs-dropdown ti-dropdown !hidden md:!flex"
                  data-hs-dropdown-placement="bottom-right">
                  <button id="dropdown-notification" type="button"
                    class="hs-dropdown-toggle relative ti-dropdown-toggle !p-0 !border-0 flex-shrink-0  !rounded-full !shadow-none align-middle text-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24px" viewBox="0 0 24 24"
                      width="24px" fill="currentColor">
                      <path d="M0 0h24v24H0V0z" fill="none" />
                      <path
                        d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z" />
                    </svg>
                    @if ($headerUnread > 0)
                      <span class="flex absolute h-5 w-5 -top-[0.6rem] ltr:right-0 rtl:left-0  ltr:-mr-[0.6rem] rtl:-ml-1">
                        <span class="animate-slow-ping absolute inline-flex top-[7px] -start-[1.4px] h-[10px] w-[10px] !rounded-full bg-success/50 opacity-75"></span>
                        <span class="pulse-success"></span>
                      </span>
                    @endif
                  </button>
                  <div
                    class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu  bg-white !w-[20rem] !border-0 border-defaultborder hidden !m-0"
                    aria-labelledby="dropdown-notification">
                    <div class="menu-header-content bg-primary text-white">
                      <div class="flex items-center justify-between">
                        <h6 class="mb-0 text-[.9375rem] font-semibold text-white">Notifications</h6>
                      </div>
                      <p class="dropdown-title-text subtext mb-0 text-white opacity-[0.6] pb-0 text-[0.75rem] ">You have {{ $headerUnread }} unread notifications</p>
                    </div>
                    <div class="dropdown-divider"></div>
                    <ul class="list-none mb-0" id="header-notification-scroll">
                      @forelse ($headerNotifications as $n)
                        <li class="dropdown-item px-3">
                          <div class="ms-1">
                            <h5 class="notification-label text-defaulttextcolor mb-1">{{ $n->title }}</h5>
                            <div class="notification-subtext">{{ $n->created_at->diffForHumans() }}</div>
                          </div>
                        </li>
                      @empty
                        <li class="dropdown-item px-3"><div class="notification-subtext">No notifications yet.</div></li>
                      @endforelse
                    </ul>
                    @if ($isApplicantUser)
                      <div class="text-center !rounded-bl-md !rounded-br-md dropdown-footer">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('applicant.notifications.index') ? route('applicant.notifications.index') : 'javascript:void(0);' }}" class="text-primary fs-13">VIEW ALL</a>
                      </div>
                    @endif
                  </div>
                </div>
                <!--End Header Notifictaion -->

                <!-- Fullscreen -->
                <div class="header-element header-fullscreen py-[1rem] md:px-[0.65rem] px-2">
                  <!-- Start::header-link -->
                  <a aria-label="anchor" onclick="openFullscreen();" href="javascript:void(0);"
                    class="inline-flex flex-shrink-0 justify-center items-center gap-2  !rounded-full font-medium dark:hover:bg-black/20 dark:text-textmuted dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10">
                    <i class="bx bx-fullscreen full-screen-open header-link-icon"></i>
                    <i class="bx bx-exit-fullscreen full-screen-close header-link-icon hidden"></i>
                  </a>
                  <!-- End::header-link -->
                </div>
                <!-- End Full screen -->

               <!-- Header Profile -->
              <div
                class="header-element md:!px-[0.5rem] px-2 hs-dropdown profile-dropdown !items-center ti-dropdown [--placement:bottom-left]">
              <button id="dropdown-profile" type="button"
                  class="hs-dropdown-toggle ti-dropdown-toggle !gap-2 !p-0 flex-shrink-0 me-0 !rounded-full !shadow-none text-xs align-middle !border-0 !shadow-transparent ">
             <i class="bx bx-user-circle header-link-icon !text-[2rem] !leading-none"></i>
              </button>
                  <div
                    class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu  bg-white  !border-0 border-defaultborder hidden !m-0"
                    aria-labelledby="dropdown-profile">
                    <ul class="dropdown-menu pt-0 header-profile-dropdown dropdown-menu-end main-profile-menu"
                      aria-labelledby="mainHeaderProfile">
                      <li>
                        <div class="main-header-profile bg-primary menu-header-content text-white">
                          <div class="my-auto">
                            <h6 class="mb-0 leading-none text-white">{{ auth()->user()->name }}</h6><span
                              class="text-[.6875rem] opacity-[0.7] leading-none">{{ ucfirst(auth()->user()->role->value) }}</span>
                          </div>
                        </div>
                      </li>
                      <li><a class="dropdown-item text-defaulttextcolor flex " href="{{ route('profile.edit') }}"><i
                            class="bx bx-user-circle text-[1.125rem] me-2 opacity-[0.7]"></i>Profile</a></li>
                      <li>
                        <form method="POST" action="{{ route('logout') }}">
                          @csrf
                          <button type="submit" class="dropdown-item text-defaulttextcolor !rounded-bl-md !rounded-br-md flex w-full"><i
                              class="bx bx-log-out text-[1.125rem] me-2 opacity-[0.7]"></i>Log Out</button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </div>
                <!-- End Header Profile -->


                <!-- End::header-element -->
              </div>
            </div>
          </nav>
        </header>
        <!-- End::Header -->


        <aside class="app-sidebar" id="sidebar">
            @include('layouts.sidebar')
        </aside>

        <!-- Start::content  -->
        <div class="content">
            <!-- Start::main-content -->
            <div class="main-content">
                <div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
                  <div class="my-auto">
                    <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">@yield('page-title')</h5>
                  </div>
                </div>

                @include('layouts.partials.flash')

                @yield('content')
              
            </div>
        </div>
        <!-- End::content  -->
        
        <!-- Footer Start -->
        <footer class="footer mt-auto xl:ps-[15rem]  font-normal font-inter bg-white  leading-normal !text-[0.875rem] shadow-[0_0_0.4rem_rgba(0,0,0,0.1)] dark:bg-bodybg py-4 text-center">
            <div class="container">
                <span class="text-gray dark:text-defaulttextcolor/50"> Copyright © <span id="year"></span> <a
                        href="javascript:void(0);" class="text-defaulttextcolor font-semibold dark:text-defaulttextcolor">PUWERA USOG</a>.
                    Designed with <span class="bi bi-heart-fill text-danger"></span> by <a href="javascript:void(0);">
                        <span class="font-semibold text-primary underline">G.A.S</span>
                    </a> All
                    rights
                    reserved
                </span>
            </div>
        </footer>
        <!-- Footer End -->

    </div>

    <!-- Back To Top -->
    <div class="scrollToTop">
        <span class="arrow"><i class="ri-arrow-up-s-fill text-xl"></i></span>
    </div>

    <div id="responsive-overlay"></div>


    <!-- popperjs -->
    <script src="{{ asset('backend/assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>

    <!-- Color Picker JS -->
    <script src="{{ asset('backend/assets/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>

    <!-- sidebar JS -->
    <script src="{{ asset('backend/assets/js/defaultmenu.js') }}"></script>

    <!-- Switch JS -->
    <script src="{{ asset('backend/assets/js/switch.js') }}"></script>

    <!-- sticky JS -->
    <script src="{{ asset('backend/assets/js/sticky.js') }}"></script>


    <!-- Simplebar JS -->
    <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>

    <!-- Preline JS -->
    <script src="{{ asset('backend/assets/libs/preline/preline.js') }}"></script>

    
    <!-- Custom-Switcher JS -->
    <script src="{{ asset('backend/assets/js/custom-switcher.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('backend/assets/js/custom.js') }}"></script>

    @stack('scripts')
    
    <script src="{{ asset('backend/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
document.addEventListener('submit', function (e) {
    const form = e.target;
    const message = form.dataset.confirm;
    if (!message) return;

    e.preventDefault();
    Swal.fire({
        title: 'Confirmation Required',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#26bf4a',
        cancelButtonColor: '#23b7e5',
    }).then(function (result) {
        if (result.isConfirmed) form.submit();
    });
});
</script>

</body>

</html>
