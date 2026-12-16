@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')

<link rel="stylesheet" href="{{ asset('css/forms.css') }}">

<div class="management-form-page">

    <a href="{{ route('departments.index') }}"
       class="form-back-link">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">

            <path d="M19 12H5m7 7-7-7 7-7"/>

        </svg>

        Back to Departments

    </a>

    <div class="management-form-heading">

        <h1>Edit Department</h1>

        <p>
            Update the department name and description.
        </p>

    </div>

    <!-- Department Summary -->

    <div class="edit-profile-card">

        <div class="edit-profile-avatar">

            <svg width="30" height="30"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7">

                <rect x="4" y="3" width="16" height="18" rx="2"/>

                <path d="M9 21v-5h6v5"/>

                <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>

            </svg>

        </div>

        <div class="edit-profile-info">

            <h2>{{ $department->name }}</h2>

            <p>
                Department Management
            </p>

            <small>

                DEPT-{{ str_pad(
                    $department->id,
                    3,
                    '0',
                    STR_PAD_LEFT
                ) }}

            </small>

        </div>

    </div>

    <!-- Edit Department Form -->

    <form action="{{ route('departments.update', $department->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('departments.form')

    </form>

</div>

@endsection