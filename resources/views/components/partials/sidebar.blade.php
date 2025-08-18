<!-- ==========  Left Sidebar ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="30">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="" height="30">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="30">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('assets/images/logo-light.png') }}" alt="" height="30">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>القوائم الرئيسية</span></li>

                @php
                    $isCasesOpen = request()->routeIs('admin.cases.*') || request()->routeIs('admin.sessions.*');
                @endphp
                <!-- لوحة التحكم -->
                <li class="nav-item">
                    @if (Route::has('admin.dashboard'))
                        <a class="nav-link menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                            href="{{ route('admin.dashboard') }}">
                            <i class="ri-dashboard-2-line"></i><span>لوحة التحكم</span>
                        </a>
                    @else
                        <a class="nav-link text-decoration-line-through text-muted" href="javascript:void(0);">
                            <i class="ri-dashboard-2-line"></i><span>لوحة التحكم</span>
                        </a>
                    @endif
                </li>

                @php
                    $isCasesOpen = request()->routeIs('admin.case*') || request()->routeIs('admin.sessions.*');
                @endphp

                <!-- القضايا -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ $isCasesOpen ? '' : 'collapsed' }}" href="#sidebarCases"
                        data-bs-toggle="collapse" role="button" aria-expanded="{{ $isCasesOpen ? 'true' : 'false' }}">
                        <i class="ri-file-list-3-line"></i><span>القضايا</span>
                    </a>

                    <div class="collapse menu-dropdown {{ $isCasesOpen ? 'show' : '' }}" id="sidebarCases">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                @if (Route::has('admin.cases.index'))
                                    <a href="{{ route('admin.cases.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.cases.index') ? 'active' : '' }}">
                                        كل القضايا
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">كل
                                        القضايا</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.cases.create'))
                                    <a href="{{ route('admin.cases.create') }}"
                                        class="nav-link {{ request()->routeIs('admin.cases.create') ? 'active' : '' }}">
                                        إضافة قضية جديدة
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">إضافة
                                        قضية جديدة</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.case.sessions.index'))
                                    <a href="{{ route('admin.case.sessions.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.case.sessions.index') ? 'active' : '' }}">
                                        متابعة الجلسات
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">متابعة
                                        الجلسات</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.cases.archive'))
                                    <a href="{{ route('admin.cases.archive') }}"
                                        class="nav-link {{ request()->routeIs('admin.cases.archive') ? 'active' : '' }}">
                                        أرشيف القضايا
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">أرشيف
                                        القضايا</a>
                                @endif
                            </li>

                        </ul>
                    </div>
                </li>


                <!-- التنبيهات -->
                <li class="nav-item">
                    @if (Route::has('admin.alarms.index'))
                        <a class="nav-link menu-link {{ request()->routeIs('admin.alarms.index') ? 'active' : '' }}"
                            href="{{ route('admin.alarms.index') }}">
                            <i class="ri-notification-2-line"></i><span>التنبيهات والمهام</span>
                        </a>
                    @else
                        <a class="nav-link text-decoration-line-through text-muted" href="#">
                            <i class="ri-notification-2-line"></i><span>التنبيهات والمهام</span>
                        </a>
                    @endif
                </li>

                <!-- الفواتير -->
                <li class="nav-item">
                    @if (Route::has('admin.invoices.index'))
                        <a class="nav-link menu-link {{ request()->routeIs('admin.invoices.index') ? 'active' : '' }}"
                            href="{{ route('admin.invoices.index') }}">
                            <i class="ri-file-paper-line"></i><span>الفواتير</span>
                        </a>
                    @else
                        <a class="nav-link text-decoration-line-through text-muted" href="#">
                            <i class="ri-file-paper-line"></i><span>الفواتير</span>
                        </a>
                    @endif
                </li>

                <!-- عروض الأسعار -->
                <li class="nav-item">
                    @if (Route::has('admin.price.offer.index'))
                        <a class="nav-link menu-link {{ request()->routeIs('admin.price.offer.index') ? 'active' : '' }}"
                            href="{{ route('admin.price.offer.index') }}">
                            <i class="ri-price-tag-3-line"></i><span>عروض الأسعار</span>
                        </a>
                    @else
                        <a class="nav-link text-decoration-line-through text-muted" href="#">
                            <i class="ri-price-tag-3-line"></i><span>عروض الأسعار</span>
                        </a>
                    @endif
                </li>

                @php
                    $isReceiptsOpen = request()->routeIs('admin.receipt*') || request()->routeIs('admin.payment*');
                @endphp

                <!-- السندات المالية -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ $isReceiptsOpen ? '' : 'collapsed' }}" href="#sidebarReceipts"
                        data-bs-toggle="collapse" role="button"
                        aria-expanded="{{ $isReceiptsOpen ? 'true' : 'false' }}">
                        <i class="ri-wallet-line"></i><span>السندات المالية</span>
                    </a>

                    <div class="collapse menu-dropdown {{ $isReceiptsOpen ? 'show' : '' }}" id="sidebarReceipts">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                @if (Route::has('admin.receipt.vouchers.index'))
                                    <a href="{{ route('admin.receipt.vouchers.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.receipt.vouchers.index') ? 'active' : '' }}">
                                        سند قبض
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سند
                                        قبض</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.payment.vouchers.index'))
                                    <a href="{{ route('admin.payment.vouchers.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.payment.vouchers.index') ? 'active' : '' }}">
                                        سند صرف
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سند
                                        صرف</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.receipt.vouchers.general.index'))
                                    <a href="{{ route('admin.receipt.vouchers.general.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.receipt.vouchers.general.index') ? 'active' : '' }}">
                                        سند قبض عام
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سند قبض
                                        عام</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.payment.vouchers.general.index'))
                                    <a href="{{ route('admin.payment.vouchers.general.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.payment.vouchers.general.index') ? 'active' : '' }}">
                                        سند صرف عام
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سند صرف
                                        عام</a>
                                @endif
                            </li>

                        </ul>
                    </div>
                </li>



                @php
                    $isReportsOpen = request()->routeIs('admin.reports.*');
                @endphp

                <!-- التقارير -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ $isReportsOpen ? '' : 'collapsed' }}" href="#sidebarReports"
                        data-bs-toggle="collapse" role="button"
                        aria-expanded="{{ $isReportsOpen ? 'true' : 'false' }}">
                        <i class="ri-bar-chart-line"></i><span>التقارير</span>
                    </a>

                    <div class="collapse menu-dropdown {{ $isReportsOpen ? 'show' : '' }}" id="sidebarReports">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                @if (Route::has('admin.reports.cases'))
                                    <a href="{{ route('admin.reports.cases') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.cases') ? 'active' : '' }}">
                                        بيانات القضايا
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">بيانات
                                        القضايا</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.receipt.vouchers'))
                                    <a href="{{ route('admin.reports.receipt.vouchers') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.receipt.vouchers') ? 'active' : '' }}">
                                        سندات قبض القضايا
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سندات
                                        قبض القضايا</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.general.receipt.vouchers'))
                                    <a href="{{ route('admin.reports.general.receipt.vouchers') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.general.receipt.vouchers') ? 'active' : '' }}">
                                        سندات قبض عامة
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سندات
                                        قبض عامة</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.payment.vouchers'))
                                    <a href="{{ route('admin.reports.payment.vouchers') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.payment.vouchers') ? 'active' : '' }}">
                                        سندات صرف القضايا
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">سندات
                                        صرف القضايا</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.general.payment.vouchers'))
                                    <a href="{{ route('admin.reports.general.payment.vouchers') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.general.payment.vouchers') ? 'active' : '' }}">
                                        سندات صرف عامة
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">
                                         سندات صرف عامة
                                    </a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.debts'))
                                    <a href="{{ route('admin.reports.debts') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.debts') ? 'active' : '' }}">
                                        كشف مديونيات
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">كشف
                                        مديونيات</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.balances'))
                                    <a href="{{ route('admin.reports.balances') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.balances') ? 'active' : '' }}">
                                        أرصدة مستحقة
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">أرصدة
                                        مستحقة</a>
                                @endif
                            </li>

                            <li class="nav-item">
                                @if (Route::has('admin.reports.case.profits'))
                                    <a href="{{ route('admin.reports.case.profits') }}"
                                        class="nav-link {{ request()->routeIs('admin.reports.case.profits') ? 'active' : '' }}">
                                        أرباح القضايا
                                    </a>
                                @else
                                    <a href="#" class="nav-link text-decoration-line-through text-muted">أرباح
                                        القضايا</a>
                                @endif
                            </li>
                        </ul>
                    </div>
                </li>


            </ul>

        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
