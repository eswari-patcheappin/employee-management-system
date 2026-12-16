```php
@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')

<div class="employee-dashboard">

    <link rel="stylesheet" href="{{ asset('css/attendance.css') }}">

    <section class="attendance-clock-panel" aria-labelledby="attendance-heading">
        <div class="attendance-clock-copy">
            <span class="attendance-eyebrow">TODAY'S ATTENDANCE</span>
            <h2 id="attendance-heading">
                @if(!$todayAttendance)
                    Ready to start your day?
                @elseif(!$todayAttendance->check_out_at)
                    You're clocked in
                @else
                    Workday complete
                @endif
            </h2>
            <p>
                {{ now()->format('l, d M Y') }}
                @if($todayAttendance?->check_in_at)
                    <span>In {{ $todayAttendance->check_in_at->format('H:i') }}</span>
                @endif
                @if($todayAttendance?->check_out_at)
                    <span>Out {{ $todayAttendance->check_out_at->format('H:i') }}</span>
                @endif
                @if($todayAttendance?->check_out_at)
                    <span>{{ number_format($todayAttendance->workedMinutes() / 60, 1) }} hours recorded</span>
                @endif
            </p>
            @if($todayAttendance)
                <span class="attendance-status attendance-status-{{ $todayAttendance->status }}">
                    {{ ucfirst($todayAttendance->status) }}
                </span>
            @endif
        </div>

        <div class="attendance-clock-actions">
            <a class="attendance-history-link" href="{{ route('attendance.mine') }}">
                Attendance history
            </a>
            @if(!$todayAttendance)
                <form action="{{ route('attendance.clock-in') }}" method="POST">
                    @csrf
                    <button class="attendance-clock-button" type="submit">Clock In</button>
                </form>
            @elseif(!$todayAttendance->check_out_at)
                <form action="{{ route('attendance.clock-out') }}" method="POST">
                    @csrf
                    <button class="attendance-clock-button attendance-clock-out" type="submit">Clock Out</button>
                </form>
            @else
                <span class="attendance-complete-label">Today's time is recorded</span>
            @endif
        </div>

        @error('attendance')
            <p class="attendance-error" role="alert">{{ $message }}</p>
        @enderror
    </section>

    <!-- Welcome Section -->
    <div class="employee-welcome">
        <div>
            <span class="welcome-label">EMPLOYEE WORKSPACE</span>
            <h1>Welcome back, {{ $employee->name }}!</h1>
            <p>View your employment information and personal details.</p>
        </div>

        <div class="welcome-icon">👋</div>
    </div>

    <!-- Profile Heading -->
    <div class="employee-heading">

        <div>
            <h2>My Profile</h2>
            <p>Your employment information at a glance.</p>
        </div>

        <div class="employee-heading-actions">

            <span class="employee-status">
                {{ $employee->status }}
            </span>

            <a href="{{ route('profile.edit') }}"
               class="edit-profile-btn">
                ✏️ Edit My Profile
            </a>

            <a href="{{ route('profile.password.edit') }}"
               class="change-password-btn">
                🔒 Change Password
            </a>

        </div>

    </div>

    <!-- Profile Card -->
    <div class="employee-profile-card">

        <div class="profile-avatar">

            @if($employee->profile_image)

                <img
                    src="{{ asset('storage/' . $employee->profile_image) }}"
                    alt="{{ $employee->name }}"
                >

            @else

                {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}

            @endif

        </div>

        <div class="profile-info">
            <h2>{{ $employee->name }}</h2>
            <p>{{ $employee->designation }}</p>

            <span>
                {{ $employee->department->name ?? 'No Department Assigned' }}
            </span>
        </div>

    </div>

    <!-- Profile Photo Management -->
    <div class="employee-photo-card">

        <h3>Manage Profile Photo</h3>
        <p>Upload or change your profile picture.</p>

        @if(session('success'))
            <div class="photo-success">
                {{ session('success') }}
            </div>
        @endif

        @error('profile_image')
            <div class="photo-error">
                {{ $message }}
            </div>
        @enderror

        <form
            action="{{ route('employee.profile.photo.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="photo-upload-area">

                <input
                    type="file"
                    name="profile_image"
                    id="employeeProfileImage"
                    accept="image/jpeg,image/png,image/webp"
                    required
                >

                <p>JPG, JPEG, PNG or WEBP. Maximum 2 MB.</p>

                <button type="submit" class="photo-upload-btn">
                    Upload Photo
                </button>

            </div>

        </form>

        @if($employee->profile_image)

            <form
                action="{{ route('employee.profile.photo.destroy') }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to remove your profile photo?')"
            >

                @csrf
                @method('DELETE')

                <button type="submit" class="photo-remove-btn">
                    Remove Photo
                </button>

            </form>

        @endif

    </div>

    <!-- Employee Details -->
    <div class="employee-details-card">

        <h3>Personal & Employment Details</h3>

        <div class="employee-details-grid">

            <div class="detail-item">
                <span>Employee ID</span>
                <strong>#{{ $employee->id }}</strong>
            </div>

            <div class="detail-item">
                <span>Full Name</span>
                <strong>{{ $employee->name }}</strong>
            </div>

            <div class="detail-item">
                <span>Email Address</span>
                <strong>{{ $employee->email }}</strong>
            </div>

            <div class="detail-item">
                <span>Phone Number</span>
                <strong>{{ $employee->phone }}</strong>
            </div>

            <div class="detail-item">
                <span>Department</span>
                <strong>
                    {{ $employee->department->name ?? 'Not Assigned' }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Designation</span>
                <strong>{{ $employee->designation }}</strong>
            </div>

            <div class="detail-item">
                <span>Monthly Salary</span>
                <strong>
                    ₹{{ number_format((float) $employee->salary, 2) }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Joining Date</span>
                <strong>
                    {{ $employee->joining_date
                        ? $employee->joining_date->format('d M, Y')
                        : 'Not Available' }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Employment Status</span>
                <strong>{{ $employee->status }}</strong>
            </div>

        </div>

    </div>

</div>

<style>

/* Main Dashboard */

.employee-dashboard {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Welcome Section */

.employee-welcome {
    background: linear-gradient(120deg, #4338ca, #6366f1);
    color: white;
    padding: 35px;
    border-radius: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.welcome-label {
    font-size: 12px;
    letter-spacing: 1.5px;
    font-weight: 700;
    opacity: .8;
}

.employee-welcome h1 {
    font-size: 28px;
    margin: 12px 0;
}

.employee-welcome p {
    margin: 0;
    opacity: .85;
}

.welcome-icon {
    font-size: 55px;
}

/* Profile Heading */

.employee-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.employee-heading h2 {
    margin: 0 0 6px;
    font-size: 22px;
}

.employee-heading p {
    margin: 0;
    color: #64748b;
}

.employee-heading-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.employee-status {
    background: #dcfce7;
    color: #15803d;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

/* Action Buttons */

.edit-profile-btn,
.change-password-btn {
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: background 0.2s ease;
}

.edit-profile-btn {
    background: #4f46e5;
}

.edit-profile-btn:hover {
    background: #3730a3;
    color: white;
}

.change-password-btn {
    background: #0f766e;
}

.change-password-btn:hover {
    background: #115e59;
    color: white;
}

/* Profile Cards */

.employee-profile-card,
.employee-details-card,
.employee-photo-card {
    background: white;
    padding: 28px;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
}

.employee-profile-card {
    display: flex;
    align-items: center;
    gap: 22px;
}

/* Profile Avatar */

.profile-avatar {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #e0e7ff;
    color: #4338ca;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: 700;
    overflow: hidden;
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-info h2 {
    margin: 0 0 6px;
}

.profile-info p {
    margin: 0 0 7px;
    color: #64748b;
}

.profile-info span {
    color: #4338ca;
    font-size: 13px;
    font-weight: 600;
}

/* Profile Photo Management */

.employee-photo-card h3 {
    margin: 0 0 8px;
    font-size: 19px;
}

.employee-photo-card > p {
    color: #64748b;
    font-size: 13px;
}

.photo-upload-area {
    margin-top: 20px;
}

.photo-upload-area input[type="file"] {
    display: block;
    margin-bottom: 10px;
    max-width: 100%;
}

.photo-upload-area p {
    color: #64748b;
    font-size: 13px;
}

.photo-upload-btn,
.photo-remove-btn {
    padding: 11px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    margin-top: 10px;
}

.photo-upload-btn {
    background: #4f46e5;
    color: white;
}

.photo-upload-btn:hover {
    background: #3730a3;
}

.photo-remove-btn {
    background: #fee2e2;
    color: #dc2626;
}

.photo-remove-btn:hover {
    background: #fecaca;
}

.photo-success {
    color: #15803d;
    background: #dcfce7;
    padding: 12px;
    border-radius: 8px;
    margin: 12px 0;
}

.photo-error {
    color: #dc2626;
    background: #fee2e2;
    padding: 12px;
    border-radius: 8px;
    margin: 12px 0;
}

/* Employee Details */

.employee-details-card h3 {
    margin: 0 0 25px;
    font-size: 19px;
}

.employee-details-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px 20px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.detail-item span {
    font-size: 13px;
    color: #64748b;
}

.detail-item strong {
    font-size: 14px;
    color: #1e293b;
    overflow-wrap: anywhere;
}

/* Responsive Design */

@media (max-width: 768px) {

    .employee-details-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .employee-welcome {
        padding: 24px;
    }

    .employee-welcome h1 {
        font-size: 21px;
    }

}

@media (max-width: 480px) {

    .employee-details-grid {
        grid-template-columns: 1fr;
    }

    .employee-profile-card {
        padding: 18px;
    }

    .employee-heading {
        align-items: flex-start;
        gap: 12px;
        flex-direction: column;
    }

    .employee-heading-actions {
        flex-wrap: wrap;
    }

}

</style>

@endsection
```