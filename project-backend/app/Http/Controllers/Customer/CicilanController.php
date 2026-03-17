<?php

namespace App\Http\Controllers\Customer;

use App\Helpers\AmortisasiHelper;
use App\Http\Controllers\Controller;
use App\Models\Ticketing;
use Illuminate\Http\Request;

class CicilanController extends Controller
{
    public function jadwal(Request $request, string $id)
    {
        $customer = $request->user('customer');

        $ticketing = Ticketing::with(['bantuan'])
            ->whereHas('umkm', fn($q) => $q->where('customer_id', $customer->id))
            ->findOrFail($id);

        if (!in_array($ticketing->status, ['approved', 'disbursed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal cicilan hanya tersedia setelah ticket disetujui.',
            ], 422);
        }

        $jadwal = AmortisasiHelper::generateJadwal(
            (float) $ticketing->nominal_diajukan,
            (float) $ticketing->bantuan->bunga_persen,
            (int) $ticketing->tenor_bulan
        );

        return response()->json([
            'success' => true,
            'data'    => [
                'ticketing'        => $ticketing,
                'cicilan_perbulan' => $ticketing->cicilan_perbulan,
                'total_bayar'      => $ticketing->total_bayar,
                'jadwal'           => $jadwal,
            ],
        ]);
    }
}
