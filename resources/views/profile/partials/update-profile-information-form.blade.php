<section>

    <header>

        <h2
            class="text-lg font-medium text-gray-900 dark:text-gray-100">

            {{ __('Update Profile') }}

        </h2>

        <p
            class="mt-1 text-sm text-gray-600 dark:text-gray-400">

            {{ __('Update your personal and profile information.') }}

        </p>

    </header>

    <form method="POST"
          action="{{ route('profile.update', $profile->id) }}"
          enctype="multipart/form-data"
          class="mt-6 space-y-6">

        @csrf
        @method('PUT')

        <!-- Full Name -->

        <div>

            <x-input-label
                for="full_name"
                :value="__('Full Name')" />

            <x-text-input
                id="full_name"
                name="full_name"
                type="text"
                class="mt-1 block w-full"
                :value="old('full_name', $profile->full_name)"
                required />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('full_name')" />

        </div>

        <!-- Email -->

        <div>

            <x-input-label
                for="email"
                :value="__('Email')" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $profile->user->email)"
                readonly />

        </div>

        <!-- Phone -->

        <div>

            <x-input-label
                for="phone"
                :value="__('Phone')" />

            <x-text-input
                id="phone"
                name="phone"
                type="text"
                class="mt-1 block w-full"
                :value="old('phone', $profile->phone)"
                required />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('phone')" />

        </div>

        <!-- DOB -->

        <div>

            <x-input-label
                for="dob"
                :value="__('Date of Birth')" />

            <x-text-input
                id="dob"
                name="dob"
                type="date"
                class="mt-1 block w-full"
                :value="old('dob', $profile->dob)"
                required />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('dob')" />

        </div>

        <!-- Gender -->

        <div>

            <x-input-label
                for="gender"
                :value="__('Gender')" />

            <select
                name="gender"
                class="mt-1 block w-full border-gray-300 rounded">

                <option value="Male"
                    {{ $profile->gender == 'Male' ? 'selected' : '' }}>
                    Male
                </option>

                <option value="Female"
                    {{ $profile->gender == 'Female' ? 'selected' : '' }}>
                    Female
                </option>

            </select>

        </div>

        <!-- Address 1 -->

        <div>

            <x-input-label
                for="address1"
                :value="__('Address Line 1')" />

            <textarea
                name="address1"
                class="mt-1 block w-full border-gray-300 rounded"
                required>{{ old('address1', $profile->address1) }}</textarea>

        </div>

        <!-- Address 2 -->

        <div>

            <x-input-label
                for="address2"
                :value="__('Address Line 2')" />

            <textarea
                name="address2"
                class="mt-1 block w-full border-gray-300 rounded">{{ old('address2', $profile->address2) }}</textarea>

        </div>

        <!-- City -->

        <div>

            <x-input-label
                for="city"
                :value="__('City')" />

            <x-text-input
                id="city"
                name="city"
                type="text"
                class="mt-1 block w-full"
                :value="old('city', $profile->city)"
                required />

        </div>

        <!-- State -->

        <div>

            <x-input-label
                for="state"
                :value="__('State')" />

            <x-text-input
                id="state"
                name="state"
                type="text"
                class="mt-1 block w-full"
                :value="old('state', $profile->state)"
                required />

        </div>

        <!-- Pincode -->

        <div>

            <x-input-label
                for="pincode"
                :value="__('Pincode')" />

            <x-text-input
                id="pincode"
                name="pincode"
                type="text"
                class="mt-1 block w-full"
                :value="old('pincode', $profile->pincode)"
                required />

        </div>

        <!-- Country -->

        <div>

            <x-input-label
                for="country"
                :value="__('Country')" />

            <x-text-input
                id="country"
                name="country"
                type="text"
                class="mt-1 block w-full"
                :value="old('country', $profile->country)"
                required />

        </div>

        <!-- Profile Photo -->

        <div>

            <x-input-label
                for="profile_photo"
                :value="__('Profile Photo')" />

            <input
                type="file"
                name="profile_photo"
                class="mt-1 block w-full border-gray-300 rounded">

            @if($profile->profile_photo)

                <img
                    src="{{ asset('storage/' . $profile->profile_photo) }}"
                    width="120"
                    class="mt-3 rounded">

            @endif

        </div>

        <!-- Save Button -->

        <div class="flex items-center gap-4">

            <x-primary-button>

                {{ __('Update Profile') }}

            </x-primary-button>

        </div>

    </form>

</section>

