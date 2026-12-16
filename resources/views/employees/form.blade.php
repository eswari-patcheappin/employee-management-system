@if ($errors->any())

    <div class="management-validation" role="alert">

        <strong>Please correct the following errors:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<!-- Personal Information -->

<section class="management-form-card">

    <div class="management-card-header">

        <div class="management-card-icon">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">

                <circle cx="12" cy="7" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

            </svg>

        </div>

        <div>
            <h2>Personal Information</h2>
            <p>Basic employee and contact details.</p>
        </div>

    </div>

    <div class="management-card-body">

        <div class="management-form-grid">

            <!-- Full Name -->

            <div class="management-field">

                <label for="name">
                    Full Name
                    <span class="required-mark">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="management-input @error('name') invalid @enderror"
                    placeholder="Enter employee full name"
                    value="{{ old('name', $employee->name ?? '') }}"
                    maxlength="255"
                    required
                >

                @error('name')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <!-- Email -->

            <div class="management-field">

                <label for="email">
                    Email Address
                    <span class="required-mark">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="management-input @error('email') invalid @enderror"
                    placeholder="name@company.com"
                    value="{{ old('email', $employee->email ?? '') }}"
                    maxlength="255"
                    required
                >

                @error('email')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <!-- Phone -->

            <div class="management-field">

                <label for="phone">
                    Phone Number
                    <span class="required-mark">*</span>
                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    class="management-input @error('phone') invalid @enderror"
                    placeholder="+91 98765 43210"
                    value="{{ old('phone', $employee->phone ?? '') }}"
                    maxlength="20"
                    required
                >

                @error('phone')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

    </div>

</section>

<!-- Employment Details -->

<section class="management-form-card">

    <div class="management-card-header">

        <div class="management-card-icon purple">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">

                <rect x="3" y="7" width="18" height="14" rx="2"/>
                <path d="M8 7V3h8v4M3 13h18M10 13v3h4v-3"/>

            </svg>

        </div>

        <div>
            <h2>Employment Details</h2>
            <p>Department, role and employment information.</p>
        </div>

    </div>

    <div class="management-card-body">

        <div class="management-form-grid">

            <!-- Department -->

            <div class="management-field">

                <label for="department_id">
                    Department
                    <span class="required-mark">*</span>
                </label>

                <select
                    id="department_id"
                    name="department_id"
                    class="management-input @error('department_id') invalid @enderror"
                    required
                >

                    <option value="">Select Department</option>

                    @foreach ($departments as $department)

                        <option
                            value="{{ $department->id }}"
                            @selected(
                                old(
                                    'department_id',
                                    $employee->department_id ?? ''
                                ) == $department->id
                            )
                        >

                            {{ $department->name }}

                        </option>

                    @endforeach

                </select>

                @error('department_id')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <!-- Designation -->

            <div class="management-field">

                <label for="designation">
                    Designation
                    <span class="required-mark">*</span>
                </label>

                <input
                    type="text"
                    id="designation"
                    name="designation"
                    class="management-input @error('designation') invalid @enderror"
                    placeholder="e.g. Software Developer"
                    value="{{ old('designation', $employee->designation ?? '') }}"
                    maxlength="255"
                    required
                >

                @error('designation')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <!-- Salary -->

            <div class="management-field">

                <label for="salary">
                    Salary (INR)
                    <span class="required-mark">*</span>
                </label>

                <div class="input-prefix-wrapper">

                    <span class="input-prefix">₹</span>

                    <input
                        type="number"
                        id="salary"
                        name="salary"
                        class="management-input @error('salary') invalid @enderror"
                        placeholder="0.00"
                        value="{{ old('salary', $employee->salary ?? '') }}"
                        min="0"
                        max="9999999999.99"
                        step="0.01"
                        required
                    >

                </div>

                @error('salary')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <!-- Joining Date -->

            <div class="management-field">

                <label for="joining_date">
                    Joining Date
                    <span class="required-mark">*</span>
                </label>

                <input
                    type="date"
                    id="joining_date"
                    name="joining_date"
                    class="management-input @error('joining_date') invalid @enderror"
                    value="{{ old(
                        'joining_date',
                        isset($employee)
                            ? $employee->joining_date->format('Y-m-d')
                            : ''
                    ) }}"
                    required
                >

                @error('joining_date')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <!-- Employment Status -->

            <div class="management-field">

                <label for="status">
                    Employment Status
                    <span class="required-mark">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    class="management-input @error('status') invalid @enderror"
                    required
                >

                    <option value="Active"
                        @selected(
                            old(
                                'status',
                                $employee->status ?? 'Active'
                            ) === 'Active'
                        )>
                        Active
                    </option>

                    <option value="Inactive"
                        @selected(
                            old(
                                'status',
                                $employee->status ?? 'Active'
                            ) === 'Inactive'
                        )>
                        Inactive
                    </option>

                </select>

                <span class="management-field-hint">
                    Select the employee's current employment status.
                </span>

                @error('status')
                    <span class="management-field-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

    </div>

</section>

<!-- Form Actions -->

<div class="management-form-footer">

    <span class="management-required-note">
        <span class="required-mark">*</span>
        Required fields
    </span>

    <div class="management-form-actions">

        <a href="{{ route('employees.index') }}"
           class="management-cancel">
            Cancel
        </a>

        <button type="submit" class="management-submit">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">

                <path d="m5 12 4 4L19 6"/>

            </svg>

            {{ isset($employee) ? 'Update Employee' : 'Save Employee' }}

        </button>

    </div>

</div>