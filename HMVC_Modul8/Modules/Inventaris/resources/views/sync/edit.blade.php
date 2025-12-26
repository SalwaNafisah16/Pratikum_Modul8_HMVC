<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('sync.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Nama Barang</label>
                        <input type="text" name="nama_barang"
                               value="{{ $barang->nama_barang }}"
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Kode Barang</label>
                        <input type="text" name="kode_barang"
                               value="{{ $barang->kode_barang }}"
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Kategori</label>
                        <input type="text" name="kategori"
                               value="{{ $barang->kategori }}"
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-bold mb-1">Stok</label>
                            <input type="number" name="stok"
                                   value="{{ $barang->stok }}"
                                   class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Harga (Rp)</label>
                            <input type="number" name="harga"
                                   value="{{ $barang->harga }}"
                                   class="w-full border rounded px-3 py-2" required>
                        </div>
                    </div>

                    <div class="flex justify-between">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded">
                            Update Data
                        </button>

                        <a href="{{ route('sync.index') }}"
                           class="text-gray-600 hover:text-gray-800">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
