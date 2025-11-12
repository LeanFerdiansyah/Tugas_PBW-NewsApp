@extends('layouts.main')

@section('container')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-xl p-6">
    <h1 class="text-2xl font-semibold text-center mb-6">Radar Jabodetabek</h1>

    <div class="border p-4 rounded-md mb-6">
        <h2 class="text-xl font-bold">{{ $news->judul }}</h2>
        <p class="text-sm text-gray-500 mb-2">
            Oleh {{ $news->wartawan->nama }}
        </p>
        <p class="text-gray-700">{{ $news->isi }}</p>
    </div>

    <div class="mt-6">
        <h3 class="text-lg font-semibold mb-3">Tulis Komentar</h3>
        <form action="{{ route('komentar.store', $news->id) }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="nama" id="nama" class="w-full border rounded-md p-2">
            </div>

            <div>
                <label for="isi" class="block text-sm font-medium text-gray-700">Komentar</label>
                <textarea name="isi" id="isi" rows="3" class="w-full border rounded-md p-2"></textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Kirim
            </button>
        </form>
    </div>

    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-3">Komentar</h3>
        <table class="w-full border border-gray-300">
            <tbody>
                @forelse ($news->komentar as $komentar)
                    <tr class="border-b">
                        <td class="p-2 font-semibold">{{ $komentar->nama }}</td>
                        <td class="p-2">{{ $komentar->isi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-gray-500 p-3">Belum ada komentar</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
