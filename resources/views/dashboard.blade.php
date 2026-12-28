
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

<!-- Welcome Banner -->

<section class="welcome-banner">

    <div class="banner-content">

        <span class="banner-label">
            YOUR HR WORKSPACE
        </span>

        <h1>
            Welcome back, {{ auth()->user()->name }}!
        </h1>

        <p>
            Manage your people, organize departments and
            build a better workplace.
        </p>

        <div class="banner-actions">

            <!-- Add Employee -->

            <a href="{{ route('employees.create') }}"
               class="banner-btn banner-btn-primary">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>

                Add Employee

            </a>

            <!-- Add Department -->

                @if(auth()->user()->role === 'admin')
                     <a href="{{ route('departments.create') }}"
                         class="banner-btn banner-btn-outline">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>

                Add Department

                </a>
            @endif

            <!-- Change Password -->

                @if(auth()->user()->role === 'admin')
                     <a href="{{ route('admin.password.edit') }}"
                         class="banner-btn banner-btn-outline">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                </svg>

                Change Password

                </a>
            @endif

        </div>

    </div>

    <div class="banner-decoration">

        <svg viewBox="0 0 240 200" fill="none">

            <circle cx="120" cy="100" r="90"
                    fill="white" opacity=".06"/>

            <circle cx="120" cy="100" r="70"
                    fill="white" opacity=".08"/>

            <rect x="60" y="35" width="120" height="135"
                  rx="15" fill="white" opacity=".18"/>

            <circle cx="120" cy="78" r="20"
                    fill="#c7d2fe"/>

            <path d="M83 128c0-20 16-32 37-32
                     s37 12 37 32"
                  fill="#c7d2fe"/>

            <rect x="88" y="142" width="64" height="6"
                  rx="3" fill="white" opacity=".7"/>

            <circle cx="180" cy="45" r="20"
                    fill="#34d399"/>

            <path d="m171 45 6 6 12-13"
                  stroke="white" stroke-width="3"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>

        </svg>

    </div>

</section>

<!-- Dashboard Heading -->

<div class="dashboard-heading">

    <div>
        <h2>Workforce Overview</h2>
        <p>Monitor your organization's employee statistics.</p>
    </div>

    <div class="dashboard-date">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.7">
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M16 3v4M8 3v4M3 10h18"/>
        </svg>

        {{ now()->format('d M, Y') }}

    </div>

</div>

<!-- Statistics Cards -->

<div class="dashboard-stats">

    <!-- Total Employees -->

    <div class="metric-card">

        <div class="metric-top">

            <div class="metric-icon indigo">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">

                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="M17 3a4 4 0 0 1 0 8"/>
                    <path d="M22 21v-2a7 7 0 0 0-4-6"/>

                </svg>

            </div>

            <a href="{{ route('employees.index') }}"
               class="metric-link"
               aria-label="View employees">
                ↗
            </a>

        </div>

        <p class="metric-label">Total Employees</p>

        <h2>{{ number_format($totalEmployees) }}</h2>

        <p class="metric-description">
            All registered employees
        </p>

    </div>

    <!-- Departments -->

    <div class="metric-card">

        <div class="metric-top">

            <div class="metric-icon purple">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">

                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <path d="M9 21v-5h6v5"/>
                    <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>

                </svg>

            </div>

            <a href="{{ route('departments.index') }}"
               class="metric-link"
               aria-label="View departments">
                ↗
            </a>

        </div>

        <p class="metric-label">Departments</p>

        <h2>{{ number_format($totalDepartments) }}</h2>

        <p class="metric-description">
            Organizational departments
        </p>

    </div>

    <!-- Active Employees -->

    <div class="metric-card">

        <div class="metric-top">

            <div class="metric-icon green">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">

                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="m16 11 3 3 5-5"/>

                </svg>

            </div>

            <a href="{{ route('employees.index', ['status' => 'Active']) }}"
               class="metric-link"
               aria-label="View active employees">
                ↗
            </a>

        </div>

        <p class="metric-label">Active Employees</p>

        <h2>{{ number_format($activeEmployees) }}</h2>

        <p class="metric-description">

            <span class="positive-text">
                {{ $activePercentage }}%
            </span>

            of total workforce

        </p>

    </div>

    <!-- Inactive Employees -->

    <div class="metric-card">

        <div class="metric-top">

            <div class="metric-icon orange">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">

                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="M16 12h6"/>

                </svg>

            </div>

            <a href="{{ route('employees.index', ['status' => 'Inactive']) }}"
               class="metric-link"
               aria-label="View inactive employees">
                ↗
            </a>

        </div>

        <p class="metric-label">Inactive Employees</p>

        <h2>{{ number_format($inactiveEmployees) }}</h2>

        <p class="metric-description">

            <span class="warning-text">
                {{ $inactivePercentage }}%
            </span>

            of total workforce

        </p>

    </div>

