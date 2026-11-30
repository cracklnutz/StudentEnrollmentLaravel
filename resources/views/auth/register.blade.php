<x-guest-layout>
    {{-- Page heading --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-indigo-950">Create an account</h2>
        <p class="mt-1 text-sm text-gray-500">Register to access the student enrollment portal.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Admission Type / Student Status -->
        <div class="mt-4">
            <x-input-label for="is_transferee" :value="__('Admission Type / Student Status')" />
            <select id="is_transferee" name="is_transferee" class="block mt-1 w-full border-purple-200 rounded-xl shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="0" {{ old('is_transferee', '0') === '0' ? 'selected' : '' }}>New Student / Freshman</option>
                <option value="1" {{ old('is_transferee') === '1' ? 'selected' : '' }}>Transferee</option>
            </select>
            <x-input-error :messages="$errors->get('is_transferee')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-5">
            <x-primary-button>
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <div class="mt-5 pt-5 border-t border-purple-100 text-center">
            <p class="text-sm text-gray-500">
                Already have an account?
                <a class="font-medium text-sky-600 hover:text-sky-800 transition-colors" href="{{ route('login') }}">
                    {{ __('Sign in') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
