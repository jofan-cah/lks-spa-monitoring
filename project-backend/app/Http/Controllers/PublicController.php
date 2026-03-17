<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;

class PublicController extends Controller
{
    public function bantuan()
    {
        $bantuan = Bantuan::where('status', 'active')->latest()->get();

        return response()->json(['success' => true, 'data' => $bantuan]);
    }
}
