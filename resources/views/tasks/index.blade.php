@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Daftar Tugas</h1>
            <p class="text-gray-600">Kelola tugas harian kamu di sini.</p>
        </div>
    </div>

    @if ($tasks->isEmpty())
        <div class="bg-white p-8 rounded-xl shadow text-center">
            <h2 class="text-xl font-semibold mb-2">Belum ada tugas</h2>
            <p class="text-gray-600 mb-4">
                Mulai tambahkan tugas pertama kamu.
            </p>
            <a href="{{ route('tasks.create') }}"
               class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Tugas
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($tasks as $task)
                <div class="bg-white p-5 rounded-xl shadow flex justify-between items-start gap-4">
                    <div>
                        <h2 class="text-lg font-semibold {{ $task->is_completed ? 'line-through text-gray-400' : '' }}">
                            {{ $task->title }}
                        </h2>

                        <p class="mt-1 text-gray-600">
                            {{ $task->description ?: 'Tidak ada deskripsi.' }}
                        </p>

                        <div class="mt-3 flex items-center gap-2">
                            @if ($task->is_completed)
                                <span class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-full">
                                    Selesai
                                </span>
                            @else
                                <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full">
                                    Belum selesai
                                </span>
                            @endif

                            <span class="text-sm text-gray-400">
                                Dibuat: {{ $task->created_at->format('d M Y H:i') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 shrink-0">
                        <a href="{{ route('tasks.show', $task) }}"
                           class="px-3 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-center">
                            Detail
                        </a>

                        <a href="{{ route('tasks.edit', $task) }}"
                           class="px-3 py-2 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-center">
                            Edit
                        </a>

                        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="w-full px-3 py-2 text-sm bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200">
                                {{ $task->is_completed ? 'Batalkan' : 'Selesai' }}
                            </button>
                        </form>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="w-full px-3 py-2 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
