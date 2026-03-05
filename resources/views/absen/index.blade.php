<script>
    function getLocationAndSubmit(formId) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {

                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;

                document.getElementById(formId).submit();

            }, function(error) {
                alert("Gagal mengambil lokasi. Aktifkan GPS ya.");
            });
        } else {
            alert("Browser tidak mendukung GPS.");
        }
    }
</script>
<script>
    function updateClock() {
        const now = new Date();

        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        const tanggal = now.toLocaleDateString('id-ID', options);
        const jam = now.toLocaleTimeString('id-ID');

        document.getElementById('tanggalHariIni').innerHTML = "📅 " + tanggal;
        document.getElementById('jamSekarang').innerHTML = "🕒 " + jam;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>


<x-app-layout>


    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">


                            <h1 class="text-lg font-semibold mb-4">Absensi Hari Ini</h1>
                            <div class="mb-4 text-indigo-600 font-bold">
                                <div id="tanggalHariIni" class="text-m"></div>
                                <div id="jamSekarang" class="text-xl font-bold "></div>
                            </div>
                            @if (!$todayAbsen)




                                <form id="absenForm" action="{{ route('absen.masuk') }}" method="POST">
                                    @csrf
                                    @if (session('error'))
                                        <div class="bg-red-600 text-white px-4 py-3 rounded-lg mb-4 shadow-md">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    @if (session('success'))
                                        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                    <input type="hidden" name="latitude" id="latitude">
                                    <input type="hidden" name="longitude" id="longitude">
                                    <button type="button" onclick="getLocationAndSubmit('absenForm')"
                                        style="background-color:#2563eb; color:white; padding:12px 20px; border-radius:10px;">
                                        Absen Masuk
                                    </button>

                                </form>
                            @else
                                <div class="space-y-3">
                                    <p class="text-gray-700">
                                        <span class="font-semibold">Jam Masuk:</span>
                                        {{ $todayAbsen->jam_masuk }}
                                    </p>

                                    @if (!$todayAbsen->jam_pulang)
                                        <form action="{{ route('absen.pulang') }}" method="POST">
                                            @csrf
                                            <button
                                                class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded-xl transition">
                                                Absen Pulang
                                            </button>
                                        </form>
                                    @else
                                        <p class="text-gray-700">
                                            <span class="font-semibold">Jam Pulang:</span>
                                            {{ $todayAbsen->jam_pulang }}
                                        </p>

                                        <div
                                            class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                                            Kamu sudah menyelesaikan absensi hari ini 🎉
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <h3 class="text-lg font-semibold mb-4">Riwayat Absensi</h3>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Tanggal
                                            </th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Jam
                                                Masuk</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Jam
                                                Pulang</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @forelse ($riwayat as $r)
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-4 py-3 text-sm text-gray-700">
                                                    {{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-700">
                                                    {{ $r->jam_masuk ?? '-' }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-700">
                                                    {{ $r->jam_pulang ?? '-' }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                                    Belum ada riwayat absensi.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>



    <div class="py-7">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
