<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Data Dosen - PDDikti</title>
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <style>
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e5e7eb !important;
            border-radius: 0.375rem !important;
            padding: 0.4rem 0.75rem !important;
            margin-bottom: 0.5rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #2563eb !important;
            color: white !important;
            border: 1px solid #2563eb !important;
            border-radius: 0.375rem;
        }
        /* Style Tombol Excel Premium Hijau khas Microsoft Excel */
        .dt-button {
            background: #16a34a !important; /* Warna hijau hijau */
            border: 1px solid #15803d !important;
            border-radius: 0.375rem !important;
            padding: 0.4rem 1rem !important;
            font-size: 0.875rem !important;
            color: white !important;
            font-weight: 600 !important;
            transition: all 0.2s;
            cursor: pointer;
        }
        .dt-button:hover {
            background: #15803d !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .dt-buttons {
            margin-bottom: 1rem !important;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-6">

    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Pencarian Data Dosen PDDikti</h1>
        
        <div class="flex flex-col sm:flex-row gap-2 justify-center mb-8">
            <input type="text" id="keyword" placeholder="Masukkan nama dosen atau NIDN..." 
                   class="w-full sm:w-96 px-4 py-2 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button id="btnCari" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow transition duration-200 cursor-pointer">
                Cari Dosen
            </button>
        </div>

        <div id="loading" class="hidden text-center text-gray-600 my-6">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-500 border-t-transparent mb-2"></div>
            <p class="animate-pulse">Sedang sinkronisasi data dengan PDDikti...</p>
        </div>

        <div id="errorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6"></div>

        <div id="hasilPencarian" class="hidden space-y-8">
            
          

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <div class="bg-blue-600 px-4 py-3 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-white">Profil & Biodata Resmi Dosen</h2>
        <span id="dosenStatus" class="px-2 py-0.5 text-xs font-bold rounded-full bg-white text-blue-600 uppercase">-</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 p-4 bg-gray-50/50">
        <div class="p-2 bg-white rounded border border-gray-100 lg:col-span-2">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Nama Lengkap</strong> 
            <span id="dosenNama" class="font-bold text-gray-800 text-base">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100">
            <strong class="text-gray-500 block text-xs uppercase font-bold">NIDN / NUPTK</strong> 
            <span id="dosenNidn" class="font-medium text-gray-800">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Jenis Kelamin</strong> 
            <span id="dosenJk" class="font-medium text-gray-800">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100 lg:col-span-2">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Perguruan Tinggi</strong> 
            <span id="dosenPt" class="font-medium text-gray-800">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100 lg:col-span-2">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Program Studi</strong> 
            <span id="dosenProdi" class="font-medium text-gray-800">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Jabatan Akademik</strong> 
            <span id="dosenJabatan" class="font-semibold text-blue-700">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Pendidikan Tertinggi</strong> 
            <span id="dosenPendidikan" class="font-semibold text-gray-800">-</span>
        </div>
        <div class="p-2 bg-white rounded border border-gray-100 lg:col-span-2">
            <strong class="text-gray-500 block text-xs uppercase font-bold">Ikatan Kerja</strong> 
            <span id="dosenIkatan" class="font-medium text-gray-800">-</span>
        </div>
    </div>
</div>

            <div>
                <h2 class="text-xl font-bold text-gray-700 mb-3 border-l-4 border-emerald-500 pl-2">Karya Ilmiah / Publikasi</h2>
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm p-4">
                    <table id="dtKarya" class="display min-w-full text-sm text-gray-700">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="w-12 text-center">No</th>
                                <th class="text-left">Judul Karya / Publikasi</th>
                                <th class="w-24 text-center">Tahun</th>
                            </tr>
                        </thead>
                        <tbody id="tabelKarya"></tbody>
                    </table>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-700 mb-3 border-l-4 border-amber-500 pl-2">Riwayat Mengajar</h2>
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm p-4">
                    <table id="dtMengajar" class="display min-w-full text-sm text-gray-700">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="w-12 text-center">No</th>
                                <th class="text-left">Kode MK</th>
                                <th class="text-left">Mata Kuliah</th>
                                <th class="w-24 text-left">Kelas</th>
                                <th class="w-40 text-center">Semester</th>
                            </tr>
                        </thead>
                        <tbody id="tabelMengajar"></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        let tableKaryaInstance = null;
        let tableMengajarInstance = null;

        document.getElementById('btnCari').addEventListener('click', function() {
            const keyword = document.getElementById('keyword').value.trim();
            const loading = document.getElementById('loading');
            const hasilPencarian = document.getElementById('hasilPencarian');
            const errorMessage = document.getElementById('errorMessage');
            
            if (!keyword) {
                alert('Silakan masukkan nama dosen atau NIDN terlebih dahulu!');
                return;
            }

            if (tableKaryaInstance) { tableKaryaInstance.destroy(); }
            if (tableMengajarInstance) { tableMengajarInstance.destroy(); }

            loading.classList.remove('hidden');
            hasilPencarian.classList.add('hidden');
            errorMessage.classList.add('hidden');
            document.getElementById('tabelKarya').innerHTML = '';
            document.getElementById('tabelMengajar').innerHTML = '';

            fetch(`/cari-dosen-api?keyword=${encodeURIComponent(keyword)}`) 
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw new Error(err.message || 'Gagal memuat data'); });
                    }
                    return response.json();
                })
                .then(data => {
                    loading.classList.add('hidden');
                    hasilPencarian.classList.remove('hidden');

                    // 1. ISI BIODATA DOSEN
                    const prof = data.profile || {};

                    document.getElementById('dosenNama').innerText = prof.nama_dosen || data.dosen.nama || '-';
                    document.getElementById('dosenNidn').innerText = data.dosen.nidn || data.dosen.nuptk || '-';
                    document.getElementById('dosenPt').innerText = prof.nama_pt || data.dosen.nama_pt || '-';
                    document.getElementById('dosenProdi').innerText = prof.nama_prodi || data.dosen.nama_prodi || '-';

                    // Data baru dari $profile
                    document.getElementById('dosenJk').innerText = prof.jenis_kelamin || '-';
                    document.getElementById('dosenJabatan').innerText = prof.jabatan_akademik || 'Tidak Ada';
                    document.getElementById('dosenPendidikan').innerText = prof.pendidikan_tertinggi || '-';
                    document.getElementById('dosenIkatan').innerText = prof.status_ikatan_kerja || '-';

                    // Mengatur warna badge Status Aktivitas (Aktif / Tidak Aktif)
                    const statusBadge = document.getElementById('dosenStatus');
                    const statusTeks = prof.status_aktivitas || 'Tidak Aktif';
                    statusBadge.innerText = statusTeks;

                    if (statusTeks.toLowerCase() === 'aktif') {
                        statusBadge.className = "px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 uppercase border border-emerald-200";
                    } else {
                        statusBadge.className = "px-2.5 py-0.5 text-xs font-bold rounded-full bg-red-100 text-red-800 uppercase border border-red-200";
                    }

                    // 2. GENERATE ROW KARYA ILMIAH
                    const tabelKarya = document.getElementById('tabelKarya');
                    if (data.karya_ilmiah && data.karya_ilmiah.length > 0) {
                        data.karya_ilmiah.forEach((karya, index) => {
                            const judulKarya = karya.judul_kegiatan || karya.judul || '-';
                            const tahunKarya = karya.tahun_kegiatan || karya.tahun || '-';
                            const jenisKarya = karya.jenis_kegiatan || '';

                            const row = `
                                <tr>
                                    <td class="text-center">${index + 1}</td>
                                    <td>
                                        <div class="font-medium text-gray-800">${judulKarya}</div>
                                        ${jenisKarya ? `<span class="inline-block text-xs text-emerald-600 bg-emerald-50 px-1.5 rounded mt-0.5">${jenisKarya}</span>` : ''}
                                    </td>
                                    <td class="text-center text-gray-500 font-medium">${tahunKarya}</td>
                                </tr>
                            `;
                            tabelKarya.insertAdjacentHTML('beforeend', row);
                        });
                    }

                    // 3. GENERATE ROW RIWAYAT MENGAJAR
                    const tabelMengajar = document.getElementById('tabelMengajar');
                    if (data.pengalaman_mengajar && data.pengalaman_mengajar.length > 0) {
                        data.pengalaman_mengajar.forEach((ajar, index) => {
                            const kodeMatkul = ajar.kode_matkul || '-';
                            const namaMatkul = ajar.nama_matkul || '-';
                            const namaKelas  = ajar.nama_kelas || '-';
                            const semester   = ajar.nama_semester || '-';

                            const row = `
                                <tr>
                                    <td class="text-center">${index + 1}</td>
                                    <td class="font-mono text-xs text-gray-500">${kodeMatkul}</td>
                                    <td class="font-medium text-gray-800">${namaMatkul}</td>
                                    <td class="text-gray-600">${namaKelas}</td>
                                    <td class="text-center text-gray-500">${semester}</td>
                                </tr>
                            `;
                            tabelMengajar.insertAdjacentHTML('beforeend', row);
                        });
                    }

                    // 4. PEMASANGAN DATATABLES + TOMBOL EXPORT EXCEL (.xlsx)
                    tableKaryaInstance = $('#dtKarya').DataTable({
    "dom": 'Bfrtip', 
    "pageLength": 5,
    "buttons": [
        {
            extend: 'excelHtml5',
            text: 'Export to Excel',
            title: `Karya Ilmiah - ${data.dosen.nama || 'Dosen'}`,
            // Tambahkan exportOptions di bawah ini untuk merapikan hasil Excel
            exportOptions: {
                format: {
                    body: function ( dataHtml, row, column, node ) {
                        // Hanya lakukan manipulasi ini pada kolom ke-1 (Kolom Judul Karya)
                        if (column === 1) {
                            // 1. Buat element virtual untuk membaca text dengan mudah
                            let div = document.createElement('div');
                            div.innerHTML = dataHtml;
                            
                            // 2. Ambil teks dari judul utama (div pertama)
                            let judulText = div.querySelector('.font-medium') ? div.querySelector('.font-medium').innerText.trim() : '';
                            
                            // 3. Ambil teks jenis karya (span) jika ada
                            let jenisText = div.querySelector('span') ? div.querySelector('span').innerText.trim() : '';
                            
                            // 4. Gabungkan menjadi satu string bersih tanpa HTML (Contoh: "Judul Karya [Jenis: Prosiding]")
                            if (jenisText) {
                                return judulText + ' (' + jenisText + ')';
                            }
                            return judulText;
                        }
                        
                        // Kolom lainnya (No dan Tahun) biarkan apa adanya
                        return dataHtml;
                    }
                }
            }
        }
    ],
    "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" }
});

                    tableMengajarInstance = $('#dtMengajar').DataTable({
                        "dom": 'Bfrtip',
                        "pageLength": 5,
                        "buttons": [
                            {
                                extend: 'excelHtml5', // Berubah ke Excel
                                text: 'Export to Excel',
                                title: `Riwayat Mengajar - ${data.dosen.nama || 'Dosen'}`
                            }
                        ],
                        "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" }
                    });

                })
                .catch(error => {
                    loading.classList.add('hidden');
                    errorMessage.classList.remove('hidden');
                    errorMessage.innerHTML = `<strong>Error:</strong> ${error.message}`;
                    console.error(error);
                });
        });
    </script>
</body>
</html>