</div>

<!-- Charts Section -->

<div class="dashboard-charts">

    <!-- Employee Status Donut Chart -->

    <section class="chart-card">

        <div class="chart-heading">

            <h3>Employee Status</h3>

            <p>Current workforce composition</p>

        </div>

        <div class="donut-container">

            <div class="donut-chart"
                 style="background: {{ $totalEmployees > 0
                     ? 'conic-gradient(#6366f1 0% ' . $activePercentage . '%, #f59e0b ' . $activePercentage . '% 100%)'
                     : '#e8ecf2' }};"
                 role="img"
                 aria-label="{{ $activePercentage }} percent active employees">

                <div class="donut-center">

                    <strong>{{ $activePercentage }}%</strong>

                    <span>Active Rate</span>

                </div>

            </div>

        </div>

        <div class="chart-legend">

            <div class="legend-row">

                <div class="legend-label">
                    <span class="legend-dot active-dot"></span>
                    Active Employees
                </div>

                <strong>{{ $activeEmployees }}</strong>

            </div>

            <div class="legend-row">

                <div class="legend-label">
                    <span class="legend-dot inactive-dot"></span>
                    Inactive Employees
                </div>

                <strong>{{ $inactiveEmployees }}</strong>

            </div>

        </div>

    </section>

    <!-- Department Distribution -->

    <section class="chart-card">

        <div class="chart-heading">

            <h3>Department Distribution</h3>

            <p>Employee allocation across departments</p>

        </div>

        <div class="distribution-list">

            @forelse ($departmentStats as $department)

                @php

                    $percentage = $totalEmployees > 0
                        ? round(
                            ($department->employees_count / $totalEmployees) * 100,
                            1
                        )
                        : 0;

                    $colors = [
                        '#6366f1',
                        '#8b5cf6',
                        '#0ea5e9',
                        '#10b981',
                        '#f59e0b'
                    ];

                    $color = $colors[$loop->index % count($colors)];

                @endphp

                <div class="distribution-item">

                    <div class="distribution-info">

                        <span>{{ $department->name }}</span>

                        <strong>
                            {{ $department->employees_count }}
                            <small>({{ $percentage }}%)</small>
                        </strong>

                    </div>

                    <div class="distribution-track">

                        <div class="distribution-fill"
                             style="width: {{ $percentage }}%;
                                    background: {{ $color }};">
                        </div>

                    </div>

                </div>

            @empty

                <div class="dashboard-empty">

                    <p>No departments available.</p>

                    <a href="{{ route('departments.create') }}"
                       class="btn btn-primary">
                        Create Department
                    </a>

                </div>

            @endforelse

        </div>

    </section>

</div>

<!-- Recently Added Employees -->

<section class="recent-card">

    <div class="recent-header">

        <div>

            <h3>Recently Added Employees</h3>

            <p>Latest additions to your organization</p>

        </div>

        <a href="{{ route('employees.index') }}"
           class="btn btn-secondary">
            View All Employees →
        </a>

    </div>

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Joining Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($recentEmployees as $employee)

                    <tr>

                        <td>

                            <div class="employee-info">

                                <div class="employee-avatar">

                                    {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}

                                </div>

                                <div>

                                    <strong>{{ $employee->name }}</strong>

                                    <small>{{ $employee->email }}</small>

                                </div>

                            </div>

                        </td>

                        <td>{{ $employee->department->name }}</td>

                        <td>{{ $employee->designation }}</td>

                        <td>
                            {{ $employee->joining_date->format('d M, Y') }}
                        </td>

                        <td>

                            <span class="status-badge {{ $employee->status === 'Active'
                                ? 'status-active'
                                : 'status-inactive' }}">

                                {{ $employee->status }}

                            </span>

                        </td>

                        <td>

                            <a href="{{ route('employees.edit', $employee->id) }}"
                               class="btn btn-edit">
                                Edit
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6">

                            <div class="dashboard-empty">

                                <p>No employee records available.</p>

                                <a href="{{ route('employees.create') }}"
                                   class="btn btn-primary">
                                    Add First Employee
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection
