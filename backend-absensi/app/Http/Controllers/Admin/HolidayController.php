<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('tanggal', 'desc')->paginate(15);
        return view('admin.holiday.index', compact('holidays'));
    }

    public function create()
    {
        return view('admin.holiday.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_libur' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal',
            'keterangan' => 'nullable|string',
        ]);

        Holiday::create($request->all());

        return redirect()->route('holiday.index')->with('success', 'Hari libur berhasil ditambahkan');
    }

    public function edit($id)
    {
        $holiday = Holiday::findOrFail($id);
        return view('admin.holiday.edit', compact('holiday'));
    }

    public function update(Request $request, $id)
    {
        $holiday = Holiday::findOrFail($id);

        $request->validate([
            'nama_libur' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal',
            'keterangan' => 'nullable|string',
        ]);

        $holiday->update($request->all());

        return redirect()->route('holiday.index')->with('success', 'Hari libur berhasil diperbarui');
    }

    public function destroy($id)
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->delete();

        return redirect()->route('holiday.index')->with('success', 'Hari libur berhasil dihapus');
    }
}
