@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 h-fit">
        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Registrasi Akun Internal</h2>
        <p class="text-xs text-gray-500 mb-4">Gunakan form ini untuk mendaftarkan Editor, Reviewer, atau Admin/IT Support baru.</p>

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-700 text-xs p-3 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap & Gelar</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Institusi / Afiliasi</label>
                <input type="text" name="affiliation" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Contoh: STKIP PGRI Pacitan">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Aktif</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi Akses</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Hak Akses Sistem (Role)</label>
                <select name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 outline-none">
                    <option value="editor">Editor (Ketua/Sekretaris)</option>
                    <option value="reviewer">Reviewer (Mitra Bebestari)</option>
                    <option value="admin">Admin (IT Support)</option>
                    <option value="author">Author (Penulis Biasa)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2 rounded-lg text-sm transition">
                Buat Akun
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Daftar Pengguna Sistem</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs font-semibold uppercase border-b border-gray-200">
                        <th class="py-3 px-4">Nama Pengguna</th>
                        <th class="py-3 px-4">Institusi</th>
                        <th class="py-3 px-4 text-center">Hak Akses</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <span class="font-bold text-gray-900 block">{{ $user->name }}</span>
                                <span class="text-xs text-gray-500">{{ $user->email }}</span>
                            </td>
                            <td class="py-3 px-4 text-gray-700">{{ $user->affiliation }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($user->role === 'admin')
                                    <span class="bg-purple-100 text-purple-800 text-xs font-bold px-2.5 py-1 rounded-md uppercase">Admin</span>
                                @elseif($user->role === 'editor')
                                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded-md uppercase">Editor</span>
                                @elseif($user->role === 'reviewer')
                                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-1 rounded-md uppercase">Reviewer</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 text-xs font-bold px-2.5 py-1 rounded-md uppercase">Author</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection