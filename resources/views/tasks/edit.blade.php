@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">Edit Tugas</h1>
            <p class="text-gray-600">Perbarui data tugas kamu.</p>
        </div>

        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            @include('tasks._form', ['task' => $task])

            <div class="mt-6 flex gap-3">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update
                </button>

                <a href="{{ route('tasks.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
