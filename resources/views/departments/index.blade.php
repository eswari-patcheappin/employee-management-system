
@extends('layouts.app')

@section('title', 'Departments')

@section('content')

<link rel="stylesheet" href="{{ asset('css/departments.css') }}">

<!-- Page Heading -->

<div class="department-heading">

    <div>
        <span class="department-section-label">
            ORGANIZATION MANAGEMENT
        </span>

        <h1>Departments</h1>

        <p>
            Organize your teams, manage departments and
            monitor workforce distribution.
        </p>
    </div>

    <a href="{{ route('departments.create') }}"
       class="btn btn-primary department-add-btn">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M5 12h14"/>
        </svg>

        Add Department

    </a>

</div>

<!-- Summary Cards -->

<div class="department-summary">

    <div class="department-stat">

        <div class="department-stat-icon indigo">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <rect x="4" y="3" width="16" height="18" rx="2"/>
                <path d="M9 21v-5h6v5"/>
                <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>
            </svg>
        </div>

        <div>
            <p>Total Departments</p>
            <h2>{{ number_format($totalDepartments) }}</h2>
            <small>Organizational departments</small>
        </div>

    </div>

    <div class="department-stat">

        <div class="department-stat-icon green">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <circle cx="9" cy="7" r="4"/>
                <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                <path d="M17 3a4 4 0 0 1 0 8"/>
                <path d="M22 21v-2a7 7 0 0 0-4-6"/>
            </svg>
        </div>

        <div>
            <p>Total Employees</p>
            <h2>{{ number_format($totalEmployees) }}</h2>
            <small>Across all departments</small>
        </div>

    </div>

    <div class="department-stat">

        <div class="department-stat-icon purple">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <rect x="9" y="2" width="6" height="6" rx="1"/>
                <rect x="2" y="16" width="6" height="6" rx="1"/>
                <rect x="16" y="16" width="6" height="6" rx="1"/>
                <path d="M12 8v4M5 16v-4h14v4"/>
            </svg>
        </div>

        <div>
            <p>Staffed Departments</p>
            <h2>{{ number_format($activeDepartments) }}</h2>
            <small>Departments with employees</small>
        </div>

    </div>

</div>

<!-- Search Section -->

<div class="department-toolbar">

    <div>
        <h2>
            All Departments

            <span class="department-count">
                {{ $departments->count() }}
            </span>
        </h2>

        <p>Explore and manage your organizational teams.</p>
    </div>

    <form action="{{ route('departments.index') }}"
          method="GET"
          class="department-search-form">

        <div class="department-search">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 5 5"/>
            </svg>

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search departments..."
                maxlength="255"
                aria-label="Search departments"
            >

        </div>

        <button type="submit" class="btn btn-primary">
            Search
        </button>

        @if (request()->filled('search'))
            <a href="{{ route('departments.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        @endif

    </form>

</div>

<!-- Success Message -->

@if (session('success'))

    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>

@endif

<!-- Error Message -->

@if (session('error'))

    <div class="alert alert-error" role="alert">
        {{ session('error') }}
    </div>

@endif

<!-- Validation Errors -->

@if ($errors->any())

    <div class="alert alert-error" role="alert">

        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif

<!-- Department Cards -->

