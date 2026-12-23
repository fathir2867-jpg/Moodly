/**
 * FITUR ANGGOTA 3 — Mode Manual (Lapisan 3)
 * ------------------------------------------------------------------
 * 11 slider bernama ramah, dikelompokkan Cahaya / Warna / Efek.
 * Grup Efek tertutup di awal (progressive disclosure). Pengguna bisa
 * memakai dan menyimpan preset pribadi.
 * Tampilan panel: resources/views/editor/panels/manual.blade.php
 */
import { $, ICON, clone, esc, toast } from '../editor';

const GROUPS = { cahaya: 'Cahaya', warna: 'Warna', efek: 'Efek' };

export default function registerManual(ed) {
    if (!$('#panel-manual')) return;
    const { config, routes } = ed;

    function buildGroups() {
        const box = $('#manual-groups');
        box.innerHTML = '';
        for (const [g, label] of Object.entries(GROUPS)) {
            const list = ed.sliders.filter((s) => s.group === g);
            const collapsed = g === 'efek';
            const sec = document.createElement('div');
            sec.className = 'ed-group';
            sec.innerHTML = `<button type="button" class="ed-group-head" aria-expanded="${!collapsed}">${label} ${ICON.chevron}</button>
                <div class="ed-group-summary" ${collapsed ? '' : 'hidden'}>${list.map((s) => esc(s.label)).join(', ')}</div>
                <div class="ed-group-body" ${collapsed ? 'hidden' : ''}></div>`;
            const body = $('.ed-group-body', sec);
            list.forEach((s) => body.appendChild(ed.sliderEl(s, ed.state.params[s.key] || 0)));
            $('.ed-group-head', sec).addEventListener('click', (e) => {
                const open = e.currentTarget.getAttribute('aria-expanded') !== 'true';
                e.currentTarget.setAttribute('aria-expanded', open);
                body.hidden = !open;
                $('.ed-group-summary', sec).hidden = open;
            });
            box.appendChild(sec);
        }
        buildPresetSelect();
    }

    function buildPresetSelect() {
        const sel = $('#manual-preset');
        sel.hidden = !config.presets.length;
        sel.innerHTML = '<option value="">Pakai preset saya…</option>'
            + config.presets.map((p) => `<option value="${p.id}">${esc(p.name)}</option>`).join('');
    }

    ed.registerMode('manual', {
        enter() { /* mulai dari nilai yang sedang dipakai (hasil otomatis/mood jadi titik awal) */ },
    });
    ed.on('loaded', buildGroups);

    $('#manual-preset').addEventListener('change', (e) => {
        const p = config.presets.find((x) => String(x.id) === e.target.value);
        if (!p) return;
        ed.state.mode = 'manual';
        ed.state.params = clone(p.params);
        ed.syncUI();
        ed.scheduleRender();
        ed.commit();
        e.target.value = '';
        toast('success', `Preset "${p.name}" dipakai`);
    });

    $('#manual-save-preset').addEventListener('click', async () => {
        if (!ed.boot.auth) return ed.requireLogin();
        if (!routes.preset) return toast('info', 'Fitur preset belum tersedia');
        if (!Object.keys(ed.state.params).length) return toast('info', 'Geser minimal satu slider dulu');
        const { value: name } = await window.mSwal.fire({
            title: 'Simpan sebagai preset',
            input: 'text',
            inputPlaceholder: 'mis. Sore hangat',
            inputAttributes: { maxlength: 60 },
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            inputValidator: (v) => (!v?.trim() ? 'Beri nama preset dulu' : undefined),
        });
        if (!name) return;
        const fd = new FormData();
        fd.append('name', name.trim());
        fd.append('params', JSON.stringify(ed.state.params));
        const res = await ed.post(routes.preset, fd);
        if (res) {
            config.presets.unshift(res.preset);
            buildPresetSelect();
            toast('success', res.message);
        }
    });
}
