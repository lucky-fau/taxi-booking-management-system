<x-app-layout>
    <x-slot name="title">Add New Driver</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Driver') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('admin.drivers.store') }}" method="POST" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Full Name -->
                <div>
                    <x-input-label for="full_name" value="Full Name *" />
                    <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name')" required />
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                </div>

                <!-- Phone -->
                <div>
                    <x-input-label for="phone" value="Phone Number *" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" placeholder="+250 7XX XXX XXX" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" value="Email *" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- License Number -->
                <div>
                    <x-input-label for="license_number" value="License Number *" />
                    <x-text-input id="license_number" name="license_number" type="text" class="mt-1 block w-full" :value="old('license_number')" required />
                    <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                </div>

                <!-- Vehicle Type -->
                <div>
                    <x-input-label for="vehicle_type" value="Vehicle Type *" />
                    <select id="vehicle_type" name="vehicle_type" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Select Vehicle Type</option>
                        <option value="Sedan" {{ old('vehicle_type') == 'Sedan' ? 'selected' : '' }}>Sedan</option>
                        <option value="SUV" {{ old('vehicle_type') == 'SUV' ? 'selected' : '' }}>SUV</option>
                        <option value="Hatchback" {{ old('vehicle_type') == 'Hatchback' ? 'selected' : '' }}>Hatchback</option>
                        <option value="Van" {{ old('vehicle_type') == 'Van' ? 'selected' : '' }}>Van</option>
                        <option value="Motorcycle" {{ old('vehicle_type') == 'Motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                        <option value="Minibus" {{ old('vehicle_type') == 'Minibus' ? 'selected' : '' }}>Minibus</option>
                    </select>
                    <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
                </div>

                <!-- Vehicle Plate -->
                <div>
                    <x-input-label for="vehicle_plate" value="Vehicle Plate *" />
                    <x-text-input id="vehicle_plate" name="vehicle_plate" type="text" class="mt-1 block w-full" :value="old('vehicle_plate')" placeholder="e.g., RAC 123 A" required />
                    <x-input-error :messages="$errors->get('vehicle_plate')" class="mt-2" />
                </div>

                <!-- Vehicle Color -->
                <div>
                    <x-input-label for="vehicle_color" value="Vehicle Color" />
                    <x-text-input id="vehicle_color" name="vehicle_color" type="text" class="mt-1 block w-full" :value="old('vehicle_color')" />
                    <x-input-error :messages="$errors->get('vehicle_color')" class="mt-2" />
                </div>

                <!-- Vehicle Year -->
                <div>
                    <x-input-label for="vehicle_year" value="Vehicle Year" />
                    <x-text-input id="vehicle_year" name="vehicle_year" type="number" class="mt-1 block w-full" :value="old('vehicle_year')" min="1990" max="2030" />
                    <x-input-error :messages="$errors->get('vehicle_year')" class="mt-2" />
                </div>
            </div>

            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-700 dark:text-blue-300 font-medium">Account Credentials</p>
                        <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">A user account will be created automatically. A random password will be generated and shown after submission.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.drivers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Create Driver
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
