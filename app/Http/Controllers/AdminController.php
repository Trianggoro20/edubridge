<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.beranda', [
            'userCount' => User::where('role', 'siswa')->count(),
            'pemateriCount' => User::where('role', 'pemateri')->count(),
            'materiCount' => Materi::count(),
            'tugasCount' => Tugas::count(),
        ]);
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,pemateri,siswa',
            'referral_code' => 'nullable|string|max:191',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role' => 'required|in:admin,pemateri,siswa',
            'referral_code' => 'nullable|string|max:191',
        ]);

        $user->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus.');
    }

    public function destroyMateri(Materi $materi)
    {
        $materi->delete();

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil dihapus.');
    }

    public function materiIndex()
    {
        $materi = Materi::with('creator')->orderBy('created_at', 'desc')->get();

        return view('admin.materi.index', compact('materi'));
    }

    public function tugasIndex()
    {
        $tugas = Tugas::with('materi')->orderBy('created_at', 'desc')->get();

        return view('admin.tugas.index', compact('tugas'));
    }

    public function destroyTugas(Tugas $tugas)
    {
        $tugas->delete();

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function kuisIndex()
    {
        return view('admin.kuis.index');
    }

    public function createMateri()
{
    return view('pemateri.materi.create');
}

public function storeMateri(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'youtube_link' => 'nullable|url',
        'file_modul' => 'nullable|file|mimes:pdf|max:2048',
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
        ->route('admin.materi.index')
        ->with('success', 'Materi berhasil ditambahkan');
}

public function createTugas()
{
    $materi = Materi::all();

    return view(
        'pemateri.tugas.create',
        compact('materi')
    );
}

public function storeTugas(Request $request)
{
    $validated = $request->validate([
        'id_materi' => 'required',
        'judul_tugas' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'deadline' => 'required|date',
        'file_tugas' => 'nullable|file|max:2048',
    ]);

    if ($request->hasFile('file_tugas')) {
        $validated['file_tugas'] =
            $request->file('file_tugas')
            ->store('tugas', 'public');
    }

    $validated['id_user'] = Auth::id();

    Tugas::create($validated);

    return redirect()
        ->route('admin.tugas.index')
        ->with('success', 'Tugas berhasil ditambahkan');
}
}
