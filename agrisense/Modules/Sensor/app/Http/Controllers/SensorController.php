<?php

namespace Modules\Sensor\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Sensor\Http\Requests\SensorRequest;
use Modules\Sensor\Models\Sensor;

class SensorController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('q');

        $sensors = Sensor::query()
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_sensor', 'like', "%{$keyword}%")
                      ->orWhere('jenis_sensor', 'like', "%{$keyword}%")
                      ->orWhere('lokasi_lahan', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sensor::index', compact('sensors', 'keyword'));
    }

    public function create()
    {
        return view('sensor::create');
    }

    public function store(SensorRequest $request)
    {
        Sensor::create($request->validated());

        return redirect()->route('sensors.index')
            ->with('success', 'Data sensor berhasil ditambahkan.');
    }

    public function edit(Sensor $sensor)
    {
        return view('sensor::edit', compact('sensor'));
    }

    public function update(SensorRequest $request, Sensor $sensor)
    {
        $sensor->update($request->validated());

        return redirect()->route('sensors.index')
            ->with('success', 'Data sensor berhasil diubah.');
    }

    public function destroy(Sensor $sensor)
    {
        $sensor->delete();

        return redirect()->route('sensors.index')
            ->with('success', 'Data sensor berhasil dihapus.');
    }
}