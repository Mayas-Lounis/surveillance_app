<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white px-4 py-8 space-y-8">

        {{-- Messages --}}
        @if(session('success') || session('error'))
            <div class="px-6 py-3 rounded-xl bg-green-500/10 text-green-300 max-w-4xl w-full text-center shadow">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        {{-- Flux vidéo --}}
        <div class="w-full max-w-6xl h-[70vh] relative border border-cyan-500 rounded-2xl overflow-hidden shadow-lg bg-black">
            <iframe id="camera-iframe"
                    src="{{ $camera->url }}"
                    class="w-full h-full"
                    allowfullscreen
                    frameborder="0"
                    scrolling="no"
                    style="display: block;">
            </iframe>
        </div>

        {{-- Boutons d'action --}}
        <div class="flex flex-wrap justify-center gap-4">
            <form action="{{ route('cameras.record', $camera->id) }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-lime-500 hover:bg-lime-600 text-black font-semibold px-6 py-2 rounded-xl shadow transition">
                    ▶️ Record 5s
                </button>
            </form>

            <button id="fullscreen-btn"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-xl shadow transition">
                🔲 Full screen
            </button>
        </div>
    </div>

    <script>
        const btn = document.getElementById('fullscreen-btn');
        const iframe = document.getElementById('camera-iframe');

        btn.addEventListener('click', () => {
            if (iframe.requestFullscreen) {
                iframe.requestFullscreen();
            } else if (iframe.webkitRequestFullscreen) {
                iframe.webkitRequestFullscreen();
            } else if (iframe.msRequestFullscreen) {
                iframe.msRequestFullscreen();
            }
        });
    </script>
</x-app-layout>
