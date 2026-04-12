<div>
    <!-- Hero Section -->
    <div class="relative bg-amber-600 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-amber-600 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-amber-600 transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="50,0 100,0 50,100 0,100" />
                </svg>

                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                            <span class="block">Hot Suya & fast food</span>
                            <span class="block text-amber-200">delivered hot in Keffi</span>
                        </h1>
                        <p class="mt-3 text-base text-amber-100 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Skip the queue and the traffic. Order premium roasted meats, grilled chicken, side-dishes, and cold drinks from the most trusted street vendors directly to your doorstep.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="{{ route('browse') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-amber-600 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                                    Start Ordering
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="{{ route('rider.register') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-amber-800 hover:bg-amber-900 md:py-4 md:text-lg md:px-10">
                                    Become a Rider
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <!-- Simulated Hero Image for Vendor/Food -->
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1544025162-81766a5067a9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Delicious roasted meat skewers">
        </div>
    </div>

    <!-- Featured Categories/Vendors -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">What are you craving?</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Static placeholders. In 'Browse' phase we will load this from DB -->
                <a href="{{ route('browse', ['category' => 'beef-suya']) }}" class="bg-white rounded-lg shadow sm:p-6 p-4 text-center hover:shadow-md transition">
                    <span class="text-3xl">🥩</span>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Beef Suya</h3>
                </a>
                <a href="{{ route('browse', ['category' => 'chicken']) }}" class="bg-white rounded-lg shadow sm:p-6 p-4 text-center hover:shadow-md transition">
                    <span class="text-3xl">🍗</span>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Chicken</h3>
                </a>
                <a href="{{ route('browse', ['category' => 'shawarma']) }}" class="bg-white rounded-lg shadow sm:p-6 p-4 text-center hover:shadow-md transition">
                    <span class="text-3xl">🌯</span>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Shawarma</h3>
                </a>
                <a href="{{ route('browse', ['category' => 'drinks']) }}" class="bg-white rounded-lg shadow sm:p-6 p-4 text-center hover:shadow-md transition">
                    <span class="text-3xl">🥤</span>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Drinks</h3>
                </a>
            </div>
        </div>
    </div>

    <!-- How it works -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">How SuyaGo Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                    <h3 class="text-lg font-medium text-gray-900">Find a Spot</h3>
                    <p class="mt-2 text-gray-500">Pick from Keffi's best street food vendors and restaurants.</p>
                </div>
                <div class="p-6">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                    <h3 class="text-lg font-medium text-gray-900">Order & Pay</h3>
                    <p class="mt-2 text-gray-500">Fill your cart and pay securely using Paystack or Wallet.</p>
                </div>
                <div class="p-6">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                    <h3 class="text-lg font-medium text-gray-900">Track Delivery</h3>
                    <p class="mt-2 text-gray-500">A rider brings it hot to your location. Track them live!</p>
                </div>
            </div>
        </div>
    </div>
</div>
