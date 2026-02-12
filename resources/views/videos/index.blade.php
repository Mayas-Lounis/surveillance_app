<x-app-layout>
    <div class="p-8 max-w-6xl mx-auto space-y-10 bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#0f172a] text-white min-h-screen">

        <!-- Titre -->
        <h2 class="text-4xl font-extrabold tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-500 to-cyan-400 flex items-center gap-2">
            📼 <span>Recorded Videos</span>
        </h2>

        <!-- Liste des vidéos -->
        @forelse($videos as $video)
            <div class="bg-[#111827] border border-cyan-700 hover:border-cyan-400 rounded-2xl shadow-lg transition-all duration-200 p-6 space-y-4">

                <!-- Infos -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                    <div>
                        <p class="text-cyan-300 font-bold">
                            Camera : <span class="text-white">{{ $video->camera->name }}</span>
                        </p>
                        <p class="text-gray-400 text-sm">
                            Date : {{ $video->recorded_at->format('d/m/Y H:i:s') }}
                        </p>
                    </div>
                    <div class="mt-4 md:mt-0 flex items-center gap-4">
                        <!-- Bouton Télécharger -->
                        <a href="{{ asset('storage/' . $video->file_path) }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-lime-600 hover:bg-lime-700 rounded font-semibold transition text-black"
                           download
                           role="button"
                        >
                            📥 Download
                        </a>

                        <!-- Bouton supprimer qui ouvre le modal -->
                        <button 
                            onclick="openDeleteModal({{ $video->id }})"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 rounded font-semibold transition text-white"
                            type="button"
                        >
                            🗑 Delete
                        </button>
                    </div>
                </div>

                <!-- Vidéo -->
                <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden shadow-md border border-gray-700">
                    <video controls class="w-full h-full bg-black">
                        <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
                        Your browser does't support video playblack.
                    </video>
                </div>
            </div>
        @empty
            <!-- Aucun résultat -->
            <div class="text-center py-24 border border-dashed border-gray-700 rounded-2xl bg-gray-800 text-cyan-200">
                <p class="text-xl font-semibold">No videos recorded yet.</p>
                <p class="text-sm mt-2 text-gray-400">Videos will appear here after recording.</p>
            </div>
        @endforelse

    </div>

    <!-- Modal suppression -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden">
        <div class="bg-[#1e293b] rounded-lg max-w-md w-full p-6 text-white shadow-lg">
            <h3 class="text-xl font-bold mb-4">Confirm Deletion</h3>
            <p class="mb-6">Are you sure you want to delete this video?</p>

            <div class="flex justify-end gap-4">
                <button 
                    onclick="closeDeleteModal()" 
                    class="px-4 py-2 rounded bg-gray-600 hover:bg-gray-700 transition"
                    type="button"
                >
                    Cancel
                </button>

                <!-- Formulaire de suppression dynamique -->
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit"
                        class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 transition"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Script pour gérer l'ouverture/fermeture du modal et modification action du formulaire -->
    <script>
        function openDeleteModal(videoId) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            form.action = `/videos/${videoId}`;
            modal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Fermer modal si on clique en dehors du contenu
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        });
    </script>

</x-app-layout>
