<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        /*
         * NOTE: Untuk sementara kita kirim data kosong karena
         * tabel properties belum dibuat.
         * 
         * Setelah Model Property dibuat, ganti dengan query:
         * $properties = Property::where('status', 'published')
         *     ->latest()
         *     ->paginate(12);
         */
        
        $data = [
            'properties' => collect([]),  // Empty collection
            'totalProperties' => 0,
            'totalSellers' => 0,
            'totalUsers' => 0,
            'search' => $request->get('search'),
        ];

        return view('public.home', $data);
    }
}