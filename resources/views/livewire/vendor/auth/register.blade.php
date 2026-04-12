<div>
    <div class='mb-4 text-center'>
        <h2 class='text-2xl font-bold text-gray-900'>Become a Vendor</h2>
        <p class='mt-2 text-sm text-gray-600'>Join SuyaGo to sell on our platform</p>
    </div>

    <form wire:submit='register' class='space-y-4'>
        <div>
            <label for='full_name' class='block text-sm font-medium text-gray-700'>Owner Full Name</label>
            <input wire:model='full_name' id='full_name' type='text' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
            @error('full_name') <span class='text-red-500 text-xs'>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for='email' class='block text-sm font-medium text-gray-700'>Email Address</label>
            <input wire:model='email' id='email' type='email' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
            @error('email') <span class='text-red-500 text-xs'>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for='phone' class='block text-sm font-medium text-gray-700'>Phone Number</label>
            <input wire:model='phone' id='phone' type='text' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
            @error('phone') <span class='text-red-500 text-xs'>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for='password' class='block text-sm font-medium text-gray-700'>Password</label>
            <input wire:model='password' id='password' type='password' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
            @error('password') <span class='text-red-500 text-xs'>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for='password_confirmation' class='block text-sm font-medium text-gray-700'>Confirm Password</label>
            <input wire:model='password_confirmation' id='password_confirmation' type='password' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm'>
        </div>

        <div>
            <button type='submit' class='w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500'>
                Register as Vendor
            </button>
        </div>
    </form>
    
    <div class='mt-4 text-center'>
        <p class='text-sm text-gray-600'>Already have an account? <a wire:navigate href='{{ route('login') }}' class='font-medium text-red-600 hover:text-red-500'>Log in</a></p>
    </div>
</div>

