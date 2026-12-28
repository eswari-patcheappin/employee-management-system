
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | PeopleHub</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    @php(auth()->user()->loadMissing('permissions'))

    <div class="app-layout">

        <aside class="sidebar">

            <!-- Brand -->

            <div class="brand">

                <div style="display:flex; align-items:center; gap:12px;">

                    <div style="background:#6366f1; padding:10px; border-radius:12px; display:flex;">

                        <svg width="24" height="24"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="white"
                             stroke-width="2"
                             stroke-linejoin="round">

                            <path d="m12 2 10 5-10 5L2 7l10-5Z"/>
                            <path d="m2 12 10 5 10-5"/>
                            <path d="m2 17 10 5 10-5"/>

                        </svg>

                    </div>

                    <div>
                        <h2 style="font-size:22px;">PeopleHub</h2>
                        <p>HR Workspace</p>
                    </div>

                </div>

            </div>

            <!-- Navigation -->

            <div class="menu-label">
                WORKSPACE
            </div>

            <nav class="sidebar-nav">

                <!-- Dashboard: Both Admin and Employee -->

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'selected' : '' }}">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>

                    </svg>

                    Dashboard

                </a>

                @if(in_array(auth()->user()->role, ['employee', 'hr'], true))
                    <a href="{{ route('my-profile.index') }}"
                       class="{{ request()->routeIs('my-profile.*', 'profile.*', 'employee.profile.*') ? 'selected' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>
                        My Profile
                    </a>
                @endif


                @if(auth()->user()->hasPermission('leave_review') || auth()->user()->hasPermission('my_leave'))
                <a href="{{ route('leave-requests.index') }}"
                   class="{{ request()->routeIs('leave-requests.*') ? 'selected' : '' }}">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18M8 14h3m-3 3h7"/>
                    </svg>

                    {{ auth()->user()->role === 'admin'
                        ? 'Leave Review'
                        : (auth()->user()->hasPermission('leave_review') && auth()->user()->hasPermission('my_leave')
                            ? 'Leave & Review'
                            : (auth()->user()->hasPermission('leave_review') ? 'Leave Review' : 'My Leave')) }}

                </a>
                @endif

                <!-- Admin and HR Menu -->

                @if(auth()->user()->hasPermission('audit_history'))
                    <a href="{{ route('audit-logs.index') }}"
                       class="{{ request()->routeIs('audit-logs.*') ? 'selected' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 5h16M4 10h16M4 15h10M4 20h10"/>
                            <circle cx="19" cy="18" r="3"/>
                        </svg>
                        Audit History
                    </a>
                @endif

                @if(auth()->user()->hasPermission('company_holidays'))
                    <a href="{{ route('company-holidays.index') }}"
                       class="{{ request()->routeIs('company-holidays.*') ? 'selected' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18M8 14h3m4 0h1m-8 3h3"/>
                        </svg>
                        Company Holidays
                    </a>
                @endif

                @if(auth()->user()->hasPermission('attendance'))
                    <a href="{{ route('attendance.index') }}"
                       class="{{ request()->routeIs('attendance.index') ? 'selected' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18M8 14h3m-3 3h7"/>
                        </svg>
                        Attendance
                    </a>
                @endif

                    <!-- Employees -->

                @if(auth()->user()->hasPermission('employees'))
                    <a href="{{ route('employees.index') }}"
                       class="{{ request()->routeIs('employees.*') ? 'selected' : '' }}">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round">

                            <circle cx="9" cy="7" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M17 3a4 4 0 0 1 0 8"/>
                            <path d="M22 21v-2a7 7 0 0 0-4-6"/>

                        </svg>

                        Employees

                    </a>
                @endif

                @if(auth()->user()->hasPermission('permissions'))
                    <a href="{{ route('permissions.index') }}" class="{{ request()->routeIs('permissions.*') ? 'selected' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></svg>
                        Permissions
                    </a>
                @endif

                @if(auth()->user()->hasPermission('departments'))

                    <!-- Departments -->

                    <a href="{{ route('departments.index') }}"
                       class="{{ request()->routeIs('departments.*') ? 'selected' : '' }}">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linejoin="round">

                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>

                        </svg>

                        Departments

                    </a>

                @endif

            </nav>


            <!-- Sidebar Footer -->

            <div class="sidebar-footer">

                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">

                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div style="min-width:0;">

                        <strong style="font-size:13px;">
                            {{ auth()->user()->name }}
                        </strong>

                        <p style="font-size:11px; color:#94a3b8; margin:5px 0 0;">
                            {{ ucfirst(auth()->user()->role) }}
                        </p>

                    </div>

                </div>


                <!-- Logout -->

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit" class="logout-btn">
                        Sign Out
                    </button>

                </form>

            </div>

        </aside>


        <!-- Main Section -->

        <div class="main-section">


            <!-- Topbar -->

            <header class="topbar">

                <div>

                    <div style="font-size:11px; color:#98a2b3; margin-bottom:5px;">
                        Workspace / @yield('title', 'Dashboard')
                    </div>

                    <h2>@yield('title', 'Dashboard')</h2>

                </div>


                <!-- User Profile -->

                <div class="admin-profile">

                    <div style="text-align:right;">

                        <strong>{{ auth()->user()->name }}</strong>

                        <small>
                            {{ now()->format('d M, Y') }}
                        </small>

                    </div>

                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                </div>

            </header>


            <!-- Page Content -->

            <main class="main-content">


                <!-- Success Message -->

                @if (session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>

                @endif


                <!-- Error Message -->

                @if (session('error'))

                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>

                @endif


                @yield('content')

            </main>


            <!-- Footer -->

            <footer class="footer">

                &copy; {{ date('Y') }} PeopleHub.
                Employee Management System.

            </footer>

        </div>

    </div>

</body>
</html>
