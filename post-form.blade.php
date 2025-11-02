<div class="max-w-2xl mx-auto p-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6">Buat Post Baru</h2>
        
        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif
        
        <form wire:submit.prevent="save">
            <!-- Title Input -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">
                    Judul Post
                </label>
                <input 
                    type="text" 
                    id="title"
                    wire:model="title"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan judul post..."
                >
                @error('title') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
            </div>
            
            <!-- Slug Input (Auto-generated) -->
            <div class="mb-4">
                <label for="slug" class="block text-gray-700 font-semibold mb-2">
                    Slug (Otomatis dari Judul)
                </label>
                <input 
                    type="text" 
                    id="slug"
                    wire:model="slug"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="slug-otomatis-akan-muncul-disini"
                >
                @error('slug') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
                <p class="text-sm text-gray-500 mt-1">
                    Slug akan dibuat otomatis dari judul. Anda bisa mengeditnya jika perlu.
                </p>
            </div>
            
            <!-- Content Input -->
            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-semibold mb-2">
                    Konten
                </label>
                <textarea 
                    id="content"
                    wire:model="content"
                    rows="6"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Tulis konten post..."
                ></textarea>
                @error('content') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
            </div>
            
            <!-- Submit Button -->
            <div class="flex justify-end">
                <button 
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg transition duration-200"
                >
                    Simpan Post
                </button>
            </div>
        </form>
    </div>
</div>
