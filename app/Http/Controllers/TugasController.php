<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'pemateri') {
            $tugas = Tugas::whereHas('materi', fn ($query) => $query->where('created_by', Auth::id()))->with('materi')->get();
        } else {
            $tugas = Tugas::with('materi')->get();
        }

        return view('pages.tugas', compact('tugas'));
    }

    public function create()
    {
        $materi = Materi::where('created_by', Auth::id())->get();
        return view('pemateri.tugas.create', compact('materi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'materi_id' => 'required|exists:materi,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
        ]);

        Tugas::create($validated);

        return redirect()->route('pemateri.tugas.index')->with('success', 'Tugas berhasil dibuat.');
    }

    public function submissions(Tugas $tugas)
    {
        $this->authorizeTugas($tugas);
        $submissions = PengumpulanTugas::where('id_tugas', $tugas->id_tugas)->with('siswa')->get();

        return view('pemateri.tugas.submissions', compact('tugas', 'submissions'));
    }

    public function updateSubmissionStatus(Request $request, PengumpulanTugas $submission)
    {
        $request->validate([
            'status' => 'required|in:Belum Selesai,Sudah Selesai,Terlambat',
        ]);

        $submission->update(['status' => $request->status]);

        return back()->with('success', 'Status pengumpulan tugas berhasil diperbarui.');
    }

    public function upload(Tugas $tugas)
    {
       $submission = PengumpulanTugas::where('id_tugas', $tugas->id_tugas)
    ->where('id_user', Auth::id())
    ->first();

        return view('siswa.tugas.upload', compact('tugas', 'submission'));
    }

    public function storeSubmission(Request $request, Tugas $tugas)
    {
        $validated = $request->validate([
            'file_tugas' => 'required|file|mimes:pdf,doc,docx,zip',
            'catatan' => 'nullable|string',
        ]);

        $path = $request->file('file_tugas')->store('tugas', 'public');

        PengumpulanTugas::updateOrCreate(
            [
                'tugas_id' => $tugas->id,
                'siswa_id' => Auth::id(),
            ],
            [
                'file_tugas' => $path,
                'catatan' => $validated['catatan'] ?? null,
                'status' => now()->isAfter($tugas->deadline) ? 'Terlambat' : 'Sudah Selesai',
            ]
        );

        return redirect()->route('siswa.dashboard')->with('success', 'Tugas berhasil diupload.');
    }

public function dashboard()
{
    $tugas = Tugas::with('materi')->get();

    $submissions = PengumpulanTugas::where(
        'id_user',
        Auth::id()
    )->get();

    $tugasCount = $tugas->count();

    $submittedCount = $submissions->count();

    $lateCount = Tugas::where(
        'deadline',
        '<',
        now()
    )
    ->whereNotIn(
        'id_tugas',
        $submissions->pluck('id_tugas')
    )
    ->count();

    $notSubmittedCount =
        $tugasCount -
        $submittedCount -
        $lateCount;

    return view(
        'siswa.beranda',
        compact(
            'tugas',
            'submissions',
            'tugasCount',
            'submittedCount',
            'lateCount',
            'notSubmittedCount'
        )
    );
}

    private function authorizeTugas(Tugas $tugas)
    {
        if (Auth::user()->role !== 'pemateri') {
            abort(403);
        }

        if ($tugas->materi->created_by !== Auth::id()) {
            abort(403);
        }
    }
}
