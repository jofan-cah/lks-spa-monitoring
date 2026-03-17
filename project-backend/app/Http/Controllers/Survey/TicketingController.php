<?php

namespace App\Http\Controllers\Survey;

use App\Http\Controllers\Controller;
use App\Models\Ticketing;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TicketingController extends Controller
{
    public function index(Request $request)
    {
        $surveyor = $request->user();

        $query = Ticketing::with(['umkm.customer', 'bantuan'])
            ->where(function ($q) use ($surveyor) {
                $q->where('surveyor_id', $surveyor->id)
                  ->orWhere('status', 'survey');
            })
            ->latest();

        $ticketings = $query->get();

        return response()->json(['success' => true, 'data' => $ticketings]);
    }

    public function show(string $id)
    {
        $ticketing = Ticketing::with(['umkm.customer', 'bantuan', 'surveyor'])
            ->findOrFail($id);

        return response()->json(['success' => true, 'data' => $ticketing]);
    }

    public function update(Request $request, string $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        if (!in_array($ticketing->status, ['survey', 'pending'])) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket tidak dapat disurvey pada status saat ini.',
            ], 422);
        }

        $data = $request->validate([
            'kondisi_usaha'    => 'required|string',
            'omzet_aktual'     => 'required|numeric|min:0',
            'aset_usaha'       => 'required|numeric|min:0',
            'rekomendasi'      => 'required|in:layak,tidak_layak',
            'catatan_survey'   => 'nullable|string',
            'foto_survey_ktp'  => 'nullable|image|max:2048',
            'foto_survey_rumah'=> 'nullable|image|max:2048',
            'foto_survey_usaha'=> 'nullable|image|max:2048',
        ]);

        // Upload foto
        foreach (['foto_survey_ktp', 'foto_survey_rumah', 'foto_survey_usaha'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('survey', 'public');
            }
        }

        $data['status']       = 'reviewed';
        $data['surveyor_id']  = $request->user()->id;
        $data['tgl_survey']   = Carbon::today();

        $ticketing->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Hasil survey berhasil disimpan.',
            'data'    => $ticketing->fresh()->load(['umkm.customer', 'bantuan', 'surveyor']),
        ]);
    }
}
