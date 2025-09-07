<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>
    <nav class="vertnav navbar navbar-light">
        <!-- nav bar -->

        <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('admin.dashboard') }}">
                @if (App::getLocale() === 'ar')
                    <img src="{{ asset('asset/assets/images/LogoRtl.png') }}" width="" height=""
                        alt="menu" style="margin-right: -37px;">
                @else
                    <img src="{{ asset('asset/assets/images/logo_sidebar.png') }}" width="" height=""
                        alt="menu" style="margin-left:-1rem;">
                @endif


            </a>
        </div>

        @if (Auth::guard('superAdmin')->check())
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown">
                    <a href="{{ route('superAdmin.dashboard') }}" class="dropdown-toggle nav-link">
                        <img src="{{ asset('asset/assets/images/home.png') }}" width="18" height="18"
                            alt="home">
                        <span class="ml-3 item-text">{{ trans('sidebar.Dashboard') }}</span><span
                            class="sr-only">(current)</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="dashboard">
                        <li class="nav-item active">
                            <a class="nav-link pl-3" href="{{ route('superAdmin.dashboard') }}"><span
                                    class="ml-1 item-text">{{ trans('sidebar.Home') }}</span></a>
                        </li>
                    </ul>

                </li>
                <li class="nav-item w-100">
                    <a href="{{ route('nursery') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/teacher.png') }}" width="18" height="18"
                            alt="reports">
                        <span class="ml-3 item-text">الحضانات</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="{{ route('package.index') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/note-2.png') }}" width="18" height="18"
                            alt="reports">
                        <span class="ml-3 item-text">الباقات</span>
                    </a>
                </li>
              	<li class="nav-item w-100">
                    <a href="{{ route('payments.index') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/note-2.png') }}" width="18" height="18"
                            alt="reports">
                        <span class="ml-3 item-text">ادارة المدفوعات</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="{{ route('police.index') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/setting-2.png') }}" width="18" height="18"
                            alt="settings">
                        <span class="ml-3 item-text">policy</span>
                    </a>
                </li>

            </ul>
        @else
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/home.png') }}" width="18" height="18"
                            alt="home">
                        <span class="ml-3 item-text">{{ trans('sidebar.Dashboard') }}</span><span
                            class="sr-only">(current)</span>
                    </a>

                </li>
            </ul>
            @if(auth()->user()->hasAnyPermission(['access kid', 'access teacher', 'access classroom','access group','access subject']))
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown" id="centerr">
                    <a href="#center" data-toggle="collapse" id="content" aria-expanded="false"
                        class="dropdown-toggle nav-link ">
                        <img src="{{ asset('asset/assets/images/center.png') }}" width="18" height="18"
                            alt="center-management">
                        <span class="ml-3 item-text">{{ trans('dashboard.Center_Management') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="center">
                        @if (Auth::guard('admin')->user()->can('access kid'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('kids') }}"><span
                                        class="ml-1 item-text">{{ trans('dashboard.kids') }}</span></a>
                            </li>
                        @endif

                        @if (Auth::guard('admin')->user()->can('access teacher'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('teacher') }}"><span
                                        class="ml-1 item-text">{{ trans('dashboard.teachers') }}</span></a>
                            </li>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access classroom'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('classrooms.home') }}"><span
                                        class="ml-1 item-text">{{ trans('sidebar.Classrooms') }}</span></a>
                            </li>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access group'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('group.home') }}"><span
                                        class="ml-1 item-text">{{ trans('sidebar.Groups') }}</span></a>
                            </li>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access subject'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('subjects.home') }}"><span
                                        class="ml-1 item-text">{{ trans('sidebar.Subjects') }}</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            </ul>
            @endif

            @if(auth()->user()->hasAnyPermission(['access kid', 'access teacher']))
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown" id="attend">
                    <a href="#profile" data-toggle="collapse" id="conatt" aria-expanded="false"
                        class="dropdown-toggle nav-link ">
                        <img src="{{ asset('asset/assets/images/profile-2user.png') }}" width="18"
                            height="18" alt="attend">
                        <span class="ml-3 item-text">{{ trans('sidebar.Attendance & Leaves') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="profile">
                        @if (Auth::guard('admin')->user()->can('access teacher'))
                            <a class="nav-link item-link pl-3" href="{{ route('attendTeacher.index') }}"><span
                                    class="ml-1">{{ trans('sidebar.Teachers') }}</span></a>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access kid'))
                            <a class="nav-link item-link pl-3" href="{{ route('attendKid.index') }}"><span
                                    class="ml-1">{{ trans('dashboard.kids') }}</span></a>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access teacher'))
                            <a class="nav-link item-link pl-3" href="{{ route('teachersLeave.index') }}"><span
                                    class="ml-1">{{ trans('sidebar.Permission requests') }}</span></a>
                        @endif
                    </ul>
                </li>
            
            @endif
            @if (Auth::guard('admin')->user()->can('access report'))
                <li class="nav-item w-100">
                    <a href="{{ route('report.index') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/note-2.png') }}" width="18" height="18"
                            alt="reports">
                        <span class="ml-3 item-text">{{ trans('dashboard.Reports') }}</span>
                    </a>
                </li>
            @endif
            @if (Auth::guard('admin')->user()->can('access Gallery'))
                <li class="nav-item w-100">
                    <a href="{{ route('gallery.index') }}" class="nav-link item-link">
                        <img src="{{ asset('asset/assets/images/gallery.png') }}" width="18" height="18"
                            alt="reports">
                        <span class="ml-3 item-text">{{ trans('dashboard.Gallery') }}</span>
                    </a>

                </li>
            @endif
            @if(auth()->user()->hasAnyPermission(['access menu', 'access medication']))
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown" id="foodd">
                    <a href="#food" data-toggle="collapse" id="confood" aria-expanded="false"
                        class="dropdown-toggle nav-link ">
                        <img src="{{ asset('asset/assets/images/food.png') }}" width="18" height="18"
                            alt="food">
                        <span class="ml-3 item-text">{{ trans('dashboard.food_menu') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="food">
                        @if (Auth::guard('admin')->user()->can('access menu'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('food-menu.index') }}"><span
                                        class="ml-1 item-text">{{ trans('dashboard.food_menu') }}</span></a>
                            </li>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access medication'))
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('medication.index') }}"><span
                                        class="ml-1 item-text">{{ trans('dashboard.Medication') }}</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            </ul>
            @endif
            @if (Auth::guard('admin')->user()->can('access calendar'))
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown" id="calenderr">
                        <a href="#calender" data-toggle="collapse" id="concalen" aria-expanded="false"
                            class="dropdown-toggle nav-link item-link">
                            <img src="{{ asset('asset/assets/images/calendar.png') }}" width="18"
                                height="18" alt="calender">
                            <span class="ml-3 item-text">{{ trans('dashboard.Calender') }}</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="calender">
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('shcdule.home') }}"><span
                                        class="ml-1 item-text">{{ trans('dashboard.teacher_schedual') }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('holidays.home') }}"><span
                                        class="ml-1 item-text">{{ trans('dashboard.Holidays') }}</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            @endif
            @if (Auth::guard('admin')->user()->can('access financial'))
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown" id="finan">
                        <a href="#Financials" data-toggle="collapse" id="confinan" aria-expanded="false"
                            class="dropdown-toggle nav-link ">
                            <img src="{{ asset('asset/assets/images/dollar-circle.png') }}" width="18"
                                height="18" alt="food">
                            <span class="ml-3 item-text">{{ trans('financial.Financials') }}</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="Financials">
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('financial-Overview.index') }}"><span
                                        class="ml-1 item-text">{{ trans('financial.Overview') }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('financial-invoice.index') }}"><span
                                        class="ml-1 item-text">{{ trans('financial.Invoices') }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('financial-expense.index') }}"><span
                                        class="ml-1 item-text">{{ trans('financial.Expenses') }}</span></a>
                            </li>
                          	<li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('salaries.index') }}"><span
                                        class="ml-1 item-text">Salaries</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{route('transactions.index')}}"><span
                                        class="ml-1 item-text">Transactions</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            @endif
            @if (Auth::guard('admin')->user()->can('access tools'))
            <ul class="navbar-nav flex-fill w-100 mb-2">

                <li class="nav-item dropdown" id="tools">
                    <a href="#tool" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                        <img src="{{ asset('asset/assets/images/pen-tool-2.png') }}" width="18" height="18" alt="tool">
                        <span class="ml-3 item-text">{{ trans('tool.tools') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="tool">
                            <li class="nav-item active">
                                <a class="nav-link pl-3" href="{{ route('cards.students.index') }}"><span
                                        class="ml-1 item-text">{{ trans('tool.Cards') }}</span></a>
                            </li>
                            <li class="nav-item active">
                                <a class="nav-link pl-3" href="{{ route('certificate.index') }}"><span
                                        class="ml-1 item-text">{{ trans('tool.Certifications') }}</span></a>
                            </li>
                        </ul>
                </li>
            </ul>
            @endif
            @if (Auth::guard('admin')->user()->can('access assessments'))
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown">
                    <a href="#assessment" data-toggle="collapse" aria-expanded="false"
                        class="dropdown-toggle nav-link" id="assess">
                        <img src="{{ asset('asset/assets/images/pen-tool-2.png') }}" width="18"
                            height="18" alt="food">
                        <span class="ml-3 item-text">{{ trans('sidebar.Student Assessment') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="assessment">

                        <li class="nav-item active">
                            <a class="nav-link pl-3" href="{{ route('assessments.index') }}"><span
                                    class="ml-1 item-text">{{ trans('sidebar.Assessment') }}</span></a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link pl-3" href="{{ route('assessments-categories.index') }}"><span
                                class="ml-1 item-text">{{ trans('sidebar.Assessment Categories') }}</span></a>
                        </li>
                    </ul>
                </li>
            </ul>
            @endif
            {{-- @if (Auth::guard('admin')->user()->can('access chat')) --}}
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown" id="msg">
                        <a href="#subs" data-toggle="collapse" id="conmssg" aria-expanded="false"
                            class="dropdown-toggle nav-link ">
                            <img src="{{ asset('asset/assets/images/category.png') }}" width="18"
                                height="18" alt="food">
                            <span class="ml-3 item-text">{{ trans('sidebar.Subscriptions') }}</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="subs">
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('plans.index') }}"><span
                                        class="ml-1 item-text">{{ trans('sidebar.Subscription Plan') }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('subscription.index') }}"><span
                                        class="ml-1 item-text">{{ trans('sidebar.Subscriptions') }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('tempsubscription.index') }}"><span
                                        class="ml-1 item-text">{{ trans('sidebar.Temporary Subscriptions') }}</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            {{-- @endif --}}
            @if(auth()->user()->hasAnyPermission(['access supplier', 'access stock']))
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown" id="attends">
                    <a href="#profiles" data-toggle="collapse" id="conatt" aria-expanded="false"
                        class="dropdown-toggle nav-link ">
                        <img src="{{ asset('asset/assets/images/profile-2user.png') }}" width="18"
                            height="18" alt="attend">
                        <span class="ml-3 item-text">{{ trans('sidebar.stock') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="profiles">
                        @if (Auth::guard('admin')->user()->can('access supplier'))
                            <a class="nav-link item-link pl-3" href="{{ route('supplier.index') }}"><span
                                    class="ml-1">{{ trans('sidebar.suppliers') }}</span></a>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access stock'))
                            <a class="nav-link item-link pl-3" href="{{ route('stock.index') }}"><span
                                    class="ml-1">{{ trans('sidebar.stock') }}</span></a>
                        @endif
                        @if (Auth::guard('admin')->user()->can('access stock'))
                            <a class="nav-link item-link pl-3" href="{{ route('exchange.index') }}"><span
                                    class="ml-1">{{ trans('sidebar.exchange') }}</span></a>
                        @endif
                    </ul>
                </li>

            @endif
            @if (Auth::guard('admin')->user()->can('access chat'))
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown" id="msg">
                        <a href="#Messages" data-toggle="collapse" id="conmsg" aria-expanded="false"
                            class="dropdown-toggle nav-link ">
                            <img src="{{ asset('asset/assets/images/messages.png') }}" width="18"
                                height="18" alt="food">
                            <span class="ml-3 item-text">{{ trans('chat.Messages') }}</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="Messages">
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3" href="{{ route('chats.index') }}"><span
                                        class="ml-1 item-text">{{ trans('chat.Chats') }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link item-link pl-3"
                                    href="{{ route('notifications.index') }}"><span
                                        class="ml-1 item-text">{{ trans('chat.Notifications') }}</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            @endif
            @if(auth()->user()->hasAnyPermission(['access settings', 'access leave','access staff','access role', 'access subscription history']))
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown" id="setting">
                        <a href="#Settings" data-toggle="collapse" id="consetting" aria-expanded="false"
                            class="dropdown-toggle nav-link ">
                            <img src="{{ asset('asset/assets/images/setting-2.png') }}" width="18"
                                height="18" alt="settings">
                            <span class="ml-3 item-text">{{ trans('sidebar.Settings') }}</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="Settings">
                            @if (Auth::guard('admin')->user()->can('access settings'))
                                <li class="nav-item w-100">
                                    <a class="nav-link item-link" href="{{ route('settings.home') }}">
                                        <span class="ml-3 item-text">{{ trans('sidebar.Settings') }}</span>
                                    </a>
                                </li>
                            @endif
                            @if (Auth::guard('admin')->user()->can('access leave'))
                                <li class="nav-item w-100">
                                    <a href="{{ route('leaveType.index') }}" class="nav-link item-link">
                                        <span class="ml-3 item-text">{{ trans('sidebar.leavesType') }}</span>
                                    </a>
                                </li>
                            @endif
                            @if (Auth::guard('admin')->user()->can('access staff'))
                                <li class="nav-item w-100">
                                    <a href="{{ route('staff.index') }}" class="nav-link item-link">
                                        <span class="ml-3 item-text">{{ trans('dashboard.Staff') }}</span>
                                    </a>
                                </li>
                            @endif
                            @if (Auth::guard('admin')->user()->can('access role'))
                                <li class="nav-item w-100">
                                    <a href="{{ route('roles.index') }}" class="nav-link item-link">
                                        <span class="ml-3 item-text">{{ trans('columns.Roles') }}</span>
                                    </a>
                                </li>
                            @endif
                          	@if (Auth::guard('admin')->user()->can('access subscription history'))
                                <li class="nav-item w-100">
                                    <a href="{{ route('subscription.history') }}" class="nav-link item-link">
                                        <span class="ml-3 item-text">{{ trans('columns.subscription history') }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                </ul>
            @endif
            </ul>
        @endif
    </nav>
</aside>
<style>
    .dd.active {
        background: #f8f9fa;
        color: #00B4D3 !important;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#centerr').on('click', function() {
            $("#content").toggleClass("openIcon");
        });
        $('#attend').on('click', function() {
            $("#conatt").toggleClass("openIcon");
        });
        $('#foodd').on('click', function() {
            $("#confood").toggleClass("openIcon");
        });
        $('#calenderr').on('click', function() {
            $("#concalen").toggleClass("openIcon");
        });
        $('#finan').on('click', function() {
            $("#confinan").toggleClass("openIcon");
        });
        $('#msg').on('click', function() {
            $("#conmsg").toggleClass("openIcon");
        });
        $('#setting').on('click', function() {
            $("#consetting").toggleClass("openIcon");
        });

    });
    // let centrr = document.getElementById('centerr');
    // let dropdownToggle = document.querySelector('openIcon');
    // centrr.addEventListener('click', function() {

    // });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if there is a stored dropdown and link in localStorage
        let storedDropdown = localStorage.getItem('activeDropdown');
        let storedLink = localStorage.getItem('activeLink');

        if (storedDropdown && storedLink) {
            // Expand the dropdown and highlight the link
            let currentUrl = window.location.href;
            let linkElement = document.querySelector(`a[href='${storedLink}']`);

            if (linkElement) {
                // Expand the dropdown if it exists
                let dropdownElement = document.getElementById(storedDropdown);
                if (dropdownElement) {
                    dropdownElement.classList.add('show');
                    dropdownElement.previousElementSibling.setAttribute('aria-expanded', 'true');
                    dropdownElement.classList.add('in'); // For Bootstrap 3 compatibility
                }

                // Highlight the link
                linkElement.classList.add('active');
                linkElement.classList.add('dd');

            }
        }

        // Add event listeners to all sidebar links
        document.querySelectorAll('.nav-item .item-link').forEach(function(link) {
            link.addEventListener('click', function() {
                // Check if the clicked link is inside a dropdown
                let dropdown = link.closest('.collapse') ? link.closest('.collapse')
                    .getAttribute('id') : null;

                if (dropdown) {
                    // Store the dropdown and link in localStorage
                    localStorage.setItem('activeDropdown', dropdown);
                    localStorage.setItem('activeLink', link.getAttribute('href'));
                } else {
                    // If no dropdown is associated, clear localStorage
                    localStorage.removeItem('activeDropdown');
                    localStorage.setItem('activeLink', link.getAttribute('href'));
                }

                // Remove 'active' class from all links
                document.querySelectorAll('.item-link').forEach(function(el) {
                    el.classList.remove('active');
                });

                // Add 'active' class to the clicked link
                link.classList.add('active');
            });
        });

        // Clear storage when clicking on a link outside of a dropdown
        document.querySelectorAll('.nav-item .item-link').forEach(function(link) {
            link.addEventListener('click', function() {
                let dropdown = link.closest('.collapse');

                // If the clicked link is not part of a dropdown, clear activeDropdown
                if (!dropdown) {
                    localStorage.removeItem('activeDropdown');
                }
            });
        });
    });
</script>
