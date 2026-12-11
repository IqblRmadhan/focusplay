<?php

namespace App\Http\Controllers;

use App\Models\PremiumOrder;
use App\Services\PremiumPaymentReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminPaymentController extends Controller
{
    public function dashboard()
    {
        $stats = PremiumOrder::query()
            ->selectRaw('status, COUNT(*) AS order_count, SUM(price) AS total_price')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return view('admin.dashboard', [
            'total' => $stats->sum('order_count'),
            'counts' => $stats->map->order_count,
            'revenue' => (int) ($stats->get(PremiumOrder::APPROVED)?->total_price ?? 0),
            'statuses' => PremiumOrder::STATUS_LABELS,
        ]);
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(PremiumOrder::STATUS_LABELS))],
            'search' => ['nullable', 'string', 'max:254'],
        ]);
        $status = $filters['status'] ?? null;
        $search = $filters['search'] ?? '';
        $orders = PremiumOrder::query()->with('user:id,name,email');

        if ($status !== null) {
            $orders->where('status', $status);
        }
        if ($search !== '') {
            $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $orders->where(function ($query) use ($pattern) {
                $query->whereRaw("order_number LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('user', fn ($user) => $user->whereRaw("email LIKE ? ESCAPE '!'", [$pattern]));
            });
        }

        return view('admin.payments.index', [
            'orders' => $orders->latest('id')->paginate(15)->appends($filters),
            'statuses' => PremiumOrder::STATUS_LABELS,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function show(PremiumOrder $order)
    {
        return view('admin.payments.show', [
            'order' => $order->load(['user:id,name,email', 'review.admin:id,name,email']),
            'hasProof' => $this->proofMime($order) !== null,
        ]);
    }

    public function proof(PremiumOrder $order)
    {
        $mime = $this->proofMime($order);
        abort_if($mime === null, 404);

        return Storage::disk('local')->response($order->payment_proof_path, headers: [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function approve(Request $request, PremiumOrder $order, PremiumPaymentReviewService $reviews)
    {
        $verification = $request->validate([
            'verified_amount' => ['required', 'integer', 'min:1'],
            'merchant_paid_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'merchant_reference' => ['nullable', 'string', 'max:191', 'regex:~\A[a-z0-9][a-z0-9:/._-]*\z~i'],
            'verification_notes' => ['required', 'string', 'max:2000'],
            'merchant_confirmed' => ['required', 'accepted'],
        ], [], [
            'verified_amount' => 'nominal yang diperiksa',
            'merchant_paid_at' => 'waktu transaksi merchant',
            'merchant_reference' => 'referensi merchant',
            'verification_notes' => 'catatan verifikasi',
            'merchant_confirmed' => 'konfirmasi riwayat GoPay Merchant',
        ]);

        $reviews->approve($order, $request->user(), $verification);

        return to_route('admin.payments.show', $order->order_number)
            ->with('admin_success', 'Pembayaran berhasil diverifikasi. Kredit AI telah ditambahkan ke akun pengguna.');
    }

    public function reject(Request $request, PremiumOrder $order, PremiumPaymentReviewService $reviews)
    {
        $input = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [], ['rejection_reason' => 'alasan penolakan']);

        $reviews->reject($order, $request->user(), $input['rejection_reason']);

        return to_route('admin.payments.show', $order->order_number)
            ->with('admin_success', 'Pembayaran ditolak dan alasan telah disimpan.');
    }

    private function proofMime(PremiumOrder $order): ?string
    {
        $path = $order->payment_proof_path;
        if (! is_string($path) || ! preg_match('~\Apremium/proofs/[a-z0-9]{40}\.(?:jpg|jpeg|png|webp)\z~i', $path)) {
            return null;
        }

        $disk = Storage::disk('local');
        if (! $disk->fileExists($path)) {
            return null;
        }

        $mime = $disk->mimeType($path);

        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) ? $mime : null;
    }
}
