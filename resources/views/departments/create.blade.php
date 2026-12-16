@extends('layouts.app')

@section('title', 'Add Department')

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

        <h1>Add New Department</h1>

        <p>
            Create a new department to organize your
            workforce and manage teams effectively.
        </p>

    </div>

    <form action="{{ route('departments.store') }}"
          method="POST">

        @csrf

        @include('departments.form')

    </form>

</div>

@endsection