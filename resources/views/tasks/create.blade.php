@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">Tambah Tugas</h1>
            <p class="text-gray-600">Tambahkan tugas baru ke daftar kamu.</p>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            @include('tasks._form')

            <div class="mt-6 flex gap-3">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>

                <a href="{{ route('tasks.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
