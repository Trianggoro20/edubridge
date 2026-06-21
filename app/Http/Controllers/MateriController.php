<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'pemateri') {
            $materi = Materi::where('id_user', Auth::id())->get();
        } else {
            $materi = Materi::with('creator')->get();
        }

        return view('pages.materi', compact('materi'));
    }



    public function create()
    {
        return view('pemateri.materi.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'youtube_link' => 'nullable|url',
        'file_modul' => 'nullable|mimes:pdf|max:10240',
    ]);

    if ($request->hasFile('file_modul')) {

        $validated['file_modul'] =
            $request->file('file_modul')
                    ->store('modul', 'public');
    }

    $validated['id_user'] = Auth::id();
    $validated['id_matpel'] = 1;

    Materi::create($validated);

    return redirect()
        ->route('pemateri.materi.index')
        ->with('success', 'Materi berhasil dibuat.');
}

public function show($id)
{
    $materi = Materi::findOrFail($id);

    return view('pages.detail_materi', compact('materi'));
}

    public function edit(Materi $materi)
    {
        $this->authorizeMateri($materi);
        return view('pemateri.materi.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $this->authorizeMateri($materi);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'youtube_link' => 'nullable|url',
        ]);

        $materi->update($validated);

        return redirect()->route('pemateri.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $this->authorizeMateri($materi);
        $materi->delete();

        return redirect()->route('pemateri.materi.index')->with('success', 'Materi berhasil dihapus.');
    }

    public function dashboard()
{
    $materi = Materi::where('id_user', Auth::id())->get();

    $materiCount = $materi->count();

    $tugasCount = Tugas::whereIn(
        'id_materi',
        $materi->pluck('id_materi')
    )->count();

    $submissionCount = 0;

    return view(
        'pemateri.beranda',
        compact(
            'materi',
            'materiCount',
            'tugasCount',
            'submissionCount'
        )
    );
}

    private function authorizeMateri(Materi $materi)
    {
        if (Auth::id() !== $materi->id_user) {
            abort(403);
        }
    }
}
