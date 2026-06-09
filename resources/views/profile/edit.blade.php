<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Profile Settings') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Manage your account information and photo</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Profile Photo & Info Card -->
        <div class="glass-card dark:glass-card-dark rounded-2xl overflow-hidden">
            <div class="relative bg-gradient-to-r from-primary-500 via-primary-600 to-secondary-600 px-6 py-10 sm:px-10">
                <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23fff\" fill-opacity=\"0.3\" fill-rule=\"evenodd\"%3E%3Cpath d=\"M0 40L40 0H20L0 20M40 40V20L20 40\"/%3E%3C/g%3E%3C/svg%3E'); background-size: 30px 30px;"></div>
                <div class="relative flex flex-col sm:flex-row items-center sm:items-end space-y-4 sm:space-y-0 sm:space-x-6">
                    <!-- Profile Photo -->
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-2xl overflow-hidden border-4 border-white/30 shadow-xl bg-white/10 backdrop-blur-sm">
                            <img id="profile-preview-img" src="{{ $user->profile_photo ? Storage::url($user->profile_photo) : '' }}" 
                                 alt="Profile" class="w-full h-full object-cover"
                                 style="{{ $user->profile_photo ? '' : 'display: none' }}">
                            <div id="profile-preview-fallback" class="w-full h-full flex items-center justify-center"
                                 style="{{ $user->profile_photo ? 'display: none' : '' }}">
                                <span class="text-4xl font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <label for="profile_photo" class="absolute -bottom-2 -right-2 w-10 h-10 rounded-xl bg-white dark:bg-gray-800 shadow-lg flex items-center justify-center cursor-pointer hover:scale-110 transition-transform border border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </label>
                    </div>
                    <div class="text-center sm:text-left pb-2">
                        <h3 class="text-2xl font-bold text-white">{{ $user->name }}</h3>
                        <p class="text-blue-100 text-sm">{{ ucfirst($user->role) }} · {{ $user->email }}</p>
                        <div class="mt-2 flex items-center justify-center sm:justify-start space-x-2 text-xs">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-white/20 text-white">
                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                                {{ $user->isActive() ? 'Active' : ucfirst($user->status) }}
                            </span>
                            <span class="text-white/60">Joined {{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information Form -->
        <div class="glass-card dark:glass-card-dark rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/20 to-secondary-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Profile Information</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Update your personal details and profile photo</p>
                    </div>
                </div>

                <form id="profile-form" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div>
                            <x-input-label for="name" :value="__('Full Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <!-- Username -->
                        <div>
                            <x-input-label for="username" :value="__('Username')" />
                            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $user->username)" autocomplete="username" />
                            <x-input-error class="mt-2" :messages="$errors->get('username')" />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="mt-2">
                                    <p class="text-sm text-yellow-600 dark:text-yellow-400">
                                        {{ __('Your email address is unverified.') }}
                                        <button form="send-verification" class="underline hover:text-yellow-700 dark:hover:text-yellow-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                            {{ __('Click here to re-send the verification email.') }}
                                        </button>
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- Phone -->
                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" placeholder="+250 7XX XXX XXX" />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>

                        <!-- Address -->
                        <div class="md:col-span-2">
                            <x-input-label for="address" :value="__('Address')" />
                            <textarea id="address" name="address" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('address', $user->address) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>
                    </div>

                    <!-- Profile Photo Upload -->
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="hidden"
                           onchange="const file = this.files[0]; if (file) { const reader = new FileReader(); reader.onload = function(e) { const img = document.getElementById('profile-preview-img'); if (img) { img.src = e.target.result; img.style.display = ''; const fallback = document.getElementById('profile-preview-fallback'); if (fallback) fallback.style.display = 'none'; } }; reader.readAsDataURL(file); }">

                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200/50 dark:border-white/5">
                        <button type="submit" class="btn-primary inline-flex items-center px-6 py-2.5 text-sm font-medium rounded-xl">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Save Changes
                        </button>

                        @if (session('status') === 'profile-updated')
                            <span x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-sm font-medium">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Saved successfully!
                            </span>
                        @endif
                    </div>
                </form>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="hidden">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Update Password -->
        <div class="glass-card dark:glass-card-dark rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="glass-card dark:glass-card-dark rounded-2xl overflow-hidden border border-red-200/50 dark:border-red-800/30">
            <div class="p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
