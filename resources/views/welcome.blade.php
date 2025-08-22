<x-app-layout>
    {{-- Bagian Header Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Arsip') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Tombol untuk ke Halaman Unggah Arsip --}}
                    <a href="{{ route('archives.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md mb-6">
                        + Unggah Arsip Baru
                    </a>
                    
                    {{-- Pesan Sukses --}}
                    @if (session('success'))
                        <div class="mb-4 p-4 text-sm text-green-800 bg-green-100 dark:bg-green-900 dark:text-green-200 rounded-lg" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tabel untuk Menampilkan Daftar Arsip --}}
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Judul Arsip</th>
                                    <th scope="col" class="px-6 py-3">Kategori</th>
                                    <th scope="col" class="px-6 py-3">Pengunggah</th>
                                    <th scope="col" class="px-6 py-3">Tanggal</th>
                                    <th scope="col" class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($archives as $archive)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $archive->title }}
                                    </th>
                                    <td class="px-6 py-4">
                                        {{ $archive->category->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $archive->user->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $archive->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ Storage::url($archive->file_path) }}" target="_blank" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Unduh</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center">Belum ada data arsip.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
