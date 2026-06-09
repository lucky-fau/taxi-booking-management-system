<x-app-layout>
    <x-slot name="title">Edit Driver</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Driver') }} - {{ $driver->full_name }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('admin.drivers.update', $driver) }}" method="POST" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="full_name" value="Full Name *" />
                    <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $driver->full_name)" required />
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="Phone Number *" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $driver->phone)" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="license_number" value="License Number *" />
                    <x-text-input id="license_number" name="license_number" type="text" class="mt-1 block w-full" :value="old('license_number', $driver->license_number)" required />
                    <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="vehicle_type" value="Vehicle Type *" />
                    <select id="vehicle_type" name="vehicle_type" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="Sedan" {{ (old('vehicle_type', $driver->vehicle_type) == 'Sedan') ? 'selected' : '' }}>Sedan</option>
                        <option value="SUV" {{ (old('vehicle_type', $driver->vehicle_type) == 'SUV') ? 'selected' : '' }}>SUV</option>
                        <option value="Hatchback" {{ (old('vehicle_type', $driver->vehicle_type) == 'Hatchback') ? 'selected' : '' }}>Hatchback</option>
                        <option value="Van" {{ (old('vehicle_type', $driver->vehicle_type) == 'Van') ? 'selected' : '' }}>Van</option>
                        <option value="Motorcycle" {{ (old('vehicle_type', $driver->vehicle_type) == 'Motorcycle') ? 'selected' : '' }}>Motorcycle</option>
                        <option value="Minibus" {{ (old('vehicle_type', $driver->vehicle_type) == 'Minibus') ? 'selected' : '' }}>Minibus</option>
                    </select>
                    <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="vehicle_plate" value="Vehicle Plate *" />
                    <x-text-input id="vehicle_plate" name="vehicle_plate" type="text" class="mt-1 block w-full" :value="old('vehicle_plate', $driver->vehicle_plate)" required />
                    <x-input-error :messages="$errors->get('vehicle_plate')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="vehicle_color" value="Vehicle Color" />
                    <x-text-input id="vehicle_color" name="vehicle_color" type="text" class="mt-1 block w-full" :value="old('vehicle_color', $driver->vehicle_color)" />
                    <x-input-error :messages="$errors->get('vehicle_color')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="vehicle_year" value="Vehicle Year" />
                    <x-text-input id="vehicle_year" name="vehicle_year" type="number" class="mt-1 block w-full" :value="old('vehicle_year', $driver->vehicle_year)" min="1990" max="2030" />
                    <x-input-error :messages="$errors->get('vehicle_year')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="availability_status" value="Availability *" />
                    <select id="availability_status" name="availability_status" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="available" {{ old('availability_status', $driver->availability_status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="busy" {{ old('availability_status', $driver->availability_status) == 'busy' ? 'selected' : '' }}>Busy</option>
                        <option value="offline" {{ old('availability_status', $driver->availability_status) == 'offline' ? 'selected' : '' }}>Offline</option>
                    </select>
                    <x-input-error :messages="$errors->get('availability_status')" class="mt-2" />
                </div>

                <div class="flex items-center">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_verified" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" {{ $driver->is_verified ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Verified Driver</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.drivers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Cancel</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Update Driver
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
