<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>KHS - {{ $mahasiswa->nama }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 40px;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo {
            float: left;
            width: 80px;
            height: 80px;
        }
        .institution {
            text-align: center;
            font-size: 18px;
            line-height: 1.5;
        }
        .clear {
            clear: both;
        }
        .info {
            margin-top: 30px;
            font-size: 14px;
        }
        .info p {
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 14px;
        }
        th {
            background-color: #f0f0f0;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        td.left {
            text-align: left;
        }
        .footer {
            margin-top: 40px;
            font-size: 13px;
            text-align: right;
        }
        .debug {
            background-color: #ffe6e6;
            border: 1px solid #red;
            padding: 10px;
            margin: 10px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="header">
        {{-- Logo bisa di-comment dulu jika file tidak ada --}}
        {{-- <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo"> --}}
        <div class="institution">
            <strong>POLITEKNIK NEGERI SRIWIJAYA</strong><br>
            Jl. Srijaya Negara, Bukit Besar, Palembang<br>
            Website: www.polsri.ac.id | Telp: (0711) 353414
        </div>
        <div class="clear"></div>
        <hr>
        <h3>Kartu Hasil Studi (KHS)</h3>
    </div>

    <div class="info">
        <p><strong>Nama:</strong> {{ $mahasiswa->nama ?? 'Data tidak tersedia' }}</p>
        <p><strong>NIM:</strong> {{ $mahasiswa->nim ?? 'Data tidak tersedia' }}</p>
        <p><strong>Program Studi:</strong> {{ $mahasiswa->prodi ?? 'Data tidak tersedia' }}</p>
        <p><strong>Kelas:</strong> {{ $mahasiswa->kelas ?? 'Data tidak tersedia' }}</p>
        <p><strong>Tahun Masuk:</strong> {{ $mahasiswa->tahun_masuk ?? 'Data tidak tersedia' }}</p>
    </div>

    {{-- Debug info - comment out setelah selesai debugging --}}
    {{-- 
    <div class="debug">
        <strong>Debug Info:</strong><br>
        Total Nilai: {{ $nilai->count() }}<br>
        @foreach($nilai as $n)
            Nilai ID: {{ $n->id ?? 'N/A' }} | 
            Mata Kuliah: {{ $n->mataKuliah->nama ?? 'NULL' }} | 
            SKS: {{ $n->mataKuliah->sks ?? 'NULL' }}<br>
        @endforeach
    </div>
    --}}

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Nilai Angka</th>
                <th>Nilai Huruf</th>
                <th>Bobot</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalSks = 0;
                $totalBobot = 0;
                $counter = 1;
            @endphp

            @if($nilai && $nilai->count() > 0)
                @foreach ($nilai as $n)
                    @php
                        // Pastikan mata kuliah ter-load
                        $mataKuliah = $n->mataKuliah ?? null;
                        $namaMatkul = $mataKuliah ? $mataKuliah->nama : 'Mata kuliah tidak ditemukan';
                        $sks = $mataKuliah ? (int) $mataKuliah->sks : 0;
                        
                        // Hitung nilai
                        $angka = (float) ($n->nilai_angka ?? 0);
                        $huruf = match(true) {
                            $angka >= 85 => 'A',
                            $angka >= 70 => 'B',
                            $angka >= 60 => 'C',
                            $angka >= 50 => 'D',
                            default => 'E',
                        };
                        $bobot = match($huruf) {
                            'A' => 4,
                            'B' => 3,
                            'C' => 2,
                            'D' => 1,
                            'E' => 0,
                        };
                        
                        // Akumulasi total
                        $totalSks += $sks;
                        $totalBobot += $bobot * $sks;
                    @endphp
                    <tr>
                        <td>{{ $counter++ }}</td>
                        <td class="left">{{ $namaMatkul }}</td>
                        <td>{{ $sks }}</td>
                        <td>{{ number_format($angka, 1) }}</td>
                        <td>{{ $huruf }}</td>
                        <td>{{ $bobot }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" style="text-align: center; font-style: italic;">
                        Tidak ada data nilai untuk mahasiswa ini
                    </td>
                </tr>
            @endif
        </tbody>
        <tfoot>
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td colspan="2"><strong>Total</strong></td>
                <td><strong>{{ $totalSks }}</strong></td>
                <td colspan="2"><strong>IPK: {{ $totalSks > 0 ? number_format($totalBobot / $totalSks, 2) : '0.00' }}</strong></td>
                <td><strong>{{ number_format($totalBobot, 1) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Palembang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p><strong>Ketua Program Studi</strong></p>
        <br><br><br>
        <p><strong>Dani Maulana</strong></p>
        <p>NIP. 062340833085</p>
    </div>

</body>
</html>