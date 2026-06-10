@extends('layouts.dashboard')

@section('title', 'Kelola Volume & Edisi')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Form Tambah Edisi -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 h-fit">
        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Buat Edisi Baru</h2>
        
        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-700 text-xs p-3 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ route('editor.issues.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Volume</label>
                <input type="number" name="volume" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Contoh: 1">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor (Issue)</label>
                <input type="number" name="number" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Contoh: 2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Terbit</label>
                <input type="number" name="year" required value="{{ date('Y') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm transition">
                Simpan Edisi Baru
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Edisi -->
    <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Daftar Volume & Edisi</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs font-semibold uppercase border-b border-gray-200">
                        <th class="py-3 px-4">Volume / Nomor</th>
                        <th class="py-3 px-4">Tahun</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($issues as $issue)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-bold text-gray-800">Volume {{ $issue->volume }}, No. {{ $issue->number }}</td>
                            <td class="py-3 px-4">{{ $issue->year }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded-full">Aktif</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-gray-400">Belum ada edisi jurnal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection