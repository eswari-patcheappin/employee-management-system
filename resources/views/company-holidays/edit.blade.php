@extends('layouts.app')

@section('title', 'Edit Company Holiday')

@section('content')

<link rel="stylesheet" href="{{ asset('css/company-holidays.css') }}">

<div class="company-holidays-page company-holiday-form-page">
    <a class="holiday-back-link" href="{{ route('company-holidays.index') }}">Back to Company Holidays</a>
    <div class="company-holidays-heading">
        <div>
            <h1>Edit Company Holiday</h1>
            <p>Update the holiday name, date, or details.</p>
        </div>
    </div>

    @include('company-holidays.form', ['companyHoliday' => $companyHoliday])
</div>

@endsection