<?php

namespace App\Http\Controllers;

use App\Models\PremiumOrder;
use App\Services\PremiumQrisImage;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class PremiumOrderController extends Controller
{
    public function store(Request $request)
    {
        $packages = config('premium.packages');
        $input = $request->validate([
            'package' => ['required', 'string', Rule::in(array_keys($packages))],
        ]);
        $code = $input['package'];
        $package = $packages[$code];

        $order = $request->user()->premiumOrders()->forceCreate([
            'order_number' => 'FP-'.Str::ulid(),
            'package_code' => $code,
            'package_name' => $package['name'],
            'price' => $package['price'],
            'credits' => $package['credits'],
            'payment_method' => 'qris',
            'status' => PremiumOrder::PENDING_PAYMENT,
        ]);

        return to_route('premium.orders.show', $order->order_number);
    }

    public function index(Request $request)
    {
        return view('premium.history', [
            'orders' => $request->user()->premiumOrders()->with('review:id,premium_order_id,rejection_reason')->latest('id')->paginate(12),
        ]);
    }

    public function show(Request $request, string $number, PremiumQrisImage $qris)
    {
        $order = $this->ownedOrder($request, $number);
        if ($order->status === PremiumOrder::REJECTED) {
            $order->load('review:id,premium_order_id,rejection_reason');
        }

        return view('premium.checkout', [
            'order' => $order,
            'qrisAvailable' => $order->acceptsProof() && $qris->path() !== null,
        ]);
    }

    public function qris(Request $request, string $number, PremiumQrisImage $qris)
    {
        abort_unless($this->ownedOrder($request, $number)->acceptsProof(), 404);
        $path = $qris->path();
        abort_if($path === null, 404);

        return Storage::disk('local')->response($path, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function uploadProof(Request $request, string $number, PremiumQrisImage $qris)
    {
        $order = $this->ownedOrder($request, $number);
        $checkout = to_route('premium.orders.show', $number);

        if (! $order->acceptsProof()) {
            return $checkout->withErrors(['proof' => 'Pesanan ini sudah tidak menerima bukti pembayaran.']);
        }
        if ($qris->path() === null) {
            return $checkout->withErrors(['proof' => 'QRIS belum tersedia. Bukti pembayaran belum bisa dikirim.']);
        }

        $input = $request->validate([
            'proof' => ['bail', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'paid_at' => ['required', 'date_format:Y-m-d\TH:i'],
        ], [
            'proof.required' => 'Pilih gambar bukti pembayaran.',
            'proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Gunakan gambar JPG, JPEG, PNG, atau WEBP.',
            'proof.extensions' => 'Gunakan ekstensi JPG, JPEG, PNG, atau WEBP.',
            'proof.max' => 'Ukuran gambar maksimal 2 MB.',
            'paid_at.required' => 'Isi tanggal dan jam pembayaran.',
            'paid_at.date_format' => 'Periksa kembali tanggal dan jam pembayaran.',
        ]);
        $paidAt = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $input['paid_at'], 'Asia/Makassar');
        if ($paidAt->isFuture()) {
            return $checkout->withInput()->withErrors(['paid_at' => 'Waktu pembayaran tidak boleh melebihi waktu sekarang.']);
        }

        $path = $request->file('proof')->store('premium/proofs', 'local');
        if ($path === false) {
            return $checkout->withInput()->withErrors(['proof' => 'Bukti belum bisa disimpan. Coba unggah kembali.']);
        }

        try {
            $updated = $request->user()->premiumOrders()
                ->whereKey($order->getKey())
                ->where('status', PremiumOrder::PENDING_PAYMENT)
                ->whereNull('payment_proof_path')
                ->update([
                    'payment_proof_path' => $path,
                    'claimed_paid_at' => $paidAt->setTimezone(config('app.timezone')),
                    'status' => PremiumOrder::PENDING_VERIFICATION,
                ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        if ($updated === 0) {
            Storage::disk('local')->delete($path);

            return $checkout->withErrors(['proof' => 'Pesanan ini sudah tidak menerima bukti pembayaran.']);
        }

        return $checkout->with('premium_success', 'Bukti pembayaran tersimpan. Pesanan menunggu pemeriksaan admin.');
    }

    private function ownedOrder(Request $request, string $number): PremiumOrder
    {
        return $request->user()->premiumOrders()->where('order_number', $number)->firstOrFail();
    }
}
