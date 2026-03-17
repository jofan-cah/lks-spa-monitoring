<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticketing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TicketingController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticketing::with(['umkm.customer', 'bantuan', 'surveyor', 'admin'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $ticketings = $query->get();

        return response()->json(['success' => true, 'data' => $ticketings]);
    }

    public function show(string $id)
    {
        $ticketing = Ticketing::with(['umkm.customer', 'bantuan', 'surveyor', 'admin'])
            ->findOrFail($id);

        return response()->json(['success' => true, 'data' => $ticketing]);
    }

    public function approve(Request $request, string $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        if ($ticketing->status !== 'reviewed') {
            return response()->json([
                'success' => false,
                'message' => 'Ticket harus berstatus reviewed sebelum dapat di-approve.',
            ], 422);
        }

        $data = $request->validate([
            'catatan_admin'  => 'nullable|string',
            'surveyor_id'    => 'nullable|exists:users,id',
        ]);

        $ticketing->update([
            'status'        => 'approved',
            'admin_id'      => $request->user()->id,
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'tgl_approval'  => Carbon::today(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticket berhasil di-approve.',
            'data'    => $ticketing,
        ]);
    }

    public function reject(Request $request, string $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        if (!in_array($ticketing->status, ['reviewed', 'survey', 'pending'])) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket tidak dapat di-reject pada status saat ini.',
            ], 422);
        }

        $data = $request->validate([
            'catatan_admin' => 'required|string',
        ]);

        $ticketing->update([
            'status'        => 'rejected',
            'admin_id'      => $request->user()->id,
            'catatan_admin' => $data['catatan_admin'],
            'tgl_approval'  => Carbon::today(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticket berhasil di-reject.',
            'data'    => $ticketing,
        ]);
    }

    public function assignSurveyor(Request $request, string $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        $data = $request->validate([
            'surveyor_id' => 'required|exists:users,id',
        ]);

        // Validasi bahwa user tersebut adalah surveyor
        $surveyor = User::with('role')->findOrFail($data['surveyor_id']);
        if (!$surveyor->isSurvey()) {
            return response()->json(['success' => false, 'message' => 'User bukan surveyor.'], 422);
        }

        $ticketing->update([
            'surveyor_id' => $data['surveyor_id'],
            'status'      => 'survey',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Surveyor berhasil di-assign.',
            'data'    => $ticketing,
        ]);
    }

    public function dashboard()
    {
        $stats = [
            'total_ticket'   => Ticketing::count(),
            'pending'        => Ticketing::where('status', 'pending')->count(),
            'survey'         => Ticketing::where('status', 'survey')->count(),
            'reviewed'       => Ticketing::where('status', 'reviewed')->count(),
            'approved'       => Ticketing::where('status', 'approved')->count(),
            'rejected'       => Ticketing::where('status', 'rejected')->count(),
            'disbursed'      => Ticketing::where('status', 'disbursed')->count(),
            'total_cair'     => Ticketing::whereIn('status', ['approved', 'disbursed'])->sum('nominal_diajukan'),
            'total_customer' => \App\Models\Customer::count(),
            'total_umkm'     => \App\Models\Umkm::count(),
        ];

        $perBulan = Ticketing::selectRaw('MONTH(created_at) as bulan, YEAR(created_at) as tahun, COUNT(*) as total, SUM(nominal_diajukan) as total_nominal')
            ->whereYear('created_at', now()->year)
            ->groupBy('tahun', 'bulan')
            ->orderBy('bulan')
            ->get();

        $ticketTerbaru = Ticketing::with(['umkm.customer', 'bantuan'])
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'stats'          => $stats,
                'per_bulan'      => $perBulan,
                'ticket_terbaru' => $ticketTerbaru,
            ],
        ]);
    }
}
