<link rel="stylesheet" href="{{ asset('css/profile-image.css') }}">

<section class="management-form-card">

    <div class="management-card-header">

        <div class="management-card-icon">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7">

                <path d="M3 7h4l2-3h6l2 3h4v14H3z"/>
                <circle cx="12" cy="13" r="4"/>

            </svg>

        </div>

        <div>
            <h2>Profile Photo</h2>
            <p>Upload an employee profile picture.</p>
        </div>

    </div>

    <div class="management-card-body">

        <div class="profile-upload">

            <div class="profile-preview">

                <img
                    id="imagePreview"
                    src="{{ $employee->profile_image_url ?? '' }}"
                    alt="Profile image preview"
                    @if (empty($employee->profile_image_url))
                        hidden
                    @endif
                >

                <div
                    id="defaultAvatar"
                    class="default-profile-avatar"
                    @if (!empty($employee->profile_image_url))
                        hidden
                    @endif
                >

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                    </svg>

                </div>

            </div>

            <div class="profile-upload-details">

                <h3>Employee Profile Image</h3>

                <div class="profile-upload-actions">

                    <label for="profile_image"
                           class="profile-upload-btn">

                        Upload Photo

                    </label>

                    <input
                        type="file"
                        id="profile_image"
                        name="profile_image"
                        accept="image/jpeg,image/png,image/webp"
                        class="profile-file-input"
                    >

                    <button
                        type="button"
                        id="removeImage"
                        class="profile-remove-btn"
                    >
                        Remove
                    </button>

                </div>

                <input
                    type="hidden"
                    name="remove_profile_image"
                    id="removeProfileImage"
                    value="0"
                >

                <p class="profile-upload-hint">
                    JPG, JPEG, PNG or WEBP. Maximum 2 MB.
                </p>

                <p id="selectedFileName"
                   class="profile-file-name"></p>

                <p id="imageError"
                   class="management-field-error"
                   role="alert"></p>

                @error('profile_image')

                    <span class="management-field-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>

        </div>

    </div>

</section>

<script src="{{ asset('js/profile-image.js') }}" defer></script>