<?php

namespace App\Http\Controllers;

use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $stats = [
            'total_properties' => 0,
            'total_users' => User::whereHas('role', fn($q) => $q->where('nama_role', 'customer'))->count(),
            'pending_sellers' => SellerProfile::where('status', 'pending')->count(),
            'total_reports' => 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Daftar verifikasi seller
     */
    public function sellerVerifications(Request $request)
    {
        $status = $request->get('status', 'pending');
        
        $sellers = SellerProfile::with('user.customerProfile')
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10);

        $counts = [
            'pending' => SellerProfile::where('status', 'pending')->count(),
            'approved' => SellerProfile::where('status', 'approved')->count(),
            'rejected' => SellerProfile::where('status', 'rejected')->count(),
            'all' => SellerProfile::count(),
        ];

        return view('admin.seller-verifications.index', compact('sellers', 'counts', 'status'));
    }

    /**
     * Detail verifikasi seller
     */
    public function showSellerVerification(SellerProfile $seller)
    {
        $seller->load('user.customerProfile');
        
        $ktpUrl = Storage::disk('r2')->url($seller->ktp_image);
        $selfieUrl = Storage::disk('r2')->url($seller->selfie_image);

        return view('admin.seller-verifications.show', compact('seller', 'ktpUrl', 'selfieUrl'));
    }

    /**
     * Approve seller
     */
    public function approveSeller(SellerProfile $seller)
    {
        $seller->update([
            'status' => 'approved',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Seller berhasil diverifikasi!');
    }

    /**
     * Reject seller
     */
    public function rejectSeller(Request $request, SellerProfile $seller)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:500',
        ]);

        $seller->update([
            'status' => 'rejected',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'reject_reason' => $request->reject_reason,
        ]);

        return back()->with('success', 'Seller telah ditolak.');
    }
}