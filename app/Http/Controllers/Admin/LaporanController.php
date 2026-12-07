<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Denda;
use App\Models\Ruangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->getLaporanData($request));
    }

    public function cetakPdf(Request $request)
    {
        $data = $this->getLaporanData($request);

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'portrait');

        if (! app()->isLocal()) {
            $pdf->setOption([
                'tempDir' => '/tmp',
                'fontCache' => '/tmp',
            ]);
        }

        $filename = "laporan-workspacehub-{$data['dari']}-sd-{$data['sampai']}.pdf";

        return $pdf->stream($filename);
    }

    private function getLaporanData(Request $request): array
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->endOfMonth()->toDateString());

        $statusAktif = ['dikonfirmasi', 'selesai'];

        $bookingQuery = Booking::whereBetween('tanggal_booking', [$dari, $sampai]);

        $totalBooking = (clone $bookingQuery)->count();
        $bookingSelesai = (clone $bookingQuery)->whereIn('status', $statusAktif)->count();
        $totalPendapatanSewa = (clone $bookingQuery)
            ->whereIn('status', $statusAktif)
            ->sum(DB::raw('total_harga - COALESCE(diskon, 0)'));

        $totalDendaLunas = Denda::whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->where('status_bayar', 'lunas')
            ->sum('jumlah');

        $ruanganPopuler = Ruangan::withCount(['bookingDetails as total_disewa' => function ($q) use ($dari, $sampai, $statusAktif) {
            $q->whereHas('booking', function ($b) use ($dari, $sampai, $statusAktif) {
                $b->whereBetween('tanggal_booking', [$dari, $sampai])
                  ->whereIn('status', $statusAktif);
            });
        }])->orderByDesc('total_disewa')->take(5)->get();

        $mutasiBooking = Booking::with(['user', 'details.ruangan'])
            ->whereBetween('tanggal_booking', [$dari, $sampai])
            ->whereIn('status', $statusAktif)
            ->get()
            ->map(function ($b) {
                $namaCustomer = $b->guest_name ?? $b->nama_tamu ?? $b->nama_pelanggan ?? $b->user?->name ?? 'Customer';
                $ruangan = $b->details->pluck('ruangan.nama')->filter()->implode(', ');

                return [
                    'tanggal' => $b->created_at,
                    'kode' => $b->kode_booking,
                    'kategori' => 'Sewa Ruangan & Barang',
                    'keterangan' => "{$namaCustomer} ({$ruangan})",
                    'nominal' => (float) $b->total_harga - (float) ($b->diskon ?? 0),
                ];
            });

        $mutasiDenda = Denda::with(['booking.user'])
            ->whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->where('status_bayar', 'lunas')
            ->get()
            ->map(function ($d) {
                $namaCustomer = $d->booking?->guest_name ?? $d->booking?->nama_tamu ?? $d->booking?->nama_pelanggan ?? $d->booking?->user?->name ?? 'Customer';

                return [
                    'tanggal' => $d->updated_at,
                    'kode' => $d->booking?->kode_booking ?? '-',
                    'kategori' => 'Denda (' . ucfirst($d->jenis) . ')',
                    'keterangan' => "{$namaCustomer}" . ($d->keterangan ? " — {$d->keterangan}" : ''),
                    'nominal' => (float) $d->jumlah,
                ];
            });

        $mutasiPemasukan = $mutasiBooking
            ->concat($mutasiDenda)
            ->sortByDesc('tanggal')
            ->values();

        return compact(
            'dari',
            'sampai',
            'totalBooking',
            'bookingSelesai',
            'totalPendapatanSewa',
            'totalDendaLunas',
            'ruanganPopuler',
            'mutasiPemasukan'
        );
    }
}