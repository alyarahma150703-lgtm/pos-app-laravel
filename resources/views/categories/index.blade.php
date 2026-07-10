<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roti & Rasa - Category Management</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="text-gray-700 antialiased bg-[#f6f2fc]">

    <div class="max-w-[1600px] mx-auto px-6 pb-12 mt-6">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Roti & Rasa - Category Management</h1>
            <a href="/categories/create" class="bg-[#ebdfff] hover:bg-[#dfcfff] text-[#5b21b6] font-bold py-2.5 px-5 rounded-xl text-xs tracking-wide transition duration-200 shadow-sm">
                + Create Category
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            
            @forelse($categories as $category)
                <div class="border border-purple-100/70 rounded-2xl p-6 bg-white hover:border-purple-300 transition shadow-sm flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">
                            {{ $category->name }}
                        </h4>
                        <p class="text-xs text-purple-600 font-semibold mb-2">
                            Status: {{ $category->status ?? 'Active' }}
                        </p>
                        <p class="text-[11px] text-gray-400 mb-4 line-clamp-2">
                            {{ $category->description ?? 'No description available.' }}
                        </p>
                    </div>
                    
                    <div class="flex gap-2 mt-auto pt-2">
                        <a href="/categories/{{ $category->id }}/edit" class="w-full text-center py-2 bg-[#ebdfff] hover:bg-[#dfcfff] text-[#5b21b6] rounded-xl text-xs font-bold transition">
                            Edit
                        </a>
                        <form action="/categories/{{ $category->id }}" method="POST" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 bg-white hover:bg-red-50 text-red-500 rounded-xl text-xs font-bold border border-red-200 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-purple-100 shadow-sm text-gray-400">
                    Belum ada data kategori. Silakan klik tombol "+ Create Category" di atas!
                </div>
            @endforelse

        </div>
    </div>

</body>
</html>