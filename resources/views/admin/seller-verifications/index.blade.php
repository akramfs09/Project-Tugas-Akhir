@extends('layouts.admin')

@section('title', 'Verifikasi Seller - Admin HousePoint')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">✅ Verifikasi Seller</h1>
        <p class="text-gray-500 mt-1">Kelola pengajuan seller</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex space-x-2 mb-6">
        <a href="?status=pending" 
           class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-white text-gray-600 border' }}">
            ⏳ Pending ({{ $counts['pending'] }})
        </a>
        <a href="?status=approved" 
           class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-white text-gray-600 border' }}">
            ✅ Disetujui ({{ $counts['approved'] }})
        </a>
        <a href="?status=rejected" 
           class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-white text-gray-600 border' }}">
            ❌ Ditolak ({{ $counts['rejected'] }})
        </a>
        <a href="?status=all" 
           class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'all' ? 'bg-blue-100 text-blue-800' : 'bg-white text-gray-600 border' }}">
            📋 Semua ({{ $counts['all'] }})
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($sellers->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No HP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($sellers as $index => $seller)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $sellers->firstItem() + $index }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                {{ $seller->user->customerProfile->nama_lengkap ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $seller->user->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $seller->no_hp }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $seller->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm">{!! $seller->status_badge !!}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.seller-verifications.show', $seller) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Lihat Detail →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4 border-t">
                {{ $sellers->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <p>Tidak ada data verifikasi seller.</p>
            </div>
        @endif
    </div>
</div>
@endsection