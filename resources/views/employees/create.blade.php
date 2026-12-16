@extends('layouts.app')

@section('title', 'Add Employee')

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

        <h1>Add New Employee</h1>

        <p>
            Enter the details below to onboard a new
            employee into your organization.
        </p>

    </div>

    @if ($departments->isEmpty())

        <div class="management-warning">

            <h2>No Departments Available</h2>

            <p>
                You need to create at least one department
                before adding an employee.
            </p>

            <a href="{{ route('departments.create') }}"
               class="management-submit">

                Create Department

            </a>

        </div>

    @else

        <form
            action="{{ route('employees.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @include('employees.profile-image')

            @include('employees.form')

        </form>

    @endif

</div>

@endsection