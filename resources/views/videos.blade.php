<x-app-layout>
    <div class="p-6 max-w-6xl mx-auto">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center gap-2">
            📼 <span>Vidéos enregistrées</span>
        </h2>

        @forelse($videos as $video)
            <div class="mb-8 bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition p-6">
                <div class="mb-4 flex flex-col md:flex-row md:justify-between md:items-center">
                    <div>
                        <p class="text-gray-700 font-semibold">
                            Caméra : <span class="text-gray-900">{{ $video->camera->name }}</span>
                        </p>
                        <p class="text-gray-500 text-sm">
                            Date : {{ $video->recorded_at->format('d/m/Y H:i:s') }}
                        </p>
                    </div>
                </div>

                <div class="aspect-w-16 aspect-h-9">
                    <video controls class="w-full h-auto rounded-lg shadow-md">
                        <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                </div>
            </div>
        @empty
            <div class="text-center py-20 text-gray-500">
                <p class="text-lg">Aucune vidéo enregistrée pour le moment.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
