@extends('layouts.app')

@section('content')
@php
    $oldNote = old('note', '');
    $method = old('method', 'Simpan');
@endphp

<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.index') }}" class="text-slate-500 hover:text-slate-700">Target Tabungan</a>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-500 hover:text-slate-700">Detail Target Tabungan</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Tambah Tabungan</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-700 hover:text-slate-900">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Tambah Tabungan</h1>
    </div>
</div>

<form method="POST" action="{{ route('saving_goals.deposits.store', $goal) }}">
    @csrf

    <input type="hidden" name="method" id="methodInput" value="{{ $method }}">

    <div class="max-w-4xl">
        <div class="bg-[#F3F4F6] border border-slate-300 rounded-[28px] shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-[180px] h-[90px] rounded-2xl overflow-hidden bg-slate-200">
                        @if($goal->image_path)
                            <img src="{{ asset('storage/'.$goal->image_path) }}" class="w-full h-full object-cover" alt="">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                <i class="ph ph-image text-3xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="text-lg font-bold text-slate-900">{{ $goal->title }}</div>
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <div class="text-xl font-bold text-slate-900">Simpan</div>

                    <div class="text-slate-400 font-medium">Transfer</div>

                    <div class="ml-auto flex gap-2">
                        <button type="button" data-method="Simpan" id="btnSimpan"
                                class="px-4 py-2 rounded-full border border-slate-300 text-sm font-semibold">
                            Simpan
                        </button>
                        <button type="button" data-method="Transfer" id="btnTransfer"
                                class="px-4 py-2 rounded-full border border-slate-300 text-sm font-semibold">
                            Transfer
                        </button>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    {{-- Nominal --}}
                    <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                        <div class="flex items-center gap-3">
                            <i class="ph ph-hand-coins text-2xl"></i>
                            <div class="font-semibold text-slate-900">Nominal</div>
                        </div>
                        <input name="amount" type="number" min="1" value="{{ old('amount') }}"
                               placeholder="Masukkan Nominal"
                               class="bg-transparent text-right outline-none placeholder:text-slate-400 w-1/2">
                    </div>

                    {{-- Akun (biar nyambung akun keuangan) --}}
                    <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                        <div class="flex items-center gap-3">
                            <i class="ph ph-wallet text-2xl"></i>
                            <div class="font-semibold text-slate-900">Akun Keuangan</div>
                        </div>
                        <select name="account_id" class="bg-transparent outline-none text-right">
                            <option value="">(Opsional)</option>
                            @foreach($accounts as $a)
                                <option value="{{ $a->id }}" @selected((string)old('account_id')===(string)$a->id)>
                                    {{ $a->name }} (Rp{{ number_format((float)$a->balance,0,',','.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Waktu menabung --}}
                    <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                        <div class="flex items-center gap-3">
                            <i class="ph ph-calendar-blank text-2xl"></i>
                            <div>
                                <div class="font-semibold text-slate-900">Waktu Menabung</div>
                                <div class="text-xs text-slate-500">{{ old('date') ?: 'dd/mm/yyyy' }}</div>
                            </div>
                        </div>
                        <input name="date" type="date" value="{{ old('date', now()->format('Y-m-d')) }}"
                               class="bg-transparent outline-none text-right">
                    </div>

                    {{-- Catatan --}}
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold text-slate-900">Catatan</div>
                        <div class="mt-3">
                            <textarea name="note" id="note"
                                      maxlength="30"
                                      placeholder="Tambah catatan tabungan"
                                      class="w-full min-h-[160px] rounded-2xl border border-slate-300 bg-transparent p-4 outline-none">{{ $oldNote }}</textarea>
                            <div class="text-right text-sm text-slate-700 mt-1">
                                <span id="noteCount">{{ strlen($oldNote) }}</span>/30
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <button class="mt-6 w-full h-[64px] rounded-2xl bg-emerald-700 text-white font-extrabold text-xl shadow hover:bg-emerald-800">
            Save
        </button>
    </div>
</form>

@push('scripts')
<script>
  const note = document.getElementById('note');
  const noteCount = document.getElementById('noteCount');
  if (note && noteCount) {
    const sync = () => noteCount.textContent = note.value.length;
    note.addEventListener('input', sync);
    sync();
  }

  const btnSimpan = document.getElementById('btnSimpan');
  const btnTransfer = document.getElementById('btnTransfer');
  const methodInput = document.getElementById('methodInput');

  function setActive(method){
    methodInput.value = method;
    const active = "bg-emerald-700 text-white border-emerald-700";
    const inactive = "bg-transparent text-slate-700 border-slate-300";
    if(method === "Simpan"){
      btnSimpan.className = "px-4 py-2 rounded-full border text-sm font-semibold " + active;
      btnTransfer.className = "px-4 py-2 rounded-full border text-sm font-semibold " + inactive;
    } else {
      btnTransfer.className = "px-4 py-2 rounded-full border text-sm font-semibold " + active;
      btnSimpan.className = "px-4 py-2 rounded-full border text-sm font-semibold " + inactive;
    }
  }
  btnSimpan?.addEventListener('click', ()=>setActive('Simpan'));
  btnTransfer?.addEventListener('click', ()=>setActive('Transfer'));
  setActive(methodInput.value || 'Simpan');
</script>
@endpush
@endsection
