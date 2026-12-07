<?php

namespace Modules\Laporan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Laporan\Http\Requests\LaporanRequest;
use Modules\Laporan\Models\Laporan;
use Modules\Sensor\Models\Sensor;

class LaporanController extends Controller
{
    // halaman utama laporan (view Blade, datanya diambil lewat AJAX)
    public function index()
    {
        $sensors = Sensor::orderBy('nama_sensor')->get();

        return view('laporan::index', compact('sensors'));
    }

    // data laporan dalam format JSON
    public function data()
    {
        $user = auth()->user();

        $laporans = Laporan::with(['sensor:id,nama_sensor', 'user:id,name'])
            ->when($user->role !== 'admin', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        return response()->json(['data' => $laporans]);
    }

    public function store(LaporanRequest $request)
    {
        $data = [
            'user_id'           => auth()->id(),
            'sensor_id'         => $request->sensor_id,
            'deskripsi_laporan' => $request->deskripsi_laporan,
        ];

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $data['nama_file'] = $file->getClientOriginalName();
            $data['file_bukti'] = $file->store('bukti', 'public');
        }

        $laporan = Laporan::create($data);

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data'    => $laporan,
        ], 201);
    }

    public function update(LaporanRequest $request, Laporan $laporan)
    {
        // petani hanya boleh mengubah laporan miliknya sendiri
        abort_if($laporan->user_id !== auth()->id(), 403, 'Anda tidak boleh mengubah laporan ini.');

        $laporan->sensor_id = $request->sensor_id;
        $laporan->deskripsi_laporan = $request->deskripsi_laporan;

        if ($request->hasFile('file_bukti')) {
            // hapus file lama kalau ada
            if ($laporan->file_bukti) {
                Storage::disk('public')->delete($laporan->file_bukti);
            }

            $file = $request->file('file_bukti');
            $laporan->nama_file = $file->getClientOriginalName();
            $laporan->file_bukti = $file->store('bukti', 'public');
        }

        $laporan->save();

        return response()->json([
            'message' => 'Laporan berhasil diubah.',
            'data'    => $laporan,
        ]);
    }

    public function destroy(Laporan $laporan)
    {
        $user = auth()->user();

        // admin boleh hapus semua, petani hanya miliknya
        abort_if(
            $user->role !== 'admin' && $laporan->user_id !== $user->id,
            403,
            'Anda tidak boleh menghapus laporan ini.'
        );

        if ($laporan->file_bukti) {
            Storage::disk('public')->delete($laporan->file_bukti);
        }

        $laporan->delete();

        return response()->json(['message' => 'Laporan berhasil dihapus.']);
    }
}