<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.update.new.password') }}">
        @csrf
        @method('PUT')

        <div>
            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Mettre à jour') }}
            </x-primary-button>
        </div>

        <input type="hidden" name="token" value="{{$request->token}}">
        @error('token')<span class="text-danger">{{ $message }}</span> @enderror
        <input type="hidden" name="email" value="{{ old('email', $request->email) }}">
        @error('email')<span class="text-danger">{{ $message }}</span> @enderror
        <input type="hidden" name="user_id" value="{{ old('user_id', $request->user_id) }}">
        @error('user_id')<span class="text-danger">{{ $message }}</span> @enderror
    </form> 
</x-guest-layout>
