<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="bg-gradient-to-br from-blue-400 to-cyan-500 p-2 rounded-xl shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Rekapan Absen Karyawan') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filter -->
            <div class="bg-white p-6 rounded-2xl shadow-xl border-2 border-cyan-200">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-2xl">🔍</span>
                    <span class="font-bold text-cyan-800 text-lg">Cari Data Absensi</span>
                </div>
                <form method="GET" action="{{ route('rekapan.index') }}" class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-gray-700 mb-1">📅 Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                            class="w-full border-2 border-cyan-300 rounded-xl px-4 py-3 bg-white focus:ring-4 focus:ring-cyan-200 focus:border-cyan-500 text-gray-800 font-medium">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-gray-700 mb-1">📅 Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                            class="w-full border-2 border-cyan-300 rounded-xl px-4 py-3 bg-white focus:ring-4 focus:ring-cyan-200 focus:border-cyan-500 text-gray-800 font-medium">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-gray-700 mb-1">👥 Karyawan</label>
                        <select name="user_id"
                            class="w-full border-2 border-cyan-300 rounded-xl px-4 py-3 bg-white focus:ring-4 focus:ring-cyan-200 focus:border-cyan-500 text-gray-800 font-medium">
                            <option value="">Semua Karyawan</option>
                            @foreach ($karyawans as $karyawan)
                                <option value="{{ $karyawan->id }}"
                                    {{ request('user_id') == $karyawan->id ? 'selected' : '' }}>
                                    {{ $karyawan->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                        class="bg-cyan-600 hover:bg-cyan-700 text-white px-8 py-3 rounded-xl font-bold flex items-center gap-2 shadow-md transition duration-200">
                        <span class="text-xl">🔎</span>
                        <span class="text-lg">Cari</span>
                    </button>
                </form>
            </div>

            <!-- Export Button -->
            <div class="flex justify-end">
                <a href="{{ route('rekapan.export', ['tanggal_mulai' => request('tanggal_mulai'), 'tanggal_akhir' => request('tanggal_akhir'), 'user_id' => request('user_id')]) }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-4 rounded-2xl shadow-xl inline-flex items-center gap-3 hover:shadow-2xl transition-all transform hover:scale-105">
                    <span class="text-2xl">📥</span>
                    <span class="text-lg">Download Export</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </a>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border-2 border-gray-100">
                <div class="bg-cyan-700 px-6 py-5">
                    <div class="flex items-center gap-3 text-white">
                        <span class="text-2xl">📋</span>
                        <span class="font-bold text-xl">Riwayat Absensi Karyawan</span>
                    </div>
                </div>
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">#️⃣</span>
                                    No
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">👤</span>
                                    Nama
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">📆</span>
                                    Tanggal
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🕐</span>
                                    Jam Masuk
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🏃</span>
                                    Jam Pulang
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">✅</span>
                                    Status
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rekapan as $index => $item)
                            <tr class="hover:bg-cyan-50 transition-all">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-600">
                                    {{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">
                                    <div class="flex items-center gap-2">
                                        <span>👨‍💼</span>
                                        {{ $item->user->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">
                                    <div class="flex items-center gap-2">
                                        <span>📅</span>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                    @if ($item->jam_masuk)
                                        <div
                                            class="flex items-center gap-2 {{ $item->jam_masuk > $jamMasukBatas ? 'text-red-600' : 'text-green-600' }}">
                                            @if ($item->jam_masuk > $jamMasukBatas)
                                                <span class="text-xl">😱</span>
                                            @else
                                                <span class="text-xl">😎</span>
                                            @endif
                                            {{ $item->jam_masuk }}
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">
                                    @if ($item->jam_pulang)
                                        <div class="flex items-center gap-2">
                                            <span>👋</span>
                                            {{ $item->jam_pulang }}
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($item->jam_masuk)
                                        <span
                                            class="inline-flex items-center gap-1 px-4 py-2 rounded-full text-sm font-bold bg-green-100 text-green-800 border-2 border-green-300">
                                            🎉 Hadir
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-4 py-2 rounded-full text-sm font-bold bg-red-100 text-red-800 border-2 border-red-300">
                                            😢 Tidak Hadir
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-6xl mb-4">🤔</span>
                                        <p class="text-gray-600 text-xl font-bold">Tidak ada data</p>
                                        <p class="text-gray-400 text-sm mt-2">Silakan pilih filter untuk melihat
                                            rekapan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
