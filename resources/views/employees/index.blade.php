
@extends('layouts.app')

@section('title', 'Employees')

@section('content')

<link rel="stylesheet" href="{{ asset('css/employees.css') }}">

<div class="directory-heading">
    <div>
        <div class="section-label">PEOPLE MANAGEMENT</div>
        <h1>Employee Directory</h1>
        <p>Manage your workforce, employee information and employment status.</p>
    </div>

    <a href="{{ route('employees.create') }}" class="btn btn-primary directory-add-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        Add Employee
    </a>
</div>

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="directory-stats">

    @foreach ([
        [
            'label' => 'Total Employees',
            'count' => $totalEmployees,
            'description' => 'All registered employees',
            'color' => 'indigo',
            'status' => null
        ],
        [
            'label' => 'Active Employees',
            'count' => $activeEmployees,
            'description' => 'Currently active workforce',
            'color' => 'green',
            'status' => 'Active'
        ],
        [
            'label' => 'Inactive Employees',
            'count' => $inactiveEmployees,
            'description' => 'Currently inactive records',
            'color' => 'orange',
            'status' => 'Inactive'
        ]
    ] as $stat)

        <a href="{{ route('employees.index',
            $stat['status'] ? ['status' => $stat['status']] : []
        ) }}" class="directory-stat-card">

            <div class="directory-stat-icon {{ $stat['color'] }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>

                    @if ($stat['status'] === 'Active')
                        <path d="m16 11 3 3 4-5"/>
                    @elseif ($stat['status'] === 'Inactive')
                        <path d="M16 12h6"/>
                    @else
                        <path d="M17 3a4 4 0 0 1 0 8"/>
                        <path d="M22 21v-2a7 7 0 0 0-4-6"/>
                    @endif
                </svg>
            </div>

            <div class="directory-stat-content">
                <p>{{ $stat['label'] }}</p>
                <h2>{{ number_format($stat['count']) }}</h2>
                <small>{{ $stat['description'] }}</small>
            </div>

            <span class="stat-arrow">↗</span>

        </a>

    @endforeach

</div>

<section class="directory-panel">

    <div class="directory-panel-header">
        <div>
            <div class="directory-title-row">
                <h2>All Employees</h2>
                <span class="employee-count">
                    {{ $employees->total() }} people
                </span>
            </div>
            <p>View and manage employee records.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('employees.index') }}" method="GET" class="directory-filters">

        <div class="search-wrapper">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 5 5"/>
            </svg>

            <input
                type="search"
                name="search"
                placeholder="Search name, email, phone..."
                value="{{ request('search') }}"
                maxlength="255"
                aria-label="Search employees"
            >
        </div>

        <select name="department_id" class="directory-select" aria-label="Filter by department">
            <option value="">All Departments</option>

            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(request('department_id') == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="directory-select" aria-label="Filter by status">
            <option value="">All Status</option>

            <option value="Active" @selected(request('status') === 'Active')>
                Active
            </option>

            <option value="Inactive" @selected(request('status') === 'Inactive')>
                Inactive
            </option>
        </select>

        <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 6h16M7 12h10M10 18h4"/>
            </svg>
            Filter
        </button>

        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="directory-table-wrapper">

        <table class="directory-table">

            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Phone</th>
                    <th>Salary</th>
                    <th>Joining Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($employees as $employee)

                    <tr>

                        <td>
                            <div class="directory-person">

                                <x-employee-avatar :employee="$employee" :size="43"/>

                                <div class="person-details">
                                    <strong>{{ $employee->name }}</strong>
                                    <small>{{ $employee->email }}</small>

                                    <span class="employee-id">
                                        EMP-{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                            </div>
                        </td>

                        <td>
                            <span class="department-tag">
                                {{ $employee->department->name }}
                            </span>
                        </td>

                        <td>{{ $employee->designation }}</td>

                        <td>{{ $employee->phone }}</td>

                        <td class="salary-cell">
                            ₹{{ number_format($employee->salary, 2) }}
                        </td>

                        <td class="date-cell">
                            {{ $employee->joining_date->format('d M, Y') }}
                        </td>

                        <td>
                            <span class="status-badge {{ $employee->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                {{ $employee->status }}
                            </span>
                        </td>

                        <td>
                            <div class="directory-actions">

                                <a href="{{ route('employees.edit', $employee->id) }}"
                                   class="icon-action edit-action"
                                   title="Edit Employee"
                                   aria-label="Edit {{ $employee->name }}">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="m14 5 5 5M4 20l5-1L21 7a2 2 0 0 0-5-5L4 14l-1 6Z"/>
                                    </svg>

                                </a>

                                <form
                                    action="{{ route('employees.destroy', $employee->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this employee?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="icon-action delete-action"
                                            title="Delete Employee"
                                            aria-label="Delete {{ $employee->name }}">

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                            <path d="M3 6h18M9 6V3h6v3"/>
                                            <path d="M5 6l1 15h12l1-15"/>
                                            <path d="M10 10v7M14 10v7"/>
                                        </svg>

                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">

                            <div class="directory-empty">

                                <div class="empty-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <circle cx="12" cy="7" r="4"/>
                                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                                    </svg>
                                </div>

                                <h3>No employees found</h3>

                                @if (request()->filled('search') ||
                                     request()->filled('department_id') ||
                                     request()->filled('status'))

                                    <p>Try changing your search or filters.</p>

                                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                        Clear Filters
                                    </a>

                                @else

                                    <p>Get started by adding your first employee.</p>

                                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                                        Add Employee
                                    </a>

                                @endif

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if ($employees->total() > 0)

        <div class="directory-pagination">

            <p>
                Showing
                <strong>{{ $employees->firstItem() ?? 0 }}</strong>
                to
                <strong>{{ $employees->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $employees->total() }}</strong>
                employees
            </p>

            <div class="page-buttons">

                @if ($employees->onFirstPage())
                    <span class="page-button disabled">‹</span>
                @else
                    <a href="{{ $employees->previousPageUrl() }}" class="page-button" aria-label="Previous page">‹</a>
                @endif

                @for (
                    $page = max(1, $employees->currentPage() - 2);
                    $page <= min($employees->lastPage(), $employees->currentPage() + 2);
                    $page++
                )

                    <a href="{{ $employees->url($page) }}"
                       class="page-button {{ $page === $employees->currentPage() ? 'current' : '' }}"
                       @if ($page === $employees->currentPage()) aria-current="page" @endif>
                        {{ $page }}
                    </a>

                @endfor

                @if ($employees->hasMorePages())
                    <a href="{{ $employees->nextPageUrl() }}" class="page-button" aria-label="Next page">›</a>
                @else
                    <span class="page-button disabled">›</span>
                @endif

            </div>

        </div>

    @endif

</section>

@endsection
