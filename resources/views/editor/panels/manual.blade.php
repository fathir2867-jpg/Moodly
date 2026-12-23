{{-- FITUR ANGGOTA 3 — Panel Manual. Logika JS: resources/js/editor/modes/manual.js --}}
<div class="ed-pane-scroll" id="manual-scroll">
    <div class="overline">Lapisan 3</div>
    <h2 class="h3-sans mb-1">Atur detail</h2>
    <p class="body-s text-secondary-m">Geser sesukamu. Klik dua kali angka untuk reset satu slider, semuanya bisa di-undo.</p>
    <select class="form-select form-select-sm mb-2" id="manual-preset" hidden aria-label="Pakai preset">
        <option value="">Pakai preset saya…</option>
    </select>
    <div id="manual-groups"></div>
</div>
<div class="ed-pane-foot">
    <button type="button" class="btn btn-secondary-m btn-md" data-action="natural">Reset semua <x-icon name="reset" :size="18" /></button>
    <button type="button" class="btn btn-primary btn-md flex-grow-1" id="manual-save-preset">Simpan preset <x-icon name="check" :size="18" /></button>
</div>
