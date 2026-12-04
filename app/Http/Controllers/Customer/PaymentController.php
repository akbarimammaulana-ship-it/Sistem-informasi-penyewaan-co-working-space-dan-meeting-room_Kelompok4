<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($booking->id);

        if (! in_array($booking->status, [
            'menunggu_pembayaran',
        ])) {
            abort(403, 'Booking ini tidak dapat dibayar.');
        }

        $payment = Payment::where('booking_id', $booking->id)
            ->latest()
            ->first();

        if ($payment && in_array($payment->status, ['berhasil', 'diproses'])) {
            abort(403, 'Pembayaran sudah diproses atau berhasil.');
        }

        return view('customer.payment.create', compact('booking', 'payment'));
    }

    public function store(Request $request, Booking $booking)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($booking->id);

        $request->validate([
            'bukti_transfer' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $path = $this->uploadBukti($request->file('bukti_transfer'));

        try {
            DB::transaction(function () use ($booking, $path) {
                $bookingTerkunci = Booking::whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($bookingTerkunci->status !== 'menunggu_pembayaran') {
                    throw ValidationException::withMessages([
                        'bukti_transfer' => 'Status booking tidak memungkinkan pembayaran.',
                    ]);
                }

                $payment = Payment::where('booking_id', $bookingTerkunci->id)
                    ->latest()
                    ->first();

                if ($payment && in_array($payment->status, ['berhasil', 'diproses'])) {
                    throw ValidationException::withMessages([
                        'bukti_transfer' => 'Pembayaran sudah dikirim atau berhasil.',
                    ]);
                }

                if (! $payment) {
                    $payment = new Payment();
                    $payment->kode_pembayaran = 'PAY-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(5));
                }

                $payment->forceFill([
                    'booking_id' => $bookingTerkunci->id,
                    'metode' => 'transfer_manual',
                    'jumlah' => $bookingTerkunci->total_harga,
                    'status' => 'diproses',
                    'bukti_transfer' => $path,
                    'catatan' => null,
                ])->save();

                $bookingTerkunci->forceFill([
                    'status' => 'menunggu_verifikasi',
                ])->save();
            });
        } catch (Throwable $e) {
            $this->deleteBukti($path);
            throw $e;
        }

        return redirect()
            ->route('customer.booking.show', $booking->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.');
    }

    private function getSupabaseConfig(): array
    {
        $url = env('SUPABASE_URL') ?: ($_SERVER['SUPABASE_URL'] ?? $_ENV['SUPABASE_URL'] ?? getenv('SUPABASE_URL') ?: '');
        $key = env('SUPABASE_SERVICE_ROLE_KEY') ?: ($_SERVER['SUPABASE_SERVICE_ROLE_KEY'] ?? $_ENV['SUPABASE_SERVICE_ROLE_KEY'] ?? getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '');
        $bucket = env('SUPABASE_STORAGE_BUCKET') ?: ($_SERVER['SUPABASE_STORAGE_BUCKET'] ?? $_ENV['SUPABASE_STORAGE_BUCKET'] ?? getenv('SUPABASE_STORAGE_BUCKET') ?: 'uploads');

        return [
            rtrim((string) $url, '/'),
            (string) $key,
            (string) $bucket,
        ];
    }

    private function uploadBukti(UploadedFile $file): string
    {
        [$supabaseUrl, $supabaseKey, $bucket] = $this->getSupabaseConfig();

        if ($supabaseUrl !== '' && $supabaseKey !== '') {
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $path = 'bukti-pembayaran/' . Str::uuid() . '.' . $extension;

            $response = Http::withHeaders([
                'apikey' => $supabaseKey,
                'Authorization' => 'Bearer ' . $supabaseKey,
                'x-upsert' => 'true',
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $file->getMimeType() ?: 'application/octet-stream'
            )->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$path}");

            if (! $response->successful()) {
                throw new RuntimeException('Gagal upload bukti pembayaran ke Supabase Storage: ' . $response->body());
            }

            return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$path}";
        }

        if (! app()->isLocal()) {
            $missing = [];
            if ($supabaseUrl === '') {
                $missing[] = 'SUPABASE_URL';
            }
            if ($supabaseKey === '') {
                $missing[] = 'SUPABASE_SERVICE_ROLE_KEY';
            }

            throw new RuntimeException(
                'Variabel belum terbaca di Vercel: ' . implode(', ', $missing) . '.'
            );
        }

        return $file->store('bukti-pembayaran', 'public');
    }

    private function deleteBukti(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'http')) {
            [$supabaseUrl, $supabaseKey, $bucket] = $this->getSupabaseConfig();
            $prefix = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/";

            if ($supabaseUrl !== '' && $supabaseKey !== '' && str_starts_with($path, $prefix)) {
                $objectPath = substr($path, strlen($prefix));
                Http::withHeaders([
                    'apikey' => $supabaseKey,
                    'Authorization' => 'Bearer ' . $supabaseKey,
                ])->delete("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
            }

            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}