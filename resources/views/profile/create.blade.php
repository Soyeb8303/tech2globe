<!DOCTYPE html>
<html>
<head>

    <title>Create Profile</title>

    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>

<div class="container mt-5 mb-5">

    <!-- Heading -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Create Profile</h2>

        <a href="{{ route('dashboard') }}"
           class="btn btn-success">

            Go To Dashboard

        </a>

    </div>

    <!-- Laravel Validation Errors -->

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- Form Start -->

    <form method="POST"
          action="{{ route('profile.store') }}"
          enctype="multipart/form-data"
          class="needs-validation"
          novalidate>

        @csrf

        <!-- Tabs -->

        <ul class="nav nav-tabs">

            <!-- Personal Tab -->

            <li class="nav-item">

                <button type="button"
                        class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#personal">

                    Personal Details

                </button>

            </li>

            <!-- Education Tab -->

            <li class="nav-item">

                <button type="button"
                        class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#education">

                    Education Details

                </button>

            </li>

        </ul>

        <!-- Tab Content -->

        <div class="tab-content border border-top-0 p-4">

            <!-- Personal Details -->

            <div class="tab-pane fade show active"
                 id="personal">

                <!-- Full Name -->

                <div class="mb-3">

                    <label class="form-label">
                        Full Name
                    </label>

                    <input type="text"
                           name="full_name"
                           class="form-control"
                           value="{{ old('full_name') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter full name.

                    </div>

                </div>

                <!-- Email -->

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter email.

                    </div>

                </div>

                <!-- Phone -->

                <div class="mb-3">

                    <label class="form-label">
                        Phone
                    </label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter phone number.

                    </div>

                </div>

                <!-- DOB -->

                <div class="mb-3">

                    <label class="form-label">
                        Date of Birth
                    </label>

                    <input type="date"
                           name="dob"
                           class="form-control"
                           value="{{ old('dob') }}"
                           required>

                    <div class="invalid-feedback">

                        Please select date of birth.

                    </div>

                </div>

                <!-- Gender -->

                <div class="mb-3">

                    <label class="form-label">
                        Gender
                    </label>

                    <select name="gender"
                            class="form-control"
                            required>

                        <option value="">
                            Select Gender
                        </option>

                        <option value="Male"
                            {{ old('gender') == 'Male' ? 'selected' : '' }}>

                            Male

                        </option>

                        <option value="Female"
                            {{ old('gender') == 'Female' ? 'selected' : '' }}>

                            Female

                        </option>

                    </select>

                    <div class="invalid-feedback">

                        Please select gender.

                    </div>

                </div>

                <!-- Address 1 -->

                <div class="mb-3">

                    <label class="form-label">
                        Address Line 1
                    </label>

                    <textarea name="address1"
                              class="form-control"
                              required>{{ old('address1') }}</textarea>

                    <div class="invalid-feedback">

                        Please enter address line 1.

                    </div>

                </div>

                <!-- Address 2 -->

                <div class="mb-3">

                    <label class="form-label">
                        Address Line 2
                    </label>

                    <textarea name="address2"
                              class="form-control">{{ old('address2') }}</textarea>

                </div>

                <!-- City -->

                <div class="mb-3">

                    <label class="form-label">
                        City
                    </label>

                    <input type="text"
                           name="city"
                           class="form-control"
                           value="{{ old('city') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter city.

                    </div>

                </div>

                <!-- State -->

                <div class="mb-3">

                    <label class="form-label">
                        State
                    </label>

                    <input type="text"
                           name="state"
                           class="form-control"
                           value="{{ old('state') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter state.

                    </div>

                </div>

                <!-- Pincode -->

                <div class="mb-3">

                    <label class="form-label">
                        Pincode
                    </label>

                    <input type="text"
                           name="pincode"
                           class="form-control"
                           value="{{ old('pincode') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter pincode.

                    </div>

                </div>

                <!-- Country -->

                <div class="mb-3">

                    <label class="form-label">
                        Country
                    </label>

                    <input type="text"
                           name="country"
                           class="form-control"
                           value="{{ old('country') }}"
                           required>

                    <div class="invalid-feedback">

                        Please enter country.

                    </div>

                </div>

                <!-- Profile Photo -->

                <div class="mb-3">

                    <label class="form-label">
                        Profile Photo
                    </label>

                    <input type="file"
                           name="profile_photo"
                           class="form-control"
                           accept=".jpg,.jpeg,.png"
                           required>

                    <div class="invalid-feedback">

                        Please upload profile photo.

                    </div>

                </div>

            </div>

            <!-- Education Details -->

            <div class="tab-pane fade"
                 id="education">

                <!-- Certificate Name -->

                <div class="mb-3">

                    <label class="form-label">
                        Certificate Name
                    </label>

                    <input type="text"
                           name="certificate_name[]"
                           class="form-control"
                           required>

                    <div class="invalid-feedback">

                        Please enter certificate name.

                    </div>

                </div>

                <!-- Institute Name -->

                <div class="mb-3">

                    <label class="form-label">
                        Institute Name
                    </label>

                    <input type="text"
                           name="institute_name[]"
                           class="form-control"
                           required>

                    <div class="invalid-feedback">

                        Please enter institute name.

                    </div>

                </div>

                <!-- Completion Year -->

                <div class="mb-3">

                    <label class="form-label">
                        Completion Year
                    </label>

                    <input type="number"
                           name="completion_year[]"
                           class="form-control"
                           required>

                    <div class="invalid-feedback">

                        Please enter completion year.

                    </div>

                </div>

                <!-- Certificate File -->

                <div class="mb-3">

                    <label class="form-label">
                        Upload Certificate
                    </label>

                    <input type="file"
                           name="certificate_file[]"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           required>

                    <div class="invalid-feedback">

                        Please upload certificate file.

                    </div>

                </div>

            </div>

        </div>

        <!-- Submit Button -->

        <button type="submit"
                class="btn btn-primary mt-4">

            Submit Profile

        </button>

    </form>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
</script>

<!-- Bootstrap Validation -->

<script>

(() => {

    'use strict';

    const forms =
        document.querySelectorAll('.needs-validation');

    Array.from(forms).forEach(form => {

        form.addEventListener('submit', event => {

            const inputs =
                form.querySelectorAll('[required]');

            let firstInvalidField = null;

            inputs.forEach(input => {

                input.classList.remove('is-invalid');

                // File validation

                if (
                    input.type === 'file'
                ) {

                    if (input.files.length === 0) {

                        input.classList.add('is-invalid');

                        if (!firstInvalidField) {

                            firstInvalidField = input;
                        }
                    }
                }

                // Normal validation

                else {

                    if (!input.value.trim()) {

                        input.classList.add('is-invalid');

                        if (!firstInvalidField) {

                            firstInvalidField = input;
                        }
                    }
                }

            });

            // Stop Submit

            if (firstInvalidField) {

                event.preventDefault();
                event.stopPropagation();

                // Personal Tab

                if (
                    firstInvalidField.closest('#personal')
                ) {

                    const personalTab =
                        document.querySelector(
                            '[data-bs-target="#personal"]'
                        );

                    const tab =
                        new bootstrap.Tab(personalTab);

                    tab.show();
                }

                // Education Tab

                if (
                    firstInvalidField.closest('#education')
                ) {

                    const educationTab =
                        document.querySelector(
                            '[data-bs-target="#education"]'
                        );

                    const tab =
                        new bootstrap.Tab(educationTab);

                    tab.show();
                }

                firstInvalidField.focus();
            }

            form.classList.add('was-validated');

        }, false);

    });

})();

</script>

</body>
</html>