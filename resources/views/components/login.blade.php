@if (!session()->has('is_login'))
<div class="fixed inset-0 z-50 flex items-center justify-center">

    {{-- BLUR BACKGROUND --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-md"></div>

    {{-- CARD LOGIN --}}
    <div class="relative bg-[#13263f] p-8 rounded-xl w-[380px] shadow-xl">
        <h2 class="text-2xl font-bold text-center mb-6 text-white">
            Login
        </h2>

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <input
                type="text"
                name="username"
                placeholder="Username"
                class="w-full mb-4 px-4 py-2 rounded bg-[#0b1a2a] text-white focus:outline-none"
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                class="w-full mb-6 px-4 py-2 rounded bg-[#0b1a2a] text-white focus:outline-none"
            >

            <button class="w-full bg-blue-600 hover:bg-blue-700 py-2 rounded font-semibold">
                Login
            </button>
        </form>
    </div>
</div>
@endif
