<?php

namespace App\Http\Controllers;

use App\DataTables\ContactDataTable;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ContactController extends Controller
{
    private function ensureJamLayananColumn(): void
    {
        try {
            if (Schema::hasTable('contacts') && ! Schema::hasColumn('contacts', 'jam_layanan')) {
                Schema::table('contacts', function (Blueprint $table) {
                    $table->text('jam_layanan')->nullable()->after('alamat');
                });
            }
        } catch (\Throwable $e) {
            // ignore if DB user lacks ALTER privilege
        }
    }

    public function index(): View
    {
        $this->ensureJamLayananColumn();

        $contact = Contact::latest('id')->first();

        if (! $contact) {
            $contact = Contact::create([
                'no_wa' => '0812-3456-7890',
                'email' => 'fikes@uis.ac.id',
                'alamat' => 'Lubuk Baja Kota, Kec. Lubuk Baja, Kota Batam, Kepulauan Riau',
                'jam_layanan' => "Senin - Jumat: 08.00 - 16.00 WIB\nSabtu: 08.00 - 13.00 WIB",
            ]);
        }

        return view('pages.contact.edit', compact('contact'));
    }

    public function create(): View
    {
        return view('pages.contact.create');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Contact::create([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'map' => $request->map,
            'no_wa' => $request->no_wa,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'jam_layanan' => $request->jam_layanan,
        ]);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Contact $contact): View
    {
        return view('pages.contact.edit', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        $this->ensureJamLayananColumn();

        $payload = [
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'map' => $request->map,
            'no_wa' => $request->no_wa,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ];

        if (Schema::hasColumn('contacts', 'jam_layanan')) {
            $payload['jam_layanan'] = $request->jam_layanan;
        }

        $contact->update($payload);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Pengaturan Kontak berhasil diperbarui.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()
            ->route('contact.index')
            ->with('success', 'Kontak berhasil dihapus.');
    }
}