<div class="department-grid">

    @forelse ($departments as $department)

        @php

            $percentage = $totalEmployees > 0
                ? round(
                    ($department->employees_count / $totalEmployees) * 100,
                    1
                )
                : 0;

            $color = $department->id % 6;

            $name = mb_strtolower($department->name);

        @endphp

        <article class="department-card department-theme-{{ $color }}">

            <!-- Card Header -->

            <div class="department-card-top">

                <div class="department-card-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        @if (
                            str_contains($name, 'technology') ||
                            str_contains($name, 'engineering') ||
                            $name === 'it'
                        )

                            <rect x="2" y="3" width="20"
                                  height="14" rx="2"/>
                            <path d="M8 21h8M12 17v4"/>

                        @elseif (
                            str_contains($name, 'human') ||
                            $name === 'hr'
                        )

                            <circle cx="9" cy="7" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M17 3a4 4 0 0 1 0 8"/>
                            <path d="M22 21v-2a7 7 0 0 0-4-6"/>

                        @elseif (
                            str_contains($name, 'finance') ||
                            str_contains($name, 'account')
                        )

                            <rect x="3" y="5" width="18"
                                  height="15" rx="2"/>
                            <path d="M3 9h18M15 14h3"/>

                        @elseif (str_contains($name, 'marketing'))

                            <path d="m3 10 15-5v14L3 14z"/>
                            <path d="m7 15 2 6h3l-2-5M21 9v6"/>

                        @elseif (str_contains($name, 'operations'))

                            <rect x="3" y="3" width="7"
                                  height="7" rx="1"/>
                            <rect x="14" y="3" width="7"
                                  height="7" rx="1"/>
                            <rect x="3" y="14" width="7"
                                  height="7" rx="1"/>
                            <rect x="14" y="14" width="7"
                                  height="7" rx="1"/>

                        @else

                            <rect x="4" y="3" width="16"
                                  height="18" rx="2"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>

                        @endif

                    </svg>

                </div>

                <!-- Department Actions -->

                <div class="department-actions">

                    <!-- Edit Button -->

                    <a href="{{ route('departments.edit', $department->id) }}"
                       class="department-action edit"
                       title="Edit Department"
                       aria-label="Edit {{ $department->name }}">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <path d="m14 5 5 5M4 20l5-1L21 7
                                     a2 2 0 0 0-5-5L4 14l-1 6Z"/>
                        </svg>

                    </a>

                    <!-- Delete Button -->

                    <form
                        action="{{ route('departments.destroy', $department->id) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this department?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="department-action delete"
                            {{ $department->employees_count > 0 ? 'disabled' : '' }}
                            title="{{ $department->employees_count > 0
                                ? 'Reassign employees before deleting'
                                : 'Delete Department' }}"
                            aria-label="Delete {{ $department->name }}"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <path d="M3 6h18M9 6V3h6v3"/>
                                <path d="M5 6l1 15h12l1-15"/>
                                <path d="M10 10v7M14 10v7"/>

                            </svg>

                        </button>

                    </form>

                </div>

            </div>

            <!-- Department Information -->

            <div class="department-card-body">

                <span class="department-code">
                    DEPT-{{ str_pad($department->id, 3, '0', STR_PAD_LEFT) }}
                </span>

                <h3>{{ $department->name }}</h3>

                <p>
                    {{ $department->description ?: 'No description available.' }}
                </p>

            </div>

            <!-- Employee Count -->

            <div class="department-workforce">

                <div class="workforce-label">

                    <span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <circle cx="12" cy="7" r="4"/>
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                        </svg>

                        Employees

                    </span>

                    <strong>
                        {{ $department->employees_count }}
                    </strong>

                </div>

                <div class="department-progress"
                     role="progressbar"
                     aria-label="Share of total workforce"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="{{ $percentage }}">

                    <div class="department-progress-fill"
                         style="width: {{ $percentage }}%;">
                    </div>

                </div>

                <div class="workforce-percentage">
                    {{ $percentage }}% of total workforce
                </div>

            </div>

            <!-- Card Footer -->

            <div class="department-card-footer">

                <a href="{{ route('employees.index', [
                    'department_id' => $department->id
                ]) }}">

                    View Employees

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>

                </a>

            </div>

        </article>

    @empty

        <div class="department-empty">

            <div class="department-empty-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5">
                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <path d="M9 21v-5h6v5"/>
                    <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>
                </svg>
            </div>

            <h3>No departments found</h3>

            @if (request()->filled('search'))

                <p>Try searching with a different keyword.</p>

                <a href="{{ route('departments.index') }}"
                   class="btn btn-secondary">
                    Clear Search
                </a>

            @else

                <p>Create your first department to get started.</p>

                <a href="{{ route('departments.create') }}"
                   class="btn btn-primary">
                    Create Department
                </a>

            @endif

        </div>

    @endforelse

    <!-- Add Department Card -->

    @if ($departments->isNotEmpty())

        <a href="{{ route('departments.create') }}"
           class="department-create-card">

            <div class="department-create-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                </svg>

            </div>

            <h3>Add Department</h3>

            <p>Create a new department and organize your team.</p>

        </a>

    @endif

</div>

@endsection
