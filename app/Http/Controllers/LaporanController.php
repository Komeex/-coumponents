<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLaporanRequest;
use App\Http\Requests\UpdateLaporanRequest;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        if (Auth::user()->role == 'admin') {
            $laporans = Laporan::with('kategori', 'user')->get();
            $kategoris = Kategori::all();
            return view('Admin.dashboard', compact('laporans'));
        } else {
            $laporans = Laporan::where('user_id', Auth::id())->get();
            $kategoris = Kategori::all();
            return view('Siswa.Laporan.index', compact('laporans'));
        }
    }

    public function Admindashboard()
    {
        $laporans = Laporan::with('kategori', 'user')->get();
        $kategoris = Kategori::all();
        return view('Admin.dashboard', compact('laporans'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $laporans = Laporan::with('kategori')->get();
        $kategoris = Kategori::all();
        return view('Siswa.Laporan.create', compact('laporans', 'kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLaporanRequest $request)
    {

        $request->validate([
            'kategori_id' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('laporan_fotos', 'public');
        }

        Laporan::create([
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
        ]);

        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil dibuat.');
    }


    public function tanggapi($id)
    {
        $laporan = Laporan::findOrFail($id);

        return view('Admin.Laporan.tanggapi', compact('laporan'));
    }


    public function feedback(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->status = $request->status;
        $laporan->tanggapan = $request->tanggapan;

        if ($request->status == 'ditolak' && !$request->tanggapan) {
            $laporan->tanggapan = 'Laporan ditolak';
        }

        $laporan->save();

        return redirect('admin/dashboard')->with('success', 'Tanggapan berhasil dikirim');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Laporan $laporan)
    {
        $laporan = Laporan::where('id', $laporan->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $kategoris = Kategori::all();
        return view('Siswa.Laporan.edit', compact('laporan', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLaporanRequest $request, Laporan $laporan)
    {
        $request->validate([
            'kategori_id' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $foto = $laporan->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('Laporan_foto', 'public');
        }

        $laporan->update([
            'kategori_id' => $request->kategori_id,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
        ]);

        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laporan $laporan)
    {
        $laporan->delete();

        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
