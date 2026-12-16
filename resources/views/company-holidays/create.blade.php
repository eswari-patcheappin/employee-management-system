@extends('layouts.app')

@section('title', 'Add Company Holiday')

@section('content')

<link rel="stylesheet" href="{{ asset('css/company-holidays.css') }}">

<div class="company-holidays-page company-holiday-form-page">
    <a class="holiday-back-link" href="{{ route('company-holidays.index') }}">Back to Company Holidays</a>
    <div class="company-holidays-heading">
        <div>
            <h1>Add Company Holiday</h1>
            <p>Holiday dates are excluded from working-day leave calculations.</p>
        </div>
    </div>

    @include('company-holidays.form')
</div>

@endsection