@extends('layouts.admin')

@section('title', 'Detail Verifikasi Seller - Admin HousePoint')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.seller-verifications.index') }}" 
           class="text-gray-600 hover:text-blue-600 text-sm">
            ← Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Informasi Seller</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500">Nama Lengkap</label>
                        <p class="text-sm font-medium text-gray-800">{{ $seller->user->customerProfile->nama_lengkap ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Email</label>
                        <p class="text-sm font-medium text-gray-800">{{ $seller->user->email }}</p>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Nomor HP</label>
                        <p class="text-sm font-medium text-gray-800">{{ $seller->no_hp }}</p>
                    </div>
                    @if($seller->rekening)
                    <div>
                        <label class="text-xs text-gray-500">Rekening</label>
                        <p class="text-sm font-medium text-gray-800">{{ $seller->rekening }}</p>
                    </div>
                    @endif
                    <div>
                        <label class="text-xs text-gray-500">Tanggal Daftar</label>
                        <p class="text-sm font-medium text-gray-800">{{ $seller->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Status</label>
                        <p class="text-sm">{!! $seller->status_badge !!}</p>
                    </div>
                    @if($seller->verified_by)
                    <div>
                        <label class="text-xs text-gray-500">Diverifikasi Oleh</label>
                        <p class="text-sm font-medium text-gray-800">{{ $seller->verifier->name ?? 'ID: '.$seller->verified_by }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">🖼️ Dokumen Verifikasi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-600 mb-2 block">KTP</label>
                        <div class="border rounded-lg overflow-hidden bg-gray-100">
                            <img src="{{ $ktpUrl }}" alt="KTP" class="w-full h-64 object-contain">
                        </div>
                        <a href="{{ $ktpUrl }}" target="_blank" class="text-blue-600 text-sm mt-2 inline-block">Lihat Full →</a>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600 mb-2 block">Selfie</label>
                        <div class="border rounded-lg overflow-hidden bg-gray-100">
                            <img src="{{ $selfieUrl }}" alt="Selfie" class="w-full h-64 object-contain">
                        </div>
                        <a href="{{ $selfieUrl }}" target="_blank" class="text-blue-600 text-sm mt-2 inline-block">Lihat Full →</a>
                    </div>
                </div>
            </div>

            @if($seller->isPending())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">⚡ Aksi Verifikasi</h3>
                
                <div class="flex space-x-3 mb-4">
                    <form method="POST" action="{{ route('admin.seller-verifications.approve', $seller) }}" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full bg-green-600 text-white py-2.5 rounded-lg hover:bg-green-700 transition-all font-medium">
                            ✅ Approve
                        </button>
                    </form>

                    <button type="button" onclick="document.getElementById('rejectForm').classList.toggle('hidden')"
                            class="flex-1 bg-red-600 text-white py-2.5 rounded-lg hover:bg-red-700 transition-all font-medium">
                        ❌ Reject
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.seller-verifications.reject', $seller) }}" id="rejectForm" class="hidden">
                    @csrf
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="reject_reason" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-transparent"
                              placeholder="Jelaskan alasan penolakan..." required></textarea>
                    <button type="submit" 
                            class="mt-2 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                        Kirim Penolakan
                    </button>
                </form>
            </div>
            @endif

            @if($seller->isApproved() || $seller->isRejected())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">📝 Detail Verifikasi</h3>
                <p><strong>Status:</strong> {!! $seller->status_badge !!}</p>
                <p><strong>Diverifikasi pada:</strong> {{ $seller->verified_at?->format('d M Y, H:i') }}</p>
                @if($seller->reject_reason)
                <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-sm font-medium text-red-800">Alasan Penolakan:</p>
                    <p class="text-sm text-red-600">{{ $seller->reject_reason }}</p>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection