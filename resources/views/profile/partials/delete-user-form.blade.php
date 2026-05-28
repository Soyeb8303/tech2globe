<section class="space-y-6">

    <header>

        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">

            {{ __('Delete Profile') }}

        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">

            {{ __('Once your profile is deleted, all profile and education data will be permanently deleted.') }}

        </p>

    </header>

    <!-- Delete Button -->

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-profile-deletion')">

        {{ __('Delete Profile') }}

    </x-danger-button>

    <!-- Modal -->

    <x-modal
        name="confirm-profile-deletion"
        :show="$errors->any()"
        focusable>

        <form method="POST"
              action="{{ route('profile.delete', $profile->id) }}"
              class="p-6">

            @csrf
            @method('DELETE')

            <h2
                class="text-lg font-medium text-gray-900 dark:text-gray-100">

                {{ __('Are you sure you want to delete this profile?') }}

            </h2>

            <p
                class="mt-1 text-sm text-gray-600 dark:text-gray-400">

                {{ __('Once the profile is deleted, all personal and education details will be permanently removed.') }}

            </p>

            <div class="mt-6 flex justify-end">

                <!-- Cancel Button -->

                <x-secondary-button
                    x-on:click="$dispatch('close')">

                    {{ __('Cancel') }}

                </x-secondary-button>

                <!-- Delete Button -->

                <x-danger-button class="ms-3">

                    {{ __('Delete Profile') }}

                </x-danger-button>

            </div>

        </form>

    </x-modal>

</section>