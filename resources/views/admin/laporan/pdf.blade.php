<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan WorkspaceHub ({{ $dari }} s/d {{ $sampai }})</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2A3E3D; margin: 20px; }
        .header { border-bottom: 2px solid #2A3E3D; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #2A3E3D; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #54706F; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .summary td { width: 33.33%; padding: 10px; border: 1px solid #DCE7E6; background: #F4F8F8; }
        .summary .label { font-size: 9px; text-transform: uppercase; color: #6C8281; font-weight: bold; }
        .summary .value { font-size: 14px; font-weight: bold; margin-top: 4px; color: #2A3E3D; }
        h2 { font-size: 12px; text-transform: uppercase; margin: 16px 0 8px; color: #3E5857; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data th, table.data td { border: 1px solid #DCE7E6; padding: 6px 8px; text-align: left; }
        table.data th { background: #2A3E3D; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        .text-right { text-align: right !important; }
        .footer { margin-top: 24px; font-size: 9px; color: #6C8281; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Keuangan &amp; Okupansi — WorkspaceHub</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }} | Total Booking: {{ $totalBooking }} (Aktif/Selesai: {{ $bookingSelesai }})</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Pendapatan Sewa Ruangan</div>
                <div class="value">Rp{{ number_format((float) $totalPendapatanSewa, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Pendapatan Denda Lunas</div>
                <div class="value">Rp{{ number_format((float) $totalDendaLunas, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Pemasukan</div>
                <div class="value">Rp{{ number_format((float) $totalPendapatanSewa + (float) $totalDendaLunas, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <h2>5 Ruangan Paling Sering Disewa</h2>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Ruangan</th>
                <th>Kategori</th>
                <th class="text-right">Harga / Jam</th>
                <th class="text-right">Total Disewa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ruanganPopuler as $index => $ruangan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ruangan->nama }}</td>
                    <td>{{ $ruangan->kategori->nama ?? '-' }}</td>
                    <td class="text-right">Rp{{ number_format((float) $ruangan->harga_per_jam, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $ruangan->total_disewa }} kali</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data ruangan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rincian Mutasi Pemasukan ({{ $mutasiPemasukan->count() }} Transaksi)</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Kode Booking</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-right">Nominal Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mutasiPemasukan as $item)
                <tr>
                    <td>{{ $item['tanggal'] ? \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td>{{ $item['keterangan'] }}</td>
                    <td class="text-right">Rp{{ number_format((float) $item['nominal'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada mutasi pemasukan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i') }}
    </div>
</body>
</html>