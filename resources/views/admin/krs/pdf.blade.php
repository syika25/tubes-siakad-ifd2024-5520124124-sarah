<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>KRS {{ $mahasiswa->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body { 
            font-family: DejaVu Sans, Arial, sans-serif; 
            font-size: 12px; 
            color: #333;
            padding: 40px 50px;
            line-height: 1.6;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            padding-bottom: 20px;
            border-bottom: 3px solid #1e40af; 
        }
        .header h1 { 
            color: #1e40af; 
            font-size: 22px; 
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .header p { 
            color: #666; 
            font-size: 11px; 
        }
        .info-box { 
            background: #f8fafc; 
            padding: 20px 25px; 
            border-radius: 8px;
            border-left: 5px solid #1e40af;
            margin-bottom: 25px;
        }
        .info-box table { 
            width: 100%; 
            border-collapse: collapse;
        }
        .info-box td { 
            padding: 6px 10px; 
            font-size: 12px; 
            vertical-align: top;
        }
        .info-box td:first-child { 
            font-weight: bold; 
            width: 150px; 
            color: #1e40af; 
        }
        .krs-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
        }
        .krs-table thead th { 
            background: #1e40af; 
            color: white; 
            padding: 12px 15px; 
            text-align: left; 
            font-size: 11px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .krs-table thead th:last-child {
            text-align: center;
            width: 80px;
        }
        .krs-table tbody td { 
            padding: 12px 15px; 
            border-bottom: 1px solid #e5e7eb; 
        }
        .krs-table tbody td:last-child {
            text-align: center;
        }
        .krs-table tbody tr:nth-child(even) { 
            background: #f9fafb; 
        }
        .total-row { 
            background: #fef3c7 !important; 
        }
        .total-row td {
            padding: 14px 15px;
            font-weight: bold;
            font-size: 13px;
        }
        .total-row td:first-child {
            text-align: right;
            color: #1e40af;
        }
        .total-row td:last-child {
            text-align: center;
            color: #059669;
            font-size: 14px;
        }
        
        /* TANDA TANGAN KIRI-KANAN */
        .signature-table {
            width: 100%;
            margin-top: 80px;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 20px;
        }
        .signature-label {
            font-size: 12px;
            color: #333;
            margin-bottom: 100px;
            line-height: 1.8;
        }
        .signature-name {
            font-weight: bold;
            font-size: 12px;
            border-top: 1.5px solid #333;
            padding-top: 10px;
            display: inline-block;
            min-width: 200px;
        }
        .signature-role {
            font-size: 11px;
            color: #666;
            margin-top: 6px;
        }

        .footer { 
            margin-top: 80px; 
            text-align: right; 
            font-size: 10px; 
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h1>KARTU RENCANA STUDI (KRS)</h1>
        <p>Sistem Informasi Akademik (SIAKAD) - Tahun Akademik 2025/2026</p>
    </div>

    <!-- INFO MAHASISWA -->
    <div class="info-box">
        <table>
            <tr>
                <td>Nama Mahasiswa</td>
                <td>: {{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <td>NPM</td>
                <td>: {{ $mahasiswa->npm }}</td>
            </tr>
            <tr>
                <td>Dosen Wali</td>
                <td>: {{ $mahasiswa->dosenWali->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d F Y, H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <!-- TABEL KRS -->
    <table class="krs-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode MK</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $i => $k)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $k->kode_matakuliah }}</td>
                <td>{{ $k->mataKuliah->nama_matakuliah }}</td>
                <td>{{ $k->mataKuliah->sks }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                    Mahasiswa belum mengambil mata kuliah.
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3">TOTAL SKS:</td>
                <td>{{ $totalSks }} SKS</td>
            </tr>
        </tfoot>
    </table>

    <!-- TANDA TANGAN: KIRI (Mahasiswa) & KANAN (Dosen Wali) -->
    <table class="signature-table">
        <tr>
            <!-- KIRI: Mahasiswa -->
            <td>
                <p class="signature-label"><br>Mahasiswa</p>
                <div class="signature-name">{{ $mahasiswa->nama }}</div>
                <div class="signature-role">NPM: {{ $mahasiswa->npm }}</div>
            </td>
            
            <!-- KANAN: Dosen Wali -->
            <td>
                <p class="signature-label">Mengetahui,<br>Dosen Wali</p>
                <div class="signature-name">{{ $mahasiswa->dosenWali->nama ?? '____________________' }}</div>
                <div class="signature-role">NIDN: {{ $mahasiswa->dosenWali->nidn ?? '-' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>