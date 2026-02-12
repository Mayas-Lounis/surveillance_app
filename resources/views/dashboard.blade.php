<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-12 space-y-12 text-white font-sans bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#0f172a] min-h-screen">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-4xl font-extrabold tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">
                📸 Camera Dashboard
            </h1>
            <a href="{{ route('videos') }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-green-400 to-lime-500 hover:from-green-500 hover:to-lime-600 text-gray-900 font-bold px-5 py-2 rounded-xl shadow-lg transition duration-200">
                🎬 Recorded Videos
            </a>
        </div>

        <!-- Formulaire ajout caméra -->
        <div class="bg-[#1e293b] border border-blue-800 rounded-2xl shadow-xl p-8">
            <h2 class="text-2xl font-bold text-cyan-300 mb-6">➕ Add a New Camera</h2>
            <form method="POST" action="{{ route('camera.store') }}" class="grid md:grid-cols-2 gap-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-cyan-100 mb-1">Camera Name</label>
                    <input type="text" name="name" placeholder="e.g., Parking Zone" required
                           class="w-full rounded-md bg-gray-800 border border-cyan-500 focus:ring-cyan-400 focus:border-cyan-400 px-4 py-2 text-white placeholder-cyan-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-cyan-100 mb-1">Stream URL</label>
                    <input type="url" name="url" placeholder="http://..." required
                           class="w-full rounded-md bg-gray-800 border border-cyan-500 focus:ring-cyan-400 focus:border-cyan-400 px-4 py-2 text-white placeholder-cyan-600">
                </div>

                <div class="md:col-span-2 text-right">
                    <button type="submit"
                            class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold px-6 py-2 rounded-lg shadow-lg transition">
                        ➕ Add Camera
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des caméras -->
        <div x-data="cameraList()" class="space-y-6">
            <h2 class="text-2xl font-bold text-cyan-200 mb-4">📷 Your Cameras</h2>

            @if($cameras->isEmpty())
                <div class="bg-gray-800 border border-dashed border-cyan-600 text-cyan-300 text-center py-10 rounded-2xl">
                    <p class="text-lg font-medium">No cameras registered yet.</p>
                    <p class="text-sm mt-1">Use the form above to add one.</p>
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($cameras as $camera)
                        <div class="bg-[#111827] border border-gray-700 rounded-xl shadow-lg p-6 hover:border-cyan-500 transition">
                            <div>
                                <h3 class="text-lg font-bold text-white">{{ $camera->name }}</h3>
                                <p class="text-sm text-gray-400 truncate mt-1">{{ $camera->url }}</p>
                            </div>

                            <div class="mt-4 flex flex-col gap-3 text-sm">
                                <!-- View Live Button -->
                                <a href="{{ route('camera.live', $camera) }}"
                                   class="inline-flex justify-center items-center gap-1 bg-cyan-600 hover:bg-cyan-700 rounded-md px-3 py-1.5 text-white font-semibold transition">
                                    ▶️ View Live
                                </a>

                                <!-- Delete Button -->
                                <button
                                    @click="openDeleteModal({{ $camera->id }})"
                                    class="w-full inline-flex justify-center items-center gap-1 bg-red-600 hover:bg-red-700 rounded-md px-3 py-1.5 text-white font-semibold transition"
                                >
                                    🗑️ Delete
                                </button>

                                <!-- Update Button -->
                                <button
                                    @click="openUpdateModal({{ $camera->id }})"
                                    class="w-full inline-flex justify-center items-center gap-1 bg-lime-600 hover:bg-lime-700 rounded-md px-3 py-1.5 text-white font-semibold transition"
                                >
                                    💾 Update
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Modal Delete -->
            <div
                x-show="showDeleteModal"
                style="display:none"
                class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50"
            >
                <div @click.away="closeDeleteModal()" class="bg-gray-900 rounded-lg p-6 max-w-sm w-full text-white shadow-lg">
                    <h3 class="text-xl font-semibold mb-4">Confirm Deletion</h3>
                    <p>Are you sure you want to delete this camera?</p>
                    <div class="mt-6 flex justify-end gap-4">
                        <button @click="closeDeleteModal()" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Cancel</button>
                        <form :action="`/camera/${currentCamera}`" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 rounded hover:bg-red-700">Confirm</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Update -->
            <div
                x-show="showUpdateModal"
                style="display:none"
                class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50"
            >
                <div @click.away="closeUpdateModal()" class="bg-gray-900 rounded-lg p-6 max-w-md w-full text-white shadow-lg">
                    <h3 class="text-xl font-semibold mb-4">Update Camera</h3>

                    <form :action="`/camera/${currentCamera}`" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block mb-1">Name</label>
                            <input
                                x-model="updateName"
                                type="text" id="name" name="name" required
                                class="w-full rounded-md bg-gray-700 border border-gray-600 px-3 py-2 text-white"
                            />
                        </div>

                        <div>
                            <label for="url" class="block mb-1">URL</label>
                            <input
                                x-model="updateUrl"
                                type="url" id="url" name="url" required
                                class="w-full rounded-md bg-gray-700 border border-gray-600 px-3 py-2 text-white"
                            />
                        </div>

                        <div class="flex justify-end gap-4">
                            <button type="button" @click="closeUpdateModal()" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-lime-600 rounded hover:bg-lime-700">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        function cameraList() {
            return {
                showDeleteModal: false,
                showUpdateModal: false,
                currentCamera: null,
                updateName: '',
                updateUrl: '',
                cameras: @json($cameras),

                openDeleteModal(id) {
                    this.currentCamera = id;
                    this.showDeleteModal = true;
                },

                closeDeleteModal() {
                    this.showDeleteModal = false;
                    this.currentCamera = null;
                },

                openUpdateModal(id) {
                    this.currentCamera = id;
                    let cam = this.cameras.find(c => c.id === id);
                    if(cam) {
                        this.updateName = cam.name;
                        this.updateUrl = cam.url;
                    }
                    this.showUpdateModal = true;
                },

                closeUpdateModal() {
                    this.showUpdateModal = false;
                    this.currentCamera = null;
                    this.updateName = '';
                    this.updateUrl = '';
                },
            }
        }
    </script>
</x-app-layout>
