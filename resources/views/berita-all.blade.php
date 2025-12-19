<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Berita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen">

    <x-navbar />

    {{-- CONTENT --}}
    <div class="max-w-5xl mx-auto py-10 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
                <h2 class="text-2xl font-semibold text-gray-800">
                    Daftar Berita
                </h2>

                {{-- Search --}}
                <form method="GET" action="{{ url()->current() }}" class="flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul atau hari..."
                        class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Cari
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Judul</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Hari</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Tanggal</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Jam</th>
                        </tr>
                    </thead>

                    <tbody id="berita-container" class="divide-y divide-gray-200">
                        @forelse ($beritas as $berita)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $berita->judul }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $berita->hari }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $berita->tgl->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $berita->jam->format('H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                Tidak ada berita
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="loading" class="hidden text-center py-6 text-gray-500">
                Memuat berita...
            </div>

        </div>
    </div>

    {{-- Infinite Scroll Script --}}
    <script>
        let page = 2;
        let loading = false;
        let lastPage = {{ $beritas->lastPage() }};
        const loadingEl = document.getElementById('loading');

        window.addEventListener('scroll', () => {
            if (loading || page > lastPage) return;

            if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 200) {
                loadMore();
            }
        });

        function loadMore() {
            loading = true;
            loadingEl.classList.remove('hidden');

            const params = new URLSearchParams({
                page: page,
                search: '{{ request('search') }}'
            });

            fetch(`{{ url()->current() }}?${params.toString()}`)
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const rows = doc.querySelectorAll('#berita-container tr');

                    rows.forEach(row => {
                        document.querySelector('#berita-container').appendChild(row);
                    });

                    page++;
                    loading = false;
                    loadingEl.classList.add('hidden');
                })
                .catch(() => {
                    loading = false;
                    loadingEl.classList.add('hidden');
                });
        }
    </script>

</body>
</html>
