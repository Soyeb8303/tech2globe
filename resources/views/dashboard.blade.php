<x-app-layout>

    <x-slot name="header">

        <h2
            class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">

            {{ __('Dashboard') }}

        </h2>

    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->

            @if(session('success'))

                <div
                    class="bg-green-500 text-white p-4 rounded mb-4">

                    {{ session('success') }}

                </div>

            @endif

            <!-- Profile List -->

            @foreach($profiles as $profile)

                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">

                    <div class="p-6">

                        <!-- Profile Photo -->

                        @if($profile->profile_photo)

                            <img
                                src="{{ asset('storage/' . $profile->profile_photo) }}"
                                width="120"
                                class="rounded mb-4">

                        @endif

                        <!-- Personal Details -->

                        <h2 class="mb-2 text-gray-700 dark:text-gray-300">
                          <strong>Name</strong>
                            {{ $profile->full_name }}

                        </h2>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>Email:</strong>
                            {{ $profile->user->email }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>Phone:</strong>
                            {{ $profile->phone }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>Date of Birth:</strong>
                            {{ $profile->dob }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>Gender:</strong>
                            {{ $profile->gender }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>Address:</strong>
                            {{ $profile->address1 }},
                            {{ $profile->address2 }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>City:</strong>
                            {{ $profile->city }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>State:</strong>
                            {{ $profile->state }}
                        </p>

                        <p class="mb-2 text-gray-700 dark:text-gray-300">
                            <strong>Pincode:</strong>
                            {{ $profile->pincode }}
                        </p>

                        <p class="mb-4 text-gray-700 dark:text-gray-300">
                            <strong>Country:</strong>
                            {{ $profile->country }}
                        </p>

                        <!-- Education Details -->

                        <h3
                            class="text-xl font-semibold text-gray-800 dark:text-white mt-6 mb-4">

                            Education Details

                        </h3>

                        @foreach($profile->educations as $education)

                            <div
                                class="border p-4 rounded mb-3 dark:border-gray-600">

                                <p class="mb-2 text-gray-700 dark:text-gray-300">

                                    <strong>Certificate:</strong>

                                    {{ $education->certificate_name }}

                                </p>

                                <p class="mb-2 text-gray-700 dark:text-gray-300">

                                    <strong>Institute:</strong>

                                    {{ $education->institute_name }}

                                </p>

                                <p class="mb-2 text-gray-700 dark:text-gray-300">

                                    <strong>Completion Year:</strong>

                                    {{ $education->completion_year }}

                                </p>

                                @if($education->certificate_file)

                                    <a
                                        href="{{ asset('storage/' . $education->certificate_file) }}"
                                        target="_blank"
                                        class="text-white">

                                        View Certificate

                                    </a>

                                @endif

                            </div>

                        @endforeach

                        <!-- Buttons -->

                        <div class="mt-6 flex gap-3">

                            <!-- Edit Button -->

                            <a
                                href="{{ route('profile.edit', $profile->id) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">

                                Edit

                            </a>

                            <!-- Delete Button -->

                            <form
                                action="{{ route('profile.delete', $profile->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Are you sure?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</x-app-layout>