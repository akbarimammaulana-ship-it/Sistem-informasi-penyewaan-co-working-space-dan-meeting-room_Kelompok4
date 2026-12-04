<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice WorkspaceHub</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
        }

        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }

        .subtitle {
            color: #666;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .section {
            margin-top: 25px;
            font-size: 15px;
            font-weight: bold;
        }

        .total {
            margin-top: 20px;
            padding: 12px;
            background: #eff6ff;
            text-align: right;
            font-size: 16px;
            font-weight: bold;
        }

        .status {
            color: #15803d;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div class="title">WORKSPACEHUB</div>
            <div class="subtitle">
                Sistem Informasi Penyewaan Co-Working Space & Meeting Room
            </div>
            <h2>INVOICE PEMBAYARAN</h2>
        </div>

        <table>
            <tr>
                <th width="30%">Nomor Invoice</th>
                <td>{{ $nomorInvoice }}</td>
            </tr>
            <tr>
                <th>Kode Booking</th>
                <td>{{ $booking->kode_booking }}</td>
            </tr>
            <tr>
                <th>Tanggal Invoice</th>
                <td>{{ now()->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Status Pembayaran</th>
                <td class="status">LUNAS</td>
            </tr>
        </table>

        <div class="section">Informasi Customer</div>

        <table>
            <tr>
                <th width="30%">Nama</th>
                <td>{{ $customer->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $customer->email }}</td>
            </tr>
        </table>

        <div class="section">Rincian Penyewaan Ruangan</div>

        <table>
            <thead>
                <tr>
                    <th>Nama Ruangan</th>
                    <th>Tanggal Sewa</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($booking->details as $detail)
                    <tr>
                        <td>
                            {{ $detail->ruangan->nama ?? 'Ruangan tidak tersedia' }}
                        </td>
                        <td>{{ $detail->tanggal_sewa }}</td>
                        <td>{{ $detail->jam_mulai }}</td>
                        <td>{{ $detail->jam_selesai }}</td>
                        <td>
                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total Pembayaran:
            Rp{{ number_format($payment->jumlah, 0, ',', '.') }}
        </div>

        <div class="section">Informasi Pembayaran</div>

        <table>
            <tr>
                <th width="30%">Kode Pembayaran</th>
                <td>{{ $payment->kode_pembayaran }}</td>
            </tr>
            <tr>
                <th>Metode Pembayaran</th>
                <td>{{ str_replace('_', ' ', ucfirst($payment->metode)) }}</td>
            </tr>
            <tr>
                <th>Tanggal Pembayaran</th>
                <td>
                    {{ $payment->dibayar_pada
                        ? $payment->dibayar_pada->format('d-m-Y H:i')
                        : '-' }}
                </td>
            </tr>
        </table>

        <div class="footer">
            Terima kasih telah menggunakan layanan WorkspaceHub.
            <br>
            Invoice ini diterbitkan secara otomatis oleh sistem.
        </div>

    </div>
</body>
</html>
