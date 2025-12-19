<nav class="bg-white border-b shadow" x-data>
    <div class="max-w-5xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <div class="text-lg font-bold text-gray-800">
                BERITA
            </div>

            {{-- Menu --}}
            <div class="flex space-x-6">

                {{-- HOME --}}
                <a href="/berita-all"
                    class="block  hover:text-blue-600">
                    HOME
                </a>

                {{-- KALTENG --}}
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-1 text-gray-700 hover:text-blue-600">
                        KALTENG
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        @click.outside="open = false"
                        class="absolute mt-2 w-52 bg-white border rounded shadow z-50">
                        <a href="/berita-kategori?kategori={{ urlencode('Palangka Raya') }}"
                            class="block px-4 py-2 hover:bg-gray-100">
                            Palangka Raya
                        </a>
                        <a href="/berita-kategori?kategori={{ urlencode('Kotawaringin Barat') }}"
                            class="block px-4 py-2 hover:bg-gray-100">
                            Kotawaringin Barat
                        </a>
                        <a href="/berita-kategori?kategori={{ urlencode('Kapuas') }}"
                            class="block px-4 py-2 hover:bg-gray-100">
                            Kapuas
                        </a>
                    </div>
                </div>

                {{-- MITRA --}}
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-1 text-gray-700 hover:text-blue-600">
                        MITRA
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        @click.outside="open = false"
                        class="absolute mt-2 w-60 bg-white border rounded shadow z-50">
                        <a href="/berita-kategori?kategori={{ urlencode('Pemprov Kalteng') }}"
                            class="block px-4 py-2 hover:bg-gray-100">
                            Pemprov Kalteng
                        </a>

                        {{-- DPRD --}}
                        <div x-data="{ sub: false }">
                            <button
                                @click="sub = !sub"
                                class="w-full flex justify-between items-center px-4 py-2 hover:bg-gray-100">
                                DPRD
                                <span>☰</span>
                            </button>
                            <div x-show="sub" class="ml-4 border-l">
                                <a href="/berita-kategori?kategori={{ urlencode('DPRD Kalteng') }}"
                                    class="block px-4 py-2 hover:bg-gray-100">
                                    DPRD Kalteng
                                </a>
                            </div>
                        </div>

                        {{-- Pemkab / Pemko --}}
                        <div x-data="{ sub: false }">
                            <button
                                @click="sub = !sub"
                                class="w-full flex justify-between items-center px-4 py-2 hover:bg-gray-100">
                                Pemkab / Pemko
                                <span>☰</span>
                            </button>
                            <div x-show="sub" class="ml-4 border-l">
                                <a href="/berita-kategori?kategori={{ urlencode('Pemko Palangka Raya') }}"
                                    class="block px-4 py-2 hover:bg-gray-100">
                                    Pemko Palangka Raya
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>