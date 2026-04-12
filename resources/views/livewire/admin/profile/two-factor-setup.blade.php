<div>
    <h3 class="text-lg font-medium text-gray-900">Two Factor Authentication</h3>
    <p class="mt-1 text-sm text-gray-600">
        Add additional security to your account using two factor authentication.
    </p>

    <div class="mt-5">
        @if(! $this->user->hasEnabledTwoFactorAuthentication())
            <div class="max-w-xl text-sm text-gray-600">
                <p>When two factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.</p>
            </div>

            <div class="mt-5">
                <input type="password" wire:model="password" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" placeholder="Current Password">
                @error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="mt-5">
                <button wire:click="enableTwoFactorAuthentication" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Enable
                </button>
            </div>
        @else
            @if($showingQrCode)
                <div class="mt-4 max-w-xl text-sm text-gray-600">
                    <p class="font-semibold">Two factor authentication is now enabled. Scan the following QR code using your phone's authenticator application.</p>
                </div>
                <div class="mt-4">
                    {!! $this->user->twoFactorQrCodeSvg() !!}
                </div>
                <div class="mt-4 max-w-xl text-sm text-gray-600">
                    <p class="font-semibold">Setup Key: {{ decrypt($this->user->two_factor_secret) }}</p>
                </div>

                <div class="mt-4">
                    <label for="code" class="block font-medium text-sm text-gray-700">Code</label>
                    <input id="code" type="text" inputmode="numeric" autofocus x-ref="code" autocomplete="one-time-code" wire:model="code" class="block mt-1 w-1/2 border-gray-300 rounded-md shadow-sm">
                    @error('code') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="mt-5">
                    <button wire:click="confirmTwoFactorAuthentication" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Confirm
                    </button>
                </div>
            @endif

            @if($showingRecoveryCodes)
                <div class="mt-4 max-w-xl text-sm text-gray-600">
                    <p class="font-semibold">Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two factor authentication device is lost.</p>
                </div>
                <div class="grid gap-1 max-w-xl mt-4 px-4 py-4 font-mono text-sm bg-gray-100 rounded-lg">
                    @foreach((array) $user->recoveryCodes() as $code)
                        <div>{{ $code }}</div>
                    @endforeach
                </div>
                <div class="mt-5">
                    <button wire:click="regenerateRecoveryCodes" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Regenerate Recovery Codes
                    </button>
                </div>
            @endif

            @if(! $showingQrCode && ! $showingRecoveryCodes)
                <div class="mt-5">
                    <button wire:click="showRecoveryCodes" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Show Recovery Codes
                    </button>

                    <div class="mt-4">
                        <input type="password" wire:model="password" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" placeholder="Current Password to Disable">
                        @error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-5">
                    <button wire:click="disableTwoFactorAuthentication" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                        Disable
                    </button>
                </div>
            @endif
        @endif
    </div>
</div>