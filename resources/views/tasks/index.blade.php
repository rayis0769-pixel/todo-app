<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Tugas Saya') }}
            </h2>
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Tugas
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 p-6">
                @if ($tasks->isEmpty())
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <h3 class="mt-3 text-sm font-semibold text-gray-900">Belum ada tugas</h3>
                        <p class="mt-1 text-sm text-gray-500">Mulai catat tugas pertamamu agar lebih teratur.</p>
                        <div class="mt-5">
                            <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm transition">
                                + Buat Tugas Pertama
                            </a>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($tasks as $task)
                            @php
                                $isOverdue = $task->due_date && !$task->is_completed && \Carbon\Carbon::parse($task->due_date)->isPast() && !\Carbon\Carbon::parse($task->due_date)->isToday();
                            @endphp

                            <div class="group border rounded-xl p-4 flex items-start justify-between gap-4 transition hover:shadow-sm {{ $task->is_completed ? 'bg-gray-50/80 border-gray-200' : 'bg-white border-gray-200 hover:border-indigo-200' }}">
                                <div class="flex items-start gap-3.5">
                                    <!-- Tombol Centang Cepat -->
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="mt-0.5">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition {{ $task->is_completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-300 hover:border-indigo-500 text-transparent' }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    </form>

                                    <div>
                                        <h3 class="font-semibold text-base {{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                            {{ $task->title }}
                                        </h3>
                                        @if ($task->description)
                                            <p class="text-sm mt-1 {{ $task->is_completed ? 'text-gray-400' : 'text-gray-600' }}">
                                                {{ $task->description }}
                                            </p>
                                        @endif

                                        <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs">
                                            <!-- Badge Status -->
                                            <span class="px-2.5 py-0.5 rounded-full font-medium {{ $task->is_completed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $task->is_completed ? 'Selesai' : 'Belum Selesai' }}
                                            </span>

                                            <!-- Badge Deadline -->
                                            @if ($task->due_date)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-medium {{ $isOverdue ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
                                                    @if ($isOverdue)
                                                        (Terlewat)
                                                    @endif
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol Aksi -->
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ route('tasks.edit', $task) }}" title="Edit"
                                        class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
