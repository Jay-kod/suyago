<div>
    <div class='mb-4 text-center'>
        <h2 class='text-2xl font-bold text-gray-900'>Update Password</h2>
        <p class='mt-2 text-sm text-gray-600'>Enter your new password below</p>
    </div>

    <form wire:submit='resetPassword' class='space-y-4'>
        <input type='hidden' wire:model='token'>
        <input type='hidden' wire:model='email'>
        
        <div>
            <label for='email' class='block text-sm font-medium text-gray-700'>Email Address</label>
            <input wire:model='email' id='email' type='email' disabled class='bg-gray-100 mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm'>
            @error('email') <span class='text-red-500 text-xs'>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for='password' class='block text-sm font-medium text-gray-700'>New Password</label>
            <input wire:model='password' id='password' type='password' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
            @error('password') <span class='text-red-500 text-xs'>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for='password_confirmation' class='block text-sm font-medium text-gray-700'>Confirm Password</label>
            <input wire:model='password_confirmation' id='password_confirmation' type='password' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
        </div>

        <div>
            <button type='submit' class='w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500'>
                Reset Password
            </button>
        </div>
    </form>
</div>

