<?php

namespace App\Http\Controllers;

use App\Models\Preset;
use App\Models\Slider;
use App\Services\EditorConfig;
use Illuminate\Http\Request;

class PresetController extends Controller
{
    public function index(Request $request)
    {
        return view('presets.index', [
            'presets' => $request->user()->presets()->latest()->get(),
            'sliders' => Slider::orderBy('sort_order')->get()->keyBy('key'),
        ]);
    }

    /** Simpan gaya edit sebagai preset (dipanggil dari editor via fetch). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'params' => ['required', 'json'],
        ], [], ['name' => 'nama preset']);

        $params = EditorConfig::sanitizeParams($data['params']);
        if (! $params) {
            return response()->json(['message' => 'Geser minimal satu slider sebelum menyimpan preset.'], 422);
        }

        $preset = $request->user()->presets()->create(['name' => $data['name'], 'params' => $params]);

        return response()->json([
            'message' => "Preset \"{$preset->name}\" tersimpan.",
            'preset' => $preset->only(['id', 'name', 'params']),
        ], 201);
    }

    public function update(Request $request, Preset $preset)
    {
        $this->authorize('delete', $preset);
        $preset->update($request->validate(['name' => ['required', 'string', 'max:60']], [], ['name' => 'nama preset']));

        return back()->with('success', 'Nama preset diperbarui.');
    }

    public function destroy(Preset $preset)
    {
        $this->authorize('delete', $preset);
        $preset->delete();

        return back()->with('success', 'Preset dihapus.');
    }
}
