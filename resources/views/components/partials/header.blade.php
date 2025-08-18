 <header id="page-topbar">
     <div class="layout-width">
         <div class="navbar-header">
             <div class="d-flex">
                 <!-- LOGO -->
                 <div class="navbar-brand-box horizontal-logo">
                     <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                         <span class="logo-sm">
                             <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="22">
                         </span>
                         <span class="logo-lg">
                             <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="22">
                         </span>
                     </a>

                     <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                         <span class="logo-sm">
                             <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="22">
                         </span>
                         <span class="logo-lg">
                             <img src="{{ asset('assets/images/logo-light.png') }}" alt="" height="17">
                         </span>
                     </a>
                 </div>

                 <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                     id="topnav-hamburger-icon">
                     <span class="hamburger-icon">
                         <span></span>
                         <span></span>
                         <span></span>
                     </span>
                 </button>
             </div>

             <div class="d-flex align-items-center">


                 <!-- Theme Switcher -->

                 <div class="ms-1 header-item d-none d-sm-flex">
                     <button type="button"
                         class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                         <i class='bx bx-moon fs-22'></i>
                     </button>
                 </div>


                 {{-- <!-- Notifications Dropdown -->
                 <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                     <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                         id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                         aria-haspopup="true" aria-expanded="false">
                         <i class='bx bx-bell fs-22'></i>
                         <span
                             class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">3</span>
                     </button>

                     <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                         aria-labelledby="page-header-notifications-dropdown">
                         <div class="dropdown-head bg-primary bg-pattern rounded-top">
                             <div class="p-3">
                                 <div class="row align-items-center">
                                     <div class="col">
                                         <h6 class="m-0 fs-16 fw-semibold text-white">التنبيهات</h6>
                                     </div>
                                     <div class="col-auto">
                                         <span class="badge bg-light-subtle text-body fs-13">3 جديدة</span>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <div class="py-2 px-2" data-simplebar style="max-height: 300px;">
                             <!-- تنبيه 1 -->
                             <div class="text-reset notification-item d-block dropdown-item position-relative">
                                 <div class="d-flex">
                                     <div class="avatar-xs me-3 flex-shrink-0">
                                         <span class="avatar-title bg-danger-subtle text-danger rounded-circle fs-16">
                                             <i class="bx bx-error"></i>
                                         </span>
                                     </div>
                                     <div class="flex-grow-1">
                                         <a href="#!" class="stretched-link">
                                             <h6 class="mt-0 mb-2 lh-base">جلسة محكمة يوم الأحد الساعة 9:00 صباحًا</h6>
                                         </a>
                                         <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                             <span><i class="mdi mdi-clock-outline"></i> قبل 10 دقائق</span>
                                         </p>
                                     </div>
                                 </div>
                             </div>

                             <!-- تنبيه 2 -->
                             <div class="text-reset notification-item d-block dropdown-item position-relative">
                                 <div class="d-flex">
                                     <div class="avatar-xs me-3 flex-shrink-0">
                                         <span class="avatar-title bg-success-subtle text-success rounded-circle fs-16">
                                             <i class="bx bx-check-circle"></i>
                                         </span>
                                     </div>
                                     <div class="flex-grow-1">
                                         <a href="#!" class="stretched-link">
                                             <h6 class="mt-0 mb-2 lh-base">تم اعتماد الفاتورة رقم #INV204</h6>
                                         </a>
                                         <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                             <span><i class="mdi mdi-clock-outline"></i> قبل ساعة</span>
                                         </p>
                                     </div>
                                 </div>
                             </div>

                             <!-- تنبيه 3 -->
                             <div class="text-reset notification-item d-block dropdown-item position-relative">
                                 <div class="d-flex">
                                     <div class="avatar-xs me-3 flex-shrink-0">
                                         <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-16">
                                             <i class="bx bx-message-alt-detail"></i>
                                         </span>
                                     </div>
                                     <div class="flex-grow-1">
                                         <a href="#!" class="stretched-link">
                                             <h6 class="mt-0 mb-2 lh-base">يرجى مراجعة عقد التوكيل الجديد</h6>
                                         </a>
                                         <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                             <span><i class="mdi mdi-clock-outline"></i> قبل 3 ساعات</span>
                                         </p>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <div class="p-2 border-top text-center">
                             <a href="#" class="btn btn-sm btn-soft-success">عرض كل التنبيهات</a>
                         </div>
                     </div>
                 </div> --}}
                 <livewire:admin.alarms.alarms-and-notifications />



                 <div class="dropdown ms-sm-3 header-item topbar-user">
                     <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                         aria-haspopup="true" aria-expanded="false">
                         <span class="d-flex align-items-center">
                             <img class="rounded-circle header-profile-user"
                                 src="{{ auth()->user()->profilePictureUrl() }}" alt="{{ auth()->user()->name }}">
                             <span class="text-start ms-xl-2">
                                 <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                                     {{ auth()->user()->name }}
                                 </span>
                                 <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">
                                     {{ auth()->user()->role === 'admin' ? 'مدير النظام' : 'مستخدم' }}
                                 </span>
                             </span>
                         </span>
                     </button>
                     <div class="dropdown-menu dropdown-menu-end">
                         <!-- مرحبًا -->
                         <h6 class="dropdown-header">مرحبًا {{ auth()->user()->name }} 👋</h6>

                         <!-- الملف الشخصي -->
                         <a class="dropdown-item {{ Route::has('profile.show') ? '' : 'disabled text-decoration-line-through' }}"
                             href="{{ Route::has('profile.show') ? route('profile.show') : 'javascript:void(0);' }}">
                             <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                             <span class="align-middle">الملف الشخصي</span>
                         </a>


                         <!-- التنبيهات -->
                         <a class="dropdown-item {{ Route::has('alerts.index') ? '' : 'disabled text-decoration-line-through' }}"
                             href="{{ Route::has('alerts.index') ? route('alerts.index') : 'javascript:void(0);' }}">
                             <i class="mdi mdi-bell-outline text-muted fs-16 align-middle me-1"></i>
                             <span class="align-middle">التنبيهات</span>
                         </a>
                         <!-- الإعدادات -->
                         <a class="dropdown-item {{ Route::has('admin.settings') ? '' : 'disabled text-decoration-line-through' }}"
                             href="{{ Route::has('admin.settings') ? route('admin.settings') : 'javascript:void(0);' }}">
                             <i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i>
                             <span class="align-middle">الإعدادات</span>
                         </a>

                         <div class="dropdown-divider"></div>
                         <!-- تسجيل الخروج -->
                         <form method="POST" action="{{ route('logout') }}">
                             @csrf
                             <button class="dropdown-item" type="submit">
                                 <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                 <span class="align-middle">تسجيل الخروج</span>
                             </button>
                         </form>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </header>
