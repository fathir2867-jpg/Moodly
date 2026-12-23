@extends('layouts.app')
@section('title', 'Preset Saya')

@section('content')
<div class="container-m pb-5">
    <div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1 class="h3-sans mb-1" style="font-size: 2rem">Preset saya</h1>
            <p class="text-secondary-m mb-0">Gaya edit favorit yang kamu simpan dari mode Manual. Pakai lagi di foto mana pun.</p>
        </div>
        <a href="{{ route('editor') }}" class="btn btn-primary btn-md">Buka editor <x-icon name="arrow-right" :size="18" /></a>
    </div>

    @if ($presets->isEmpty())
        <div class="empty-state">
            <div class="mx-auto mb-3" style="width: 64px; color: var(--m-coral-500)"><x-icon name="bookmark" :size="64" :stroke="1.5" /></div>
            <h2 class="h4-sans">Belum ada preset</h2>
            <p class="text-secondary-m mb-0">Di editor, buka mode Manual lalu klik <b>Simpan preset</b>.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($presets as $preset)
                <div class="col-md-6 col-lg-4">
                    <div class="preset-card">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <form method="POST" action="{{ route('presets.update', $preset) }}" class="flex-grow-1">
                                @csrf @method('PUT')
                                <input name="name" value="{{ $preset->name }}" class="form-control form-control-sm border-0 px-0 h4-sans bg-transparent" aria-label="Nama preset" onchange="this.form.submit()">
                            </form>
                            <form method="POST" action="{{ route('presets.destroy', $preset) }}" data-confirm="Hapus preset {{ $preset->name }}?">
                                @csrf @method('DELETE')
                                <button class="icon-btn borderless" title="Hapus preset"><x-icon name="trash" :size="18" /></button>
                            </form>
                        </div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach ($preset->params as $key => $value)
                                <x-change-tag :name="$sliders[$key]->label ?? $key" :value="($value > 0 ? '+' : '').$value" />
                            @endforeach
                        </div>
                        <div class="caption text-muted-m mt-auto">Disimpan {{ $preset->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
