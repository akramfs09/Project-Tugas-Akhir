@extends('layouts.admin')

@section('title', 'Kelola Admin - HousePoint')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">👤 Kelola Admin</h1>
            <p class="text-gray-500 mt-1">Manajemen akun admin platform</p>
        </div>
        <a href="{{ route('admin.admins.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all font-medium text-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Admin
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($admins->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Divisi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No HP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($admins as $index => $admin)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $admins->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $admin->adminProfile->nama_lengkap ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $admin->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $admin->adminProfile->divisi ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $admin->adminProfile->jabatan ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($admin->isSuperAdmin())
                                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-medium">Super Admin</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium">Admin</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $admin->adminProfile->no_hp ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($admin->id !== auth()->id())
                                        <form method="POST" 
                                              action="{{ route('admin.admins.destroy', $admin) }}"
                                              onsubmit="return confirm('Yakin hapus admin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-800 font-medium transition-colors">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t">
                {{ $admins->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-2xl text-gray-400"></i>
                </div>
                <p class="text-gray-500">Tidak ada data admin.</p>
            </div>
        @endif
    </div>
</div>
@endsection