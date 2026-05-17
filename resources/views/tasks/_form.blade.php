<div class="space-y-5">
    <div>
        <label for="title" class="block mb-2 font-medium text-gray-700">
            Judul Tugas
        </label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $task->title ?? '') }}"
            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror"
            placeholder="Contoh: Belajar Laravel"
        >

        @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block mb-2 font-medium text-gray-700">
            Deskripsi
        </label>

        <textarea
            id="description"
            name="description"
            rows="5"
            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
            placeholder="Tambahkan deskripsi tugas, opsional"
        >{{ old('description', $task->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
