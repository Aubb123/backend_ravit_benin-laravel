<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        Avant de pouvoir accéder à cette page, vous devez activer votre compte en confirmant votre adresse e-mail. 
        Après votre inscription, ou après un changement d'e-mail dans les paramètres de votre compte, 
        nous vous avons envoyé un e-mail de vérification.  <br> 
        Veuillez consulter votre boîte de réception pour activer votre compte. 
        Si vous n'avez pas reçu l'e-mail, veuillez cliquer sur le bouton ci-dessous pour que nous vous envoyions à nouveau 
        l'e-mail de vérification. Merci pour votre compréhension.
    </div>

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('email.resend') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form> 

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('email.change') }}">
        @csrf
        @method('PUT')
        <!-- Email Address -->
        <div>
            <label  for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-300" >E-mail :</label>
            <input class="block mt-1 w-full" type="email" name="email" id="email" value="{{ old('email', $user->email ? $user->email : '') }}" placeholder="Entrez votre adresse email (Ex: exemple@xxx.com)" required />
            @error('email')<span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-3">
                {{ __('Update') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
