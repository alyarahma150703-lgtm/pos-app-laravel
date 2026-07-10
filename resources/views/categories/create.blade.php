<x-app-layout>
    <x-slot name="header">Tambah Kategori</x-slot>

    <div class="p-6 text-gray-900 max-w-7xl mx-auto">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div>
                <label>Nama Kategori</label>
                <input type="text" name="name" class="border p-2 w-full rounded mt-1" required>
            </div>
            <button type="submit" class="bg-blue-500 text-white p-2 rounded shadow mt-4">Simpan</button>
        </form>
    </div>
</x-app-layout>