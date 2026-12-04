<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomBlock;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RoomBlockController extends Controller
{
    public function index()
    {
        $roomBlocks = RoomBlock::with(['ruangan', 'creator'])
            ->latest()
            ->paginate(10);

        return view('admin.room-blocks.index', compact('roomBlocks'));
    }

    public function create()
    {
        $ruangans = Ruangan::orderBy('nama')->get();

        return view('admin.room-blocks.create', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'mulai' => ['required', 'date'],
            'selesai' => ['required', 'date', 'after:mulai'],
            'alasan' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['created_by'] = auth()->id();

        RoomBlock::create($validated);

        return redirect()->route('admin.room-blocks.index')
            ->with('success', 'Jadwal pemeliharaan berhasil ditambahkan.');
    }

    public function edit(RoomBlock $roomBlock)
    {
        $ruangans = Ruangan::orderBy('nama')->get();

        return view('admin.room-blocks.edit', compact(
            'roomBlock',
            'ruangans'
        ));
    }

    public function update(Request $request, RoomBlock $roomBlock)
    {
        $validated = $request->validate([
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'mulai' => ['required', 'date'],
            'selesai' => ['required', 'date', 'after:mulai'],
            'alasan' => ['nullable', 'string', 'max:1000'],
        ]);

        $roomBlock->update($validated);

        return redirect()->route('admin.room-blocks.index')
            ->with('success', 'Jadwal pemeliharaan berhasil diperbarui.');
    }

    public function destroy(RoomBlock $roomBlock)
    {
        $roomBlock->delete();

        return redirect()->route('admin.room-blocks.index')
            ->with('success', 'Jadwal pemeliharaan berhasil dihapus.');
    }
}
