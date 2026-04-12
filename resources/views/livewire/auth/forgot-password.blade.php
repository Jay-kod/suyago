<div>
    <div class='mb-4 text-center'>
        <h2 class='text-2xl font-bold text-gray-900'>Reset Password</h2>
        <p class='mt-2 text-sm text-gray-600'>Enter your email to receive a reset link</p>
    </div>

    @if (session('status'))
        <div class='mb-4 font-medium text-sm text-green-600'>
            {{ session('status') }}
        </div>
    @endif
    
    @if (\)
        <div class='mb-4 font-medium text-sm text-green-600'>
            {{ \ }}
        </div>
    @endif

    <form wire:submit='sendPasswordResetLink' class='space-y-4'>
        <div>
            <label for='email' class='block text-sm font-medium text-gray-700'>Email Address</label>
            <input wire:model='email' id='email' type='email' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
            @error('email') <span class='text-red-500 text-xs'>{{ \ }}</span> @enderror
        </div>

        <div>
            <button type='submit' class='w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500'>
                Email Password Reset Link
            </button>
        </div>
    </form>
    
    <div class='mt-4 text-center'>
        <p class='text-sm text-gray-600'>Remember your password? <a wire:navigate href='{{ route('login') }}' class='font-medium text-red-600 hover:text-red-500'>Log in</a></p>
    </div>
</div>



