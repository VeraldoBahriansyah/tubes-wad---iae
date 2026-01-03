@extends('layouts.app')

@section('content')
@php
    $oldNote = old('note', $goal->note ?? '');
@endphp

<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.index') }}" class="text-slate-500 hover:text-slate-700">Target Tabungan</a>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-500 hover:text-slate-700">Detail Target Tabungan</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Edit Target</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-700 hover:text-slate-900">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Edit Target</h1>
    </div>
</div>

<div class="max-w-4xl">
    <div class="bg-[#F3F4F6] border border-slate-300 rounded-[28px] shadow-sm overflow-hidden">
        <div class="p-6 flex items-start justify-between">
            <div class="flex items-baseline gap-2">
                <div class="text-4xl font-extrabold text-slate-900">Target</div>
                <div class="text-lg text-slate-400 font-medium">Tabungan Bebas</div>
            </div>

            <div class="flex items-center gap-4">
                {{-- delete --}}
                <form method="POST" action="{{ route('saving_goals.destroy', $goal) }}"
                      onsubmit="return confirm('Hapus target ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-700">
                        <i class="ph ph-trash text-2xl"></i>
                    </button>
                </form>

                {{-- save via submit di form bawah --}}
            </div>
        </div>

        <form method="POST" action="{{ route('saving_goals.update', $goal) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="border-t border-slate-300 p-6 space-y-4">
                {{-- Nama --}}
                <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                    <div class="flex items-center gap-3">
                        <i class="ph ph-target text-2xl"></i>
                        <div class="font-semibold text-slate-900">Nama Target</div>
                    </div>
                    <input name="title" value="{{ old('title', $goal->title) }}"
                           placeholder="Nama Target"
                           class="bg-transparent text-right outline-none placeholder:text-slate-400 w-1/2">
                </div>

                {{-- Foto --}}
                <div class="text-sm text-slate-500">Tambah Foto</div>
                <label class="block border border-slate-300 rounded-2xl h-[56px] bg-transparent cursor-pointer overflow-hidden">
                    <input type="file" name="image" class="hidden" accept="image/*">
                    <div class="h-full flex items-center justify-center text-slate-500">
                        <i class="ph ph-plus text-xl"></i>
                    </div>
                </label>

                {{-- Catatan --}}
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-slate-900">Catatan</div>
                    <div class="mt-3">
                        <textarea name="note" id="note"
                                  maxlength="30"
                                  placeholder="Tambah catatan target"
                                  class="w-full min-h-[160px] rounded-2xl border border-slate-300 bg-transparent p-4 outline-none">{{ $oldNote }}</textarea>
                        <div class="text-right text-sm text-slate-700 mt-1">
                            <span id="noteCount">{{ strlen($oldNote) }}</span>/30
                        </div>
                    </div>
                </div>

                <button class="mt-4 w-full h-[64px] rounded-2xl bg-emerald-700 text-white font-extrabold text-xl shadow hover:bg-emerald-800 flex items-center justify-center gap-2">
                    <i class="ph ph-check text-2xl"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
  const note = document.getElementById('note');
  const noteCount = document.getElementById('noteCount');
  if (note && noteCount) {
    const sync = () => noteCount.textContent = note.value.length;
    note.addEventListener('input', sync);
    sync();
  }
</script>
@endpush
@endsection
