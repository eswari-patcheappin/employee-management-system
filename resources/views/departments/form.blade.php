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

<section class="management-form-card">

    <div class="management-card-header">

        <div class="management-card-icon">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">

                <rect x="4" y="3" width="16" height="18" rx="2"/>

                <path d="M9 21v-5h6v5"/>

                <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>

            </svg>

        </div>

        <div>

            <h2>Department Information</h2>

            <p>Enter the basic details of your department.</p>

        </div>

    </div>

    <div class="management-card-body">

        <div class="management-form-grid">

            <!-- Department Name -->

            <div class="management-field full-width">

                <label for="name">

                    Department Name

                    <span class="required-mark">*</span>

                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="management-input @error('name') invalid @enderror"
                    placeholder="e.g. Information Technology"
                    value="{{ old('name', $department->name ?? '') }}"
                    maxlength="255"
                    required
                >

                <span class="management-field-hint">

                    Enter a unique name for the department.

                </span>

                @error('name')

                    <span class="management-field-error">

                        {{ $message }}

                    </span>

                @enderror

            </div>

            <!-- Description -->

            <div class="management-field full-width">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="management-input @error('description') invalid @enderror"
                    placeholder="Describe the department's responsibilities..."
                    rows="6"
                >{{ old('description', $department->description ?? '') }}</textarea>

                <span class="management-field-hint">

                    Optional. Provide a brief overview of
                    the department.

                </span>

                @error('description')

                    <span class="management-field-error">

                        {{ $message }}

                    </span>

                @enderror

            </div>

        </div>

    </div>

</section>

<!-- Form Footer -->

<div class="management-form-footer">

    <span class="management-required-note">

        <span class="required-mark">*</span>

        Required fields

    </span>

    <div class="management-form-actions">

        <a href="{{ route('departments.index') }}"
           class="management-cancel">

            Cancel

        </a>

        <button type="submit" class="management-submit">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">

                <path d="m5 12 4 4L19 6"/>

            </svg>

            {{ isset($department)
                ? 'Update Department'
                : 'Save Department' }}

        </button>

    </div>

</div>