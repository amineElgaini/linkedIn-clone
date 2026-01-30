<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Search User Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Search Form -->
            <div class="bg-white shadow-md rounded-lg mb-8 p-6">
                <form action="{{ route('profiles_search') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                    <input name="name" type="text" placeholder="Enter user name..."
                           class="w-full sm:flex-1 border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-md transition-colors">
                        Search
                    </button>
                </form>
            </div>

            <!-- Profile Content -->
            @if (isset($user) && $user)
                <div class="bg-white shadow-md rounded-lg overflow-hidden">

                    <!-- Header / Cover -->
                    <div class="h-40 w-full bg-blue-500 flex items-center justify-center">
                        @if($user->profile?->photo)
                            <img src="{{ asset('storage/' . $user->profile->photo) }}" 
                                 alt="{{ $user->name }}" 
                                 class="h-32 w-32 object-cover rounded-full border-4 border-white -mt-16">
                        @else
                            <div class="h-32 w-32 flex items-center justify-center rounded-full bg-gray-200 -mt-16 border-4 border-white">
                                <span class="text-gray-400 text-6xl">👤</span>
                            </div>
                        @endif
                    </div>

                    <!-- Profile Details -->
                    <div class="px-6 py-6">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $user->name }}</h1>
                        <p class="text-gray-600 mb-4">{{ $user->email }}</p>

                        <div class="space-y-2">
                            <p><span class="font-semibold">Bio:</span> {{ $user->profile?->bio ?? 'Not set' }}</p>
                            <p><span class="font-semibold">Speciality:</span> {{ $user->profile?->speciality ?? 'Not set' }}</p>
                            <p><span class="font-semibold">Company:</span> {{ $user->profile?->company_name ?? 'Not set' }}</p>
                            <p><span class="font-semibold">Role:</span> {{ $user->role }}</p>
                        </div>

                        <!-- Optional action buttons -->
                        <div class="mt-6">
                            <a href="{{ route('profile.edit', $user->id) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md font-semibold transition-colors">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            @elseif (request()->has('name'))
                <div class="bg-white shadow-md rounded-lg p-6 text-center text-gray-500">
                    No user found with the name "<strong>{{ request('name') }}</strong>".
                </div>
            @else
                <div class="bg-white shadow-md rounded-lg p-6 text-center text-gray-500">
                    Please search for a user by name to view their profile.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
