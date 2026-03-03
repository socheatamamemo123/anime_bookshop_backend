<x-guest-layout>
    <div class="min-h-screen bg-[#1a1a2e] flex items-center justify-center">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-[#1f2937] rounded-full mx-auto flex items-center justify-center mb-4">
                    <span class="text-2xl text-white">→</span>
                </div>
                <h1 class="text-2xl font-bold text-white">Anime Book Shop</h1>
                <p class="text-gray-400">Admin Portal</p>
            </div>

            <!-- Login Form -->
            <div class="bg-[#1f2937] rounded-lg p-8">
                <h2 class="text-xl font-semibold text-white mb-6">Sign In</h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm mb-2">Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full bg-[#1a1a2e] border border-[#374151] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-green-500"
                            placeholder="admin@animeshop.com"
                            required
                            autofocus
                        />
                        @error('email')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-400 text-sm mb-2">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="w-full bg-[#1a1a2e] border border-[#374151] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-green-500"
                            placeholder="Enter your password"
                            required
                        />
                        @error('password')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-white text-[#1a1a2e] font-semibold py-3 rounded-lg hover:bg-gray-200 transition-colors"
                    >
                        Sign In
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
