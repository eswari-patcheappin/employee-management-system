
@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

<link rel="stylesheet" href="{{ asset('css/forms.css') }}">

<div class="management-form-page">

    <a href="{{ route('employees.index') }}"
       class="form-back-link">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2">

            <path d="M19 12H5m7 7-7-7 7-7"/>

        </svg>

        Back to Employees

    </a>

    <div class="management-form-heading">

        <h1>Edit Employee</h1>

        <p>
            Update employee information and employment details.
        </p>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Password Reset Error --}}
    @if($errors->has('password_reset'))
        <div class="alert alert-danger">
            {{ $errors->first('password_reset') }}
        </div>
    @endif

    <div class="edit-profile-card">

        <x-employee-avatar
            :employee="$employee"
            :size="65"
        />

        <div class="edit-profile-info">

            <h2>{{ $employee->name }}</h2>

            <p>
                {{ $employee->designation }}
                ·
                {{ $employee->department->name }}
            </p>

            <small>
                EMP-{{ str_pad(
                    $employee->id,
                    4,
                    '0',
                    STR_PAD_LEFT
                ) }}
            </small>

        </div>

        <span class="status-badge {{ $employee->status === 'Active'
            ? 'status-active'
            : 'status-inactive' }}">

            {{ $employee->status }}

        </span>

    </div>

    {{-- Edit Employee Form --}}
    <form
        action="{{ route('employees.update', $employee->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        @include('employees.profile-image')

        @include('employees.form')

    </form>

    @if(auth()->user()->role === 'admin' && $employee->user)
        <section class="edit-profile-card"
                 style="margin-top: 25px; padding: 25px; display: block;">
            <h2>Account Access</h2>
            <p>Assign this account employee or HR access.</p>

            <form action="{{ route('employees.role.update', $employee) }}"
                  method="POST">
                @csrf
                @method('PATCH')

                <label for="role">Access role</label>
                <select id="role" name="role" class="management-input" style="max-width: 320px;">
                    <option value="employee" @selected($employee->user->role === 'employee')>
                        Employee
                    </option>
                    <option value="hr" @selected($employee->user->role === 'hr')>
                        HR
                    </option>
                </select>

                @error('role')
                    <p class="management-field-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="management-submit" style="margin-top: 12px;">
                    Update Access
                </button>
            </form>
        </section>
    @endif

    {{-- Send an individual password reset link --}}
    <div class="edit-profile-card"
         style="margin-top: 25px; padding: 25px; display: block;">

        <h2 style="margin-bottom: 10px;">
            Send Password Setup Link
        </h2>

        <p style="margin-bottom: 15px; color: #667085;">
            Send a secure password setup link to
            <strong>{{ $employee->name }}</strong>.
        </p>

        <form
            action="{{ route('employees.password.reset', $employee->id) }}"
            method="POST"
            onsubmit="return confirm('Send a password reset link to this employee?')"
        >

            @csrf

            <button
                type="submit"
                style="
                    background: #dc2626;
                    color: white;
                    border: none;
                    padding: 12px 22px;
                    border-radius: 7px;
                    font-weight: 600;
                    cursor: pointer;
                "
            >
                Send Setup Link
            </button>

        </form>

    </div>

</div>

@endsection
