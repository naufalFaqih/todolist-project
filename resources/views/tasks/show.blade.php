@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow">
        <div class="flex justify-between items-start gap-4">
            <div>
                <h1 class="text-2xl font-bold {{ $task->is_completed ? 'line-through text-gray-400' : '' }}">
                    {{ $task->title }}
                </h1>

                <div class="mt-3">
                    @if ($task->is_completed)
                        <span class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-full">
                            Selesai
                        </span>
                    @else
                        <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full">
                            Belum selesai
                        </span>
                    @endif
                </div>
            </div>

            <a href="{{ route('tasks.edit', $task) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Edit
            </a>
        </div>

        <div class="mt-6">
            <h2 class="font-semibold mb-2">Deskripsi</h2>
            <p class="text-gray-700 leading-relaxed">
                {{ $task->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>

        <div class="mt-6 border-t pt-4 text-sm text-gray-500 space-y-1">
            <p>Dibuat pada: {{ $task->created_at->format('d M Y H:i') }}</p>
            <p>Diperbarui pada: {{ $task->updated_at->format('d M Y H:i') }}</p>
        </div>

        <div class="mt-6 flex gap-3">
            <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit"
                        class="px-4 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200">
                    {{ $task->is_completed ? 'Tandai Belum Selesai' : 'Tandai Selesai' }}
                </button>
            </form>

            <a href="{{ route('tasks.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                Kembali
            </a>
        </div>
    </div>
@endsection
