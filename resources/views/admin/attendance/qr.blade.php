@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-3xl px-4 py-8">

    <div class="rounded-xl bg-white p-6 shadow-lg">

        <div class="mb-6 border-b pb-4">
            <h1 class="text-2xl font-bold text-gray-800">
                Validasi QR Code Booking
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Periksa informasi pemesanan sebelum melakukan check-in.
            </p>
        </div>

        {{-- Pesan notifikasi --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Informasi Booking --}}
        <div class="space-y-4">

            <div>
                <p class="text-sm text-gray-500">Kode Booking</p>
                <p class="font-semibold text-gray-800">
                    {{ $booking->kode_booking }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nama Customer</p>
                <p class="font-semibold text-gray-800">
                    {{ $booking->nama_tamu_walkin ?: ($booking->user->name ?? '-') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Booking</p>
                <p class="font-semibold text-gray-800">
                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                </p>
            </div>

            <div class="border-t pt-4">
                <h2 class="mb-3 font-bold text-gray-800">
                    Informasi Ruangan
                </h2>

                @foreach ($booking->details as $detail)
                    <div class="mb-3 rounded-lg bg-gray-50 p-4">

                        <p>
                            <strong>Nama Ruangan:</strong>
                            {{ $detail->ruangan?->nama ?? '-' }}
                        </p>

                        <p>
                            <strong>Tanggal Sewa:</strong>
                            {{ $detail->tanggal_sewa ? \Carbon\Carbon::parse($detail->tanggal_sewa)->format('d-m-Y') : '-' }}
                        </p>

                        <p>
                            <strong>Jam Mulai:</strong>
                            {{ $detail->jam_mulai }}
                        </p>

                        <p>
                            <strong>Jam Selesai:</strong>
                            {{ $detail->jam_selesai }}
                        </p>

                    </div>
                @endforeach
            </div>

            {{-- Tombol Check-in --}}
            <div class="border-t pt-5">

                @if ($booking->checked_in_at === null)

                    <form
                        action="{{ route('attendance.qr.check-in', ['token' => $booking->qr_token]) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin melakukan check-in?')"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700"
                        >
                            Konfirmasi Check-in
                        </button>
                    </form>

                @else

                    <div class="rounded-lg bg-green-100 p-4 text-green-800">
                        <p class="font-bold">
                            Booking sudah melakukan check-in.
                        </p>

                        <p class="mt-2 text-sm">
                            Waktu Check-in:
                            {{ $booking->checked_in_at->format('d-m-Y H:i') }}
                        </p>
                    </div>

                @endif

            </div>

        </div>
    </div>
</div>
@endsection