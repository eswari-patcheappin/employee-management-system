@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="employee-profile-page">
    <div class="employee-heading">
        <div>
            <h1>My Profile</h1>
            <p>Your employment information at a glance.</p>
        </div>

        <div class="employee-heading-actions">
            <span class="employee-status">{{ $employee->status }}</span>
            <a href="{{ route('profile.edit') }}" class="edit-profile-btn">✏️ Edit My Profile</a>
            <a href="{{ route('profile.password.edit') }}" class="change-password-btn">🔒 Change Password</a>
        </div>
    </div>

    <section class="employee-profile-card">
        <div class="profile-avatar">
            @if ($employee->profile_image)
                <img src="{{ asset('storage/' . $employee->profile_image) }}" alt="{{ $employee->name }}">
            @else
                {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
            @endif
        </div>

        <div class="profile-info">
            <h2>{{ $employee->name }}</h2>
            <p>{{ $employee->designation }}</p>
            <span>{{ $employee->department->name ?? 'No Department Assigned' }}</span>
        </div>
    </section>

    <section class="employee-photo-card">
        <h2>Manage Profile Photo</h2>
        <p>Upload or change your profile picture.</p>

        @error('profile_image')
            <div class="photo-error">{{ $message }}</div>
        @enderror

        <form action="{{ route('employee.profile.photo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="photo-upload-area">
                <input type="file" name="profile_image" id="employeeProfileImage" accept="image/jpeg,image/png,image/webp" required>
                <p>JPG, JPEG, PNG or WEBP. Maximum 2 MB.</p>
                <button type="submit" class="photo-upload-btn">Upload Photo</button>
            </div>
        </form>

        @if ($employee->profile_image)
            <form action="{{ route('employee.profile.photo.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to remove your profile photo?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="photo-remove-btn">Remove Photo</button>
            </form>
        @endif
    </section>

    <section class="employee-details-card">
        <h2>Personal &amp; Employment Details</h2>
        <div class="employee-details-grid">
            <div class="detail-item"><span>Employee ID</span><strong>#{{ $employee->id }}</strong></div>
            <div class="detail-item"><span>Full Name</span><strong>{{ $employee->name }}</strong></div>
            <div class="detail-item"><span>Email Address</span><strong>{{ $employee->email }}</strong></div>
            <div class="detail-item"><span>Phone Number</span><strong>{{ $employee->phone }}</strong></div>
            <div class="detail-item"><span>Department</span><strong>{{ $employee->department->name ?? 'Not Assigned' }}</strong></div>
            <div class="detail-item"><span>Designation</span><strong>{{ $employee->designation }}</strong></div>
            <div class="detail-item"><span>Monthly Salary</span><strong>₹{{ number_format((float) $employee->salary, 2) }}</strong></div>
            <div class="detail-item">
                <span>Joining Date</span>
                <strong>{{ $employee->joining_date ? $employee->joining_date->format('d M, Y') : 'Not Available' }}</strong>
            </div>
            <div class="detail-item"><span>Employment Status</span><strong>{{ $employee->status }}</strong></div>
        </div>
    </section>
</div>

<style>
.employee-profile-page { display: flex; flex-direction: column; gap: 24px; }
.employee-heading { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
.employee-heading h1 { margin: 0 0 6px; font-size: 22px; }
.employee-heading p { margin: 0; color: #64748b; }
.employee-heading-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.employee-status { background: #dcfce7; color: #15803d; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; }
.edit-profile-btn, .change-password-btn { color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; }
.edit-profile-btn { background: #4f46e5; }
.change-password-btn { background: #0f766e; }
.employee-profile-card, .employee-details-card, .employee-photo-card { background: white; padding: 28px; border-radius: 14px; border: 1px solid #e2e8f0; }
.employee-profile-card { display: flex; align-items: center; gap: 22px; }
.profile-avatar { width: 75px; height: 75px; flex: 0 0 75px; border-radius: 50%; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 700; overflow: hidden; }
.profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
.profile-info h2 { margin: 0 0 6px; }
.profile-info p { margin: 0 0 7px; color: #64748b; }
.profile-info span { color: #4338ca; font-size: 13px; font-weight: 600; }
.employee-photo-card h2, .employee-details-card h2 { margin: 0 0 8px; font-size: 19px; }
.employee-photo-card > p, .photo-upload-area p { color: #64748b; font-size: 13px; }
.photo-upload-area { margin-top: 20px; }
.photo-upload-area input[type="file"] { display: block; margin-bottom: 10px; max-width: 100%; }
.photo-upload-btn, .photo-remove-btn { padding: 11px 20px; border: 0; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 10px; }
.photo-upload-btn { background: #4f46e5; color: white; }
.photo-remove-btn { background: #fee2e2; color: #dc2626; }
.photo-error { color: #dc2626; background: #fee2e2; padding: 12px; border-radius: 8px; margin: 12px 0; }
.employee-details-card h2 { margin-bottom: 25px; }
.employee-details-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px 20px; }
.detail-item { display: flex; flex-direction: column; gap: 9px; }
.detail-item span { font-size: 13px; color: #64748b; }
.detail-item strong { font-size: 14px; color: #1e293b; overflow-wrap: anywhere; }
@media (max-width: 768px) { .employee-details-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .employee-heading { align-items: flex-start; flex-direction: column; } }
@media (max-width: 480px) { .employee-details-grid { grid-template-columns: 1fr; } .employee-profile-card { padding: 18px; } }
</style>
@endsection
