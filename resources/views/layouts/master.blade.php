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
                    @else
                    <input
                      class="form-control placeholder:!text-headerprimecolor placeholder:opacity-70 placeholder:font-thin placeholder:text-sm"
                      placeholder="Search for anything..." type="search">
                    <button class="btn"><i class="fa fa-search hidden md:block opacity-[0.5]"></i></button>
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
                        @else
                        <div class="input-group w-full p-2"> <input type="text" class="form-control" placeholder="Search....">
                          <div class="ti-btn ti-btn-primary-full !mb-0"> <i class="fa fa-search" aria-hidden="true"></i> </div>
                        </div>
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

        <!-- Start::Off-canvas sidebar-->
        <div id="hs-overlay-chat" class="hs-overlay hidden ti-offcanvas ti-offcanvas-right overflow-auto" tabindex="-1">
          <div class="ti-offcanvas-header !py-2 rounded-none">
            <h5 class="text-[.875rem] uppercase mb-0 text-defaulttextcolor font-semibold" id="sidebarLabel">Notifications</h5>
            <button type="button"
              class="ti-btn flex-shrink-0 p-0  transition-none text-defaulttextcolor dark:text-defaulttextcolor/70 hover:text-gray-700 focus:ring-gray-400 focus:ring-offset-white  dark:hover:text-white/80 dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
              data-hs-overlay="#hs-overlay-chat">
              <span class="sr-only">Close modal</span>
              <i class="ri-close-fill leading-none text-lg"></i>
            </button>
          </div>
          <div class="ti-offcanvas-body rounded-none p-0">
            <ul class="nav nav-tabs  p-4" role="tablist">
              <div class=" rtl:space-x-reverse" aria-label="Tabs" role="tablist" role="tablist">
                <button type="button"
                  class="hs-tab-active:bg-primary w-full mb-2 rounded-[4px] !py-[10px] !px-[16px] text-start hs-tab-active:border-b-transparent text-defaultsize border-0 hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white  bg-light  font-semibold  text-defaulttextcolor dark:text-defaulttextcolor/70  hover:text-gray-700 dark:bg-bodybg2 dark:border-white/10  active"
                  id="chat-item" data-hs-tab="#chat" aria-controls="chat" role="tab">
                  <i class="fe fe-message-circle text-[.9375rem] me-2 inline-flex"></i>Chat
                </button>
                <button type="button"
                  class="hs-tab-active:bg-primary w-full mb-2  rounded-[4px] !py-[10px] !px-[16px] text-start hs-tab-active:border-b-transparent text-defaultsize border-0 hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white   bg-light font-semibold  text-defaulttextcolor dark:text-defaulttextcolor/70  hover:text-gray-700 dark:bg-bodybg2 dark:border-white/10  dark:hover:text-gray-300"
                  id="notification-item" data-hs-tab="#notification" aria-controls="notification" role="tab">
                  <i class="fe fe-bell text-[.9375rem] me-2 inline-flex"></i> Notifications
                </button>
                <button type="button"
                  class="hs-tab-active:bg-primary w-full mb-0 rounded-[4px] !py-[10px] !px-[16px] text-start hs-tab-active:border-b-transparent text-defaultsize border-0 hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white   bg-light font-semibold  text-defaulttextcolor dark:text-defaulttextcolor/70  hover:text-gray-700 dark:bg-bodybg2 dark:border-white/10  dark:hover:text-gray-300"
                  id="friends-item" data-hs-tab="#friends" aria-controls="friends" role="tab">
                  <i class="fe fe-users text-[.9375rem] me-2 inline-flex"></i>Friends
                </button>
              </div>
            </ul>
            <div class="tab-content !border-0 ">
              <div
                class="tab-pane !text-defaulttextcolor dark:text-defaulttextcolor/70 !border-s-0 !border-e-0 !rounded-none !p-0 show border-defaultborder dark:border-defaultborder/10 "
                id="chat" role="tabpanel" aria-labelledby="chat-item">
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-primary avatar-rounded avatar-md">CH</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>New Websites is Created</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">30 mins ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-danger avatar-rounded avatar-md">N</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Prepare For the Next Project</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">2 hours ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-info avatar-rounded avatar-md">S</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Decide the live Discussion</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">3 hours ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-warning avatar-rounded avatar-md">K</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Meeting at 3:00 pm</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">4 hours ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-success avatar-rounded avatar-md">R</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Prepare for Presentation</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">1 day ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-pinkmain avatar-rounded avatar-md">MS</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Prepare for Presentation</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">1 day ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex items-center border-b border-defaultborder dark:border-defaultborder/10  p-3">
                  <div class="">
                    <span class="avatar bg-purplemain avatar-rounded avatar-md">L</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Prepare for Presentation</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">45 minutes ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="list flex border-b border-defaultborder dark:border-defaultborder/10 items-center p-3">
                  <div class="">
                    <span class="avatar bg-indigomain avatar-rounded avatar-md">U</span>
                  </div>
                  <a class="w-full ms-3" href="javascript:void(0);">
                    <p class="mb-0 flex ">
                      <b>Prepare for Presentation</b>
                    </p>
                    <div class="flex justify-between items-center">
                      <div class="flex items-center">
                        <i class="fa-regular fa-clock text-textmuted me-1 text-[.6875rem]"></i>
                        <small class="text-textmuted ms-auto">2 days ago</small>
                        <p class="mb-0"></p>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
              <div
                class="tab-pane !text-defaulttextcolor dark:text-defaulttextcolor/70 !border-s-0 !border-e-0 !rounded-none !p-0 border-defaultborder dark:border-defaultborder/10  hidden"
                id="notification" role="tabpanel" aria-labelledby="notification-item">
                <div class="ti-list-group ti-list-group-flush ">
                  <div class="ti-list-group-item !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/1.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Madeleine</strong> Hey! there I' am available....
                      <div class="small text-textmuted">
                        3 hours ago
                      </div>
                    </div>
                  </div>
                  <div class="ti-list-group-item !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/2.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Anthony</strong> New product Launching...
                      <div class="small text-textmuted">
                        5 hour ago
                      </div>
                    </div>
                  </div>
                  <div class="ti-list-group-item !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/3.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Olivia</strong> New Schedule Realease......
                      <div class="small text-textmuted">
                        45 minutes ago
                      </div>
                    </div>
                  </div>
                  <div class="ti-list-group-item !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/4.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Madeleine</strong> Hey! there I' am available....
                      <div class="small text-textmuted">
                        3 hours ago
                      </div>
                    </div>
                  </div>
                  <div class="ti-list-group-item !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/5.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Anthony</strong> New product Launching...
                      <div class="small text-textmuted">
                        5 hour ago
                      </div>
                    </div>
                  </div>
                  <div class="ti-list-group-item !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Olivia</strong> New Schedule Realease......
                      <div class="small text-textmuted">
                        45 minutes ago
                      </div>
                    </div>
                  </div>
                  <div
                    class="ti-list-group-item  !border-b border-defaultborder dark:border-defaultborder/10 !border-s-0 !border-e-0 !border-t-0 flex  items-center">
                    <span class="avatar avatar-lg avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/7.jpg') }}" alt="img">
                    </span>
                    <div class="ms-3">
                      <strong>Olivia</strong> Hey! there I' am available....
                      <div class="small text-textmuted">
                        12 minutes ago
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="tab-pane !text-defaulttextcolor dark:text-defaulttextcolor/70 !border-s-0 !border-e-0 !rounded-none !p-0 border-defaultborder dark:border-defaultborder/10  active hidden"
                id="friends" role="tabpanel" aria-labelledby="friends-item">
                <div class="ti-list-group ti-list-group-flush ">
                  <div class="ti-list-group-item flex !border-t-0 items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/1.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Mozelle Belt</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/2.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Florinda Carasco</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/5.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Alina Bernier</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Zula Mclaughin</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/8.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Isidro Heide</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/8.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Mozelle Belt</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/9.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Florinda Carasco</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/10.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Alina Bernier</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/11.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Zula Mclaughin</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/12.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Isidro Heide</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/2.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Florinda Carasco</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/2.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Alina Bernier</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex  items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/3.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Zula Mclaughin</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                  <div class="ti-list-group-item flex !border-b border-defaultborder dark:border-defaultborder/10 items-center">
                    <span class="avatar avatar-md online avatar-rounded flex-shrink-0">
                      <img src="{{ asset('backend/assets/images/faces/4.jpg') }}" alt="img">
                    </span>
                    <div class="ms-2">
                      <div class="font-semibold" data-hs-overlay="#chatmodel">Isidro Heide</div>
                    </div>
                    <div class="ms-auto">
                      <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light" data-hs-overlay="#chatmodel"><i
                          class="fab fa-facebook-messenger"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- End::Off-canvas sidebar-->

        <!--chat-modal-->
        <div class="hs-overlay hidden ti-modal" id="chatmodel">
          <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
            <div class="ti-modal-content chat !border-0">
              <div class="box overflow-hidden !mb-0 !border-0 !shadow-none">
                <div class="action-header  flex items-center clearfix">
                  <div class="float-start xs:hidden flex">
                    <div class="avatar avatar-lg rounded-circle me-3"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}"
                        class="rounded-circle user_img" alt="img"> </div>
                    <div class="items-center">
                      <h5 class="text-fixed-white mb-0">Daneil Scott</h5> <span class="dot-label bg-success"></span><span
                        class="me-3 text-fixed-white">online</span>
                    </div>
                  </div>
                  <ul class="ah-actions actions ms-auto items-center float-end">
                    <li class="call-icon"> <a href="#" class="hidden md:block phone-button" data-hs-overlay="#audiomodal"> <i
                          class="fe fe-phone"></i> </a> </li>
                    <li class="video-icon"> <a href="#" class="hidden md:block phone-button" data-hs-overlay="#videomodal"> <i
                          class="fe fe-video"></i> </a> </li>
                    <li class="hs-dropdown ti-dropdown">
                      <a href="#" data-bs-toggle="dropdown" aria-expanded="true"> <i class="fe fe-more-vertical"></i> </a>
                      <ul class="ti-dropdown-menu hs-dropdown-menu dropdown-menu-end hidden">
                        <li class="ti-dropdown-item"><i class="fa fa-user-circle"></i> View profile</li>
                        <li class="ti-dropdown-item"><i class="fa fa-users"></i>Add friends</li>
                        <li class="ti-dropdown-item"><i class="fa fa-plus"></i> Add to group</li>
                        <li class="ti-dropdown-item"><i class="fa fa-ban"></i> Block</li>
                      </ul>
                    </li>
                    <li> <a href="" class="" data-bs-dismiss="modal" aria-label="Close"> <i
                          class="fe fe-x-circle text-fixed-white"></i> </a> </li>
                  </ul>
                </div>
                <div class="box-body msg_card_body">
                  <div class="chat-box-single-line"> <abbr
                      class="timestamp !text-defaulttextcolor dark:!text-defaulttextcolor/70">February 1st, 2019</abbr> </div>
                  <div class="flex justify-start">
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                    <div class="msg_cotainer"> Hi, how are you Jenna Side? <span class="msg_time">8:40 AM, Today</span> </div>
                  </div>
                  <div class="flex justify-end ">
                    <div class="msg_cotainer_send"> Hi Connor Paige i am good tnx how about you? <span
                        class="msg_time_send">8:55 AM, Today</span> </div>
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/9.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                  </div>
                  <div class="flex justify-start ">
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                    <div class="msg_cotainer"> I am good too, thank you for your chat template <span class="msg_time">9:00 AM,
                        Today</span> </div>
                  </div>
                  <div class="flex justify-end ">
                    <div class="msg_cotainer_send"> You welcome Connor Paige <span class="msg_time_send">9:05 AM, Today</span>
                    </div>
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/9.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                  </div>
                  <div class="flex justify-start ">
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                    <div class="msg_cotainer"> Yo, Can you update Views? <span class="msg_time">9:07 AM, Today</span> </div>
                  </div>
                  <div class="flex justify-end mb-4">
                    <div class="msg_cotainer_send"> But I must explain to you how all this mistaken born and I will give <span
                        class="msg_time_send">9:10 AM, Today</span> </div>
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/9.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                  </div>
                  <div class="flex justify-start ">
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                    <div class="msg_cotainer"> Yo, Can you update Views? <span class="msg_time">9:07 AM, Today</span> </div>
                  </div>
                  <div class="flex justify-end mb-4">
                    <div class="msg_cotainer_send"> But I must explain to you how all this mistaken born and I will give <span
                        class="msg_time_send">9:10 AM, Today</span> </div>
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/9.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                  </div>
                  <div class="flex justify-start ">
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                    <div class="msg_cotainer"> Yo, Can you update Views? <span class="msg_time">9:07 AM, Today</span> </div>
                  </div>
                  <div class="flex justify-end mb-4">
                    <div class="msg_cotainer_send"> But I must explain to you how all this mistaken born and I will give <span
                        class="msg_time_send">9:10 AM, Today</span> </div>
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/9.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                  </div>
                  <div class="flex justify-start">
                    <div class="img_cont_msg"> <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-circle user_img_msg"
                        alt="img"> </div>
                    <div class="msg_cotainer"> Okay Bye, text you later.. <span class="msg_time">9:12 AM, Today</span> </div>
                  </div>
                </div>
                <div class="box-footer border-t">
                  <div class="msb-reply flex">
                    <div class="input-group"> <input type="text" class="form-control " placeholder="Typing...."> <button
                        type="button" class="ti-btn ti-btn-primary-full !mb-0"> <i class="far fa-paper-plane"
                          aria-hidden="true"></i> </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--chat-modal-->


        <!--Video Modal -->
        <div id="videomodal" class="hs-overlay hidden ti-modal">
          <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
            <div class="ti-modal-content !bg-[#3b4863] !border-0">
              <div class="mx-auto text-center p-[3rem]">
                <button type="button"
                  class="hs-dropdown-toggle relative -end-[226px] -top-[29px] !text-[1.5rem] !font-medium text-white"
                  data-hs-overlay="#videomodal">
                  <span class="sr-only">Close</span>
                  <i class="bi bi-x"></i>
                </button>
                <h5 class="text-white">Valex Video call</h5>
                <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-full !h-[90px]  mt-4 mb-3 inline-flex" alt="img">
                <h4 class="mb-1 font-semibold text-white">Daneil Scott</h4>
                <h6 class="loading animate-loadingtext text-white">Calling...</h6>
                <div class="mt-[3rem] mb-[2rem]">
                  <div class="grid grid-cols-12 gap-x-4">
                    <div class="col-span-4">
                      <a class="icon icon-shape rounded-full mb-0" href="javascript:void(0);">
                        <i class="fas fa-video-slash"></i>
                      </a>
                    </div>
                    <div class="col-span-4">
                      <a class="icon icon-shape rounded-full text-white mb-0" href="javascript:void(0);"
                        data-hs-overlay="#videomodal">
                        <i class="fas fa-phone !bg-danger !text-white"></i>
                      </a>
                    </div>
                    <div class="col-span-4">
                      <a class="icon icon-shape rounded-full mb-0" href="javascript:void(0);">
                        <i class="fas fa-microphone-slash"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div><!-- modal-body -->
            </div>
          </div><!-- modal-dialog -->
        </div>
        <!--End modal -->

        <!-- Audio Modal -->
        <div id="audiomodal" class="hs-overlay hidden ti-modal">
          <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
            <div class="ti-modal-content border-0">
              <div class="mx-auto text-center p-[3rem]">
                <button type="button"
                  class="hs-dropdown-toggle relative -end-[226px] -top-[29px] !text-[1.5rem] !font-medium text-[#8c9097]"
                  data-hs-overlay="#audiomodal">
                  <span class="sr-only">Close</span>
                  <i class="bi bi-x"></i>
                </button>
                <h6 class="text-defaulttextcolor dark:text-defaulttextcolor/70">Valex Voice call</h6>
                <img src="{{ asset('backend/assets/images/faces/6.jpg') }}" class="rounded-full !h-[90px] mt-6 mb-4 inline-flex" alt="img">
                <h5 class="mb-1 font-medium text-defaulttextcolor dark:text-defaulttextcolor/70">Daneil Scott</h5>
                <h6 class="loading animate-loadingtext text-defaulttextcolor dark:text-defaulttextcolor/70">Calling...</h6>
                <div class="mt-[2rem] mb-[2rem]">
                  <div class="grid grid-cols-12 gap-x-4">
                    <div class="col-span-4">
                      <a class="icon icon-shape rounded-circle mb-0" href="javascript:void(0);">
                        <i class="fas fa-volume-up !bg-light !text-defaulttextcolor"></i>
                      </a>
                    </div>
                    <div class="col-span-4">
                      <a class="icon icon-shape rounded-circle text-white mb-0" href="javascript:void(0);"
                        data-hs-overlay="#audiomodal">
                        <i class="fas fa-phone text-white !bg-success"></i>
                      </a>
                    </div>
                    <div class="col-span-4">
                      <a class="icon icon-shape  rounded-circle mb-0" href="javascript:void(0);">
                        <i class="fas fa-microphone-slash !bg-light !text-defaulttextcolor"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div><!-- modal-body -->
            </div>
          </div><!-- modal-dialog -->
        </div>
        <!--End modal -->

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

        <!-- ========== Search Modal ========== -->
        <div id="search-modal" class="hs-overlay ti-modal hidden mt-[1.75rem]">
          <div class="ti-modal-box">
            <div class="ti-modal-content !border !border-defaultborder dark:!border-defaultborder/10 !rounded-[0.5rem]">
              <div class="ti-modal-body">

                <div class="input-group border-[2px] border-primary rounded-[0.25rem] w-full flex">
                  <a href="javascript:void(0);"
                    class="input-group-text flex items-center bg-light border-e-[#dee2e6] !py-[0.375rem] !px-[0.75rem] !rounded-none !text-[0.875rem]"
                    id="Search-Grid"><i class="fe fe-search header-link-icon text-[0.875rem]"></i></a>

                  <input type="search" class="form-control border-0 px-2 !text-[0.8rem] w-full focus:ring-transparent"
                    placeholder="Search" aria-label="Username">

                  <a href="javascript:void(0);" class="flex items-center input-group-text bg-light !py-[0.375rem] !px-[0.75rem]"
                    id="voice-search"><i class="fe fe-mic header-link-icon"></i></a>
                  <div class="hs-dropdown ti-dropdown">
                    <a href="javascript:void(0);"
                      class="flex items-center hs-dropdown-toggle ti-dropdown-toggle btn btn-light btn-icon !bg-light !py-[0.375rem] !rounded-none !px-[0.75rem] text-[0.95rem] h-[2.413rem] w-[2.313rem]">
                      <i class="fe fe-more-vertical"></i>
                    </a>

                    <ul class="absolute hs-dropdown-menu ti-dropdown-menu !-mt-2 !p-0 hidden">
                      <li><a
                          class="ti-dropdown-item flex text-defaulttextcolor dark:text-defaulttextcolor/70 !py-[0.5rem] !px-[0.9375rem] !text-[0.8125rem] font-[500]"
                          href="#">Action</a></li>
                      <li><a
                          class="ti-dropdown-item flex text-defaulttextcolor dark:text-defaulttextcolor/70 !py-[0.5rem] !px-[0.9375rem] !text-[0.8125rem] font-[500]"
                          href="#">Another action</a></li>
                      <li><a
                          class="ti-dropdown-item flex text-defaulttextcolor dark:text-defaulttextcolor/70 !py-[0.5rem] !px-[0.9375rem] !text-[0.8125rem] font-[500]"
                          href="#">Something else here</a></li>
                      <li>
                        <hr class="dropdown-divider">
                      </li>
                      <li><a
                          class="ti-dropdown-item flex text-defaulttextcolor dark:text-defaulttextcolor/70 !py-[0.5rem] !px-[0.9375rem] !text-[0.8125rem] font-[500]"
                          href="#">Separated link</a></li>
                    </ul>
                  </div>
                </div>
                <div class="mt-5">
                  <p class="font-normal  text-[#8c9097] text-[0.813rem] dark:text-gray-200 mb-2">Are You Looking For...</p>

                  <span class="search-tags text-[0.75rem] !py-[0rem] !px-[0.55rem] dark:border-defaultborder/10"><i class="fe fe-user me-2"></i>People<a
                      href="javascript:void(0)" class="tag-addon header-remove-btn"><span class="sr-only">Remove badge</span><i class="fe fe-x"></i></a></span>
                  <span class="search-tags text-[0.75rem] !py-[0rem] !px-[0.55rem] dark:border-defaultborder/10"><i class="fe fe-file-text me-2"></i>Pages<a
                      href="javascript:void(0)" class="tag-addon header-remove-btn"><span class="sr-only">Remove badge</span><i class="fe fe-x"></i></a></span>
                  <span class="search-tags text-[0.75rem] !py-[0rem] !px-[0.55rem] dark:border-defaultborder/10"><i
                      class="fe fe-align-left me-2"></i>Articles<a href="javascript:void(0)" class="tag-addon header-remove-btn"><span class="sr-only">Remove badge</span><i
                        class="fe fe-x"></i></a></span>
                  <span class="search-tags text-[0.75rem] !py-[0rem] !px-[0.55rem] dark:border-defaultborder/10"><i class="fe fe-server me-2"></i>Tags<a
                      href="javascript:void(0)" class="tag-addon header-remove-btn"><span class="sr-only">Remove badge</span><i class="fe fe-x"></i></a></span>

                </div>


                <div class="my-[1.5rem]">
                  <p class="font-normal  text-[#8c9097] text-[0.813rem] mb-2">Recent Search :</p>

                  <div id="dismiss-alert" role="alert"
                    class="!p-2 border dark:border-defaultborder/10 rounded-[0.3125rem] flex items-center text-defaulttextcolor dark:text-defaulttextcolor/70 !mb-2 !text-[0.8125rem] alert">
                    <a href="notifications.html"><span>Notifications</span></a>
                    <a class="ms-auto leading-none" href="javascript:void(0);" data-hs-remove-element="#dismiss-alert"><i
                        class="fe fe-x !text-[0.8125rem] text-[#8c9097]"></i></a>
                  </div>

                  <div id="dismiss-alert" role="alert"
                    class="!p-2 border dark:border-defaultborder/10 rounded-[0.3125rem] flex items-center text-defaulttextcolor dark:text-defaulttextcolor/70 !mb-2 !text-[0.8125rem] alert">
                    <a href="alerts.html"><span>Alerts</span></a>
                    <a class="ms-auto leading-none" href="javascript:void(0);" data-hs-remove-element="#dismiss-alert"><i
                        class="fe fe-x !text-[0.8125rem] text-[#8c9097]"></i></a>
                  </div>

                  <div id="dismiss-alert" role="alert"
                    class="!p-2 border dark:border-defaultborder/10 rounded-[0.3125rem] flex items-center text-defaulttextcolor dark:text-defaulttextcolor/70 !mb-0 !text-[0.8125rem] alert">
                    <a href="mail.html"><span>Mail</span></a>
                    <a class="ms-auto lh-1" href="javascript:void(0);" data-hs-remove-element="#dismiss-alert"><i
                        class="fe fe-x !text-[0.8125rem] text-[#8c9097]"></i></a>
                  </div>
                </div>
              </div>

              <div class="ti-modal-footer !py-[1rem] !px-[1.25rem]">
                <div class="inline-flex rounded-md  shadow-sm">
                  <button type="button"
                    class="ti-btn-group !px-[0.75rem] !py-[0.45rem]  rounded-s-[0.25rem] !rounded-tr-none !rounded-br-none ti-btn-primary !text-[0.75rem] dark:border-white/10">
                    Search
                  </button>
                  <button type="button"
                    class="ti-btn-group  ti-btn-primary-full rounded-e-[0.25rem] dark:border-white/10 !text-[0.75rem] !rounded-tl-none !rounded-bl-none !px-[0.75rem] !py-[0.45rem]">
                    Clear Recents
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- ========== END Search Modal ========== -->
        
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
