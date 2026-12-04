<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OperatingHour;
use Illuminate\Http\Request;

class OperatingHourController extends Controller
{
    private array $days = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function index()
    {
        // Bersihkan record hari di luar indeks 1-7 (misal hari = 0 dari seeder lama)
        OperatingHour::whereNotIn('hari', array_keys($this->days))->delete();

        foreach ($this->days as $number => $name) {
            OperatingHour::firstOrCreate(
                ['hari' => $number],
                [
                    'jam_buka' => '08:00',
                    'jam_tutup' => '22:00',
                    'is_open' => true,
                ]
            );
        }

        $operatingHours = OperatingHour::whereIn('hari', array_keys($this->days))
            ->orderBy('hari')
            ->get();

        return view('admin.operating-hours.index', [
            'operatingHours' => $operatingHours,
            'days' => $this->days,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.is_open' => ['required', 'boolean'],
            'hours.*.jam_buka' => ['nullable', 'date_format:H:i'],
            'hours.*.jam_tutup' => ['nullable', 'date_format:H:i'],
        ]);

        foreach ($validated['hours'] as $hari => $data) {
            $isOpen = (bool) $data['is_open'];

            $jamBuka = $data['jam_buka'] ?? null;
            $jamTutup = $data['jam_tutup'] ?? null;

            if ($isOpen) {
                if (!$jamBuka || !$jamTutup) {
                    return back()
                        ->withErrors([
                            'hours.' . $hari . '.jam_buka' =>
                                'Jam buka dan jam tutup wajib diisi jika hari beroperasi.',
                        ])
                        ->withInput();
                }

                if ($jamTutup <= $jamBuka) {
                    return back()
                        ->withErrors([
                            'hours.' . $hari . '.jam_tutup' =>
                                'Jam tutup harus setelah jam buka.',
                        ])
                        ->withInput();
                }
            }

            OperatingHour::updateOrCreate(
                ['hari' => $hari],
                [
                    'jam_buka' => $isOpen ? $jamBuka : null,
                    'jam_tutup' => $isOpen ? $jamTutup : null,
                    'is_open' => $isOpen,
                ]
            );
        }

        return redirect()->route('admin.operating-hours.index')
            ->with('success', 'Jam operasional berhasil diperbarui.');
    }
}