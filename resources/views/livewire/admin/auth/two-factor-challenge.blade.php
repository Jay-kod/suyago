<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <h2 class="text-2xl font-bold text-center mb-6">Two-Factor Challenge</h2>

        <div class="mb-4 text-sm text-gray-600">
            @if(! $useRecoveryCode)
                Please confirm access to your account by entering the authentication code provided by your authenticator application.
            @else
                Please confirm access to your account by entering one of your emergency recovery codes.
            @endif
        </div>

        <form wire:submit="verify">
            @if(! $useRecoveryCode)
                <div class="mt-4">
                    <label for="code" class="block font-medium text-sm text-gray-700">Code</label>
                    <input id="code" type="text" inputmode="numeric" autofocus x-ref="code" autocomplete="one-time-code" wire:model="code" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                    @error('code') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            @else
                <div class="mt-4">
                    <label for="recovery_code" class="block font-medium text-sm text-gray-700">Recovery Code</label>
                    <input id="recovery_code" type="text" x-ref="recovery_code" autocomplete="one-time-code" wire:model="recovery_code" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                    @error('recovery_code') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <button type="button" class="text-sm text-gray-600 hover:text-gray-900 underline cursor-pointer" wire:click="toggleRecovery">
                    {{ ! $useRecoveryCode ? 'Use a recovery code' : 'Use an authentication code' }}
                </button>

                <button type="submit" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Log in
                </button>
            </div>
        </form>
    </div>
</div>