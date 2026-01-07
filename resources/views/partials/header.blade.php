<header class="bg-[#334155] text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Logo & Brand -->
        <div class="flex items-center space-x-3">
            <img src="{{ asset('logo.jpg') }}"
                 alt="SAHARA"
                 class="h-10 w-auto rounded">
            <span class="text-xl font-bold tracking-wide">
                SAHARA
            </span>
        </div>

        <!-- Navigation -->
        <nav class="space-x-6 text-sm font-medium">
            <a href="{{ url('/') }}"
               class="hover:text-[#FDE68A] transition">
                Dashboard
            </a>

            <a href="{{ route('donations.index') }}"
               class="hover:text-[#FDE68A] transition">
                Donasi
            </a>

            <a href="{{ route('logistics.index') }}"
                class="hover:text-[#FDE68A] transition">
                Logistik
            </a>

        </nav>

    </div>
</header>
