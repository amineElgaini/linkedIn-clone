<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <!-- Photo -->
    <div class="mt-4">
        <x-input-label for="photo" :value="__('Profile Photo')" />
        <input id="photo" name="photo" type="file" class="mt-1 block w-full">
        @if($profile->photo)
            <img src="{{ asset('storage/'.$profile->photo) }}" class="mt-2 h-20 w-20 object-cover rounded-full">
        @endif
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>

    <!-- Bio -->
    <div class="mt-4">
        <x-input-label for="bio" :value="__('Bio')" />
        <textarea id="bio" name="bio" rows="3" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('bio', $profile->bio) }}</textarea>
        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
    </div>

    <!-- Speciality -->
    <div class="mt-4">
        <x-input-label for="speciality" :value="__('Speciality')" />
        <input id="speciality" name="speciality" type="text" class="mt-1 block w-full" value="{{ old('speciality', $profile->speciality) }}">
        <x-input-error :messages="$errors->get('speciality')" class="mt-2" />
    </div>

    <!-- Company Name -->
    <div class="mt-4">
        <x-input-label for="company_name" :value="__('Company Name')" />
        <input id="company_name" name="company_name" type="text" class="mt-1 block w-full" value="{{ old('company_name', $profile->company_name) }}">
        <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4 mt-4">
        <x-primary-button>{{ __('Save') }}</x-primary-button>

        @if (session('status') === 'Profile updated successfully!')
            <p class="text-sm text-green-600">{{ __('Saved.') }}</p>
        @endif
    </div>
</form>

</section>
