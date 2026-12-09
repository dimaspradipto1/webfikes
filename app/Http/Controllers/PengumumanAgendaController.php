<?php

namespace App\Http\Controllers;

use App\Models\PengumumanAgenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanAgendaController extends Controller
{
    public function index(): View
    {
        PengumumanAgenda::ensureDefaults();

        $pengumumans = PengumumanAgenda::where('tipe', 'pengumuman')
            ->orderBy('urutan')
            ->latest('id')
            ->get();

        $agendas = PengumumanAgenda::where('tipe', 'agenda')
            ->orderBy('urutan')
            ->latest('id')
            ->get();

        return view('pages.pengumuman-agenda.index', compact('pengumumans', 'agendas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:pengumuman,agenda'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal_label' => ['nullable', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['urutan'] = (int) ($validated['urutan'] ?? (PengumumanAgenda::where('tipe', $validated['tipe'])->max('urutan') + 1));
        $validated['is_active'] = $request->boolean('is_active', true);

        PengumumanAgenda::create($validated);

        $label = $validated['tipe'] === 'agenda' ? 'Agenda' : 'Pengumuman';

        return redirect()
            ->route('pengumuman-agenda.index', ['tab' => $validated['tipe']])
            ->with('success', "{$label} berhasil ditambahkan.");
    }

    public function update(Request $request, PengumumanAgenda $pengumumanAgenda): RedirectResponse
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:pengumuman,agenda'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal_label' => ['nullable', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['urutan'] = (int) ($validated['urutan'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        $pengumumanAgenda->update($validated);

        $label = $validated['tipe'] === 'agenda' ? 'Agenda' : 'Pengumuman';

        return redirect()
            ->route('pengumuman-agenda.index', ['tab' => $validated['tipe']])
            ->with('success', "{$label} berhasil diperbarui.");
    }

    public function toggle(PengumumanAgenda $pengumumanAgenda): RedirectResponse
    {
        $pengumumanAgenda->update(['is_active' => ! $pengumumanAgenda->is_active]);

        return redirect()
            ->route('pengumuman-agenda.index', ['tab' => $pengumumanAgenda->tipe])
            ->with('success', 'Status tampilan berhasil diperbarui.');
    }

    public function destroy(PengumumanAgenda $pengumumanAgenda): RedirectResponse
    {
        $tipe = $pengumumanAgenda->tipe;
        $pengumumanAgenda->delete();

        return redirect()
            ->route('pengumuman-agenda.index', ['tab' => $tipe])
            ->with('success', 'Data berhasil dihapus.');
    }
}
