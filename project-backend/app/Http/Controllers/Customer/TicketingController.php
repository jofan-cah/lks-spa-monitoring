<?php

namespace App\Http\Controllers\Customer;

use App\Helpers\AmortisasiHelper;
use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use App\Models\Ticketing;
use App\Models\Umkm;
use Illuminate\Http\Request;

class TicketingController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user('customer');

        $ticketings = Ticketing::with(['umkm', 'bantuan', 'surveyor'])
            ->whereHas('umkm', fn($q) => $q->where('customer_id', $customer->id))
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $ticketings]);
    }

    public function store(Request $request)
    {
        $customer = $request->user('customer');

        $data = $request->validate([
            'umkm_id'          => 'required|exists:umkm,id',
            'bantuan_id'       => 'required|exists:bantuan,id',
            'nominal_diajukan' => 'required|numeric|min:1',
            'tenor_bulan'      => 'required|integer|min:1',
        ]);

        // Validasi UMKM milik customer
        $umkm = Umkm::where('customer_id', $customer->id)->findOrFail($data['umkm_id']);

        // Validasi bantuan aktif
        $bantuan = Bantuan::where('status', 'active')->findOrFail($data['bantuan_id']);

        // Validasi nominal: maksimal 3x omzet per bulan
        $maxNominal = $umkm->omzet_perbulan * 3;
        if ($data['nominal_diajukan'] > $maxNominal) {
            return response()->json([
                'success' => false,
                'message' => "Nominal maksimal adalah 3x omzet per bulan (Rp " . number_format($maxNominal, 0, ',', '.') . ").",
                'errors'  => ['nominal_diajukan' => ["Maksimal Rp " . number_format($maxNominal, 0, ',', '.')]],
            ], 422);
        }

        // Validasi range nominal bantuan
        if ($data['nominal_diajukan'] < $bantuan->min_pinjaman || $data['nominal_diajukan'] > $bantuan->max_pinjaman) {
            return response()->json([
                'success' => false,
                'message' => "Nominal harus antara Rp " . number_format($bantuan->min_pinjaman, 0, ',', '.') . " dan Rp " . number_format($bantuan->max_pinjaman, 0, ',', '.'),
                'errors'  => ['nominal_diajukan' => ["Nominal di luar range bantuan."]],
            ], 422);
        }

        // Validasi tenor
        if ($data['tenor_bulan'] > $bantuan->max_tenor) {
            return response()->json([
                'success' => false,
                'message' => "Tenor maksimal adalah {$bantuan->max_tenor} bulan.",
                'errors'  => ['tenor_bulan' => ["Maksimal {$bantuan->max_tenor} bulan."]],
            ], 422);
        }

        // Hitung amortisasi
        $cicilan   = AmortisasiHelper::hitungCicilan($data['nominal_diajukan'], $bantuan->bunga_persen, $data['tenor_bulan']);
        $totalBayar = AmortisasiHelper::hitungTotalBayar($cicilan, $data['tenor_bulan']);

        $ticketing = Ticketing::create([
            'umkm_id'          => $data['umkm_id'],
            'bantuan_id'       => $data['bantuan_id'],
            'nominal_diajukan' => $data['nominal_diajukan'],
            'tenor_bulan'      => $data['tenor_bulan'],
            'cicilan_perbulan' => $cicilan,
            'total_bayar'      => $totalBayar,
            'status'           => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticket pengajuan berhasil dibuat.',
            'data'    => $ticketing->load(['umkm', 'bantuan']),
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $customer = $request->user('customer');

        $ticketing = Ticketing::with(['umkm', 'bantuan', 'surveyor'])
            ->whereHas('umkm', fn($q) => $q->where('customer_id', $customer->id))
            ->findOrFail($id);

        return response()->json(['success' => true, 'data' => $ticketing]);
    }

    public function preview(Request $request)
    {
        $data = $request->validate([
            'bantuan_id'       => 'required|exists:bantuan,id',
            'nominal_diajukan' => 'required|numeric|min:1',
            'tenor_bulan'      => 'required|integer|min:1',
        ]);

        $bantuan  = Bantuan::findOrFail($data['bantuan_id']);
        $cicilan  = AmortisasiHelper::hitungCicilan($data['nominal_diajukan'], $bantuan->bunga_persen, $data['tenor_bulan']);
        $total    = AmortisasiHelper::hitungTotalBayar($cicilan, $data['tenor_bulan']);
        $jadwal   = AmortisasiHelper::generateJadwal($data['nominal_diajukan'], $bantuan->bunga_persen, $data['tenor_bulan']);

        return response()->json([
            'success' => true,
            'data'    => [
                'cicilan_perbulan' => $cicilan,
                'total_bayar'      => $total,
                'total_bunga'      => round($total - $data['nominal_diajukan'], 2),
                'jadwal'           => $jadwal,
            ],
        ]);
    }
}
