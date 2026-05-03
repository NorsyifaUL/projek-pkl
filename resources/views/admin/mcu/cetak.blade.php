<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Medical Check Up</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            margin: 40px;
        }

        .judul {
            text-align: center;
            margin: 20px 0;
            font-weight: bold;
        }

        /* TABEL DATA SAJA */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .table-data,
        .table-data th,
        .table-data td {
            border: 1px solid #000;
        }

        .table-data th,
        .table-data td {
            padding: 6px;
            text-align: center;
        }

        .ttd {
            margin-top: 50px;
            width: 240px;       /* lebar blok tanda tangan */
            margin-left: auto; /* dorong ke kanan */
            text-align: left;  /* teks rata kiri */
        }
    </style>
</head>
<body>

{{-- ================= KOP SURAT ================= --}}
<table width="100%" cellspacing="0" cellpadding="0"
       style="border-collapse:collapse; border:none; border-bottom:3px solid #000; padding-bottom:8px;">
    <tr>
        {{-- LOGO --}}
        <td width="20%" style="border:none; vertical-align:middle; text-align:left;">
            <img src="{{ public_path('Logo PT. PBB.png') }}"
                 style="width:100px; display:block;">
        </td>

        {{-- JUDUL --}}
        <td width="95%" style="border:none; vertical-align:middle; text-align:left;">
            <div style="font-size:14px; font-style:italic; font-weight:bold;">
                JULONG GROUP
            </div>

            <div style="font-size:15px; font-weight:bold; text-decoration:underline; margin:2px 0;">
                PT. PUTRA BANGUN BERSAMA
            </div>

            <div style="font-size:13px; font-weight:bold;">
                NUNGKI ESTATE
            </div>

            <div style="font-size:12px; font-style:italic;">
                Perkebunan Kelapa Sawit
            </div>
        </td>
    </tr>
</table>

{{-- ================= JUDUL ================= --}}
<div class="judul">
    MEDICAL CHECK UP<br>
    No: {{ $mcu->nomor_surat ?? '-' }}
</div>

{{-- ================= ISI SURAT ================= --}}
<p>
    Kepada Yth:<br>
    Klinik PT. Putra Bangun Bersama<br>
    Di <u>Tempat</u>
</p>

<p>
    Dengan hormat,<br>
    Sehubungan dengan adanya penerimaan karyawan baru di
    PT. Putra Bangun Bersama Estate <strong>{{ $mcu->pelamar->estate ?? '-' }}</strong>,
    maka dengan ini kami mohon dilakukan pemeriksaan kesehatan
    <strong>Medical Check Up</strong> karyawan/calon karyawan *)atas nama:
</p>

{{-- ================= TABEL DATA ================= --}}
<table class="table-data">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jabatan</th>
            <th>Afdeling / Estate</th>
            <th>Status</th>
            <th>Kemandoran</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>{{ $mcu->pelamar->nama }}</td>
            <td>{{ $mcu->pelamar->umur ?? '-' }} Th</td>
            <td>{{ $mcu->pelamar->jabatan ?? '-' }}</td>
            <td>{{ $mcu->afdeling ?? '-' }} / {{ $mcu->pelamar->estate ?? '-' }}</td>
            <td>PHL</td>
            <td>{{ $mcu->pelamar->kemandoran ?? '-' }}</td>
        </tr>
    </tbody>
</table>

<p>
    Demikian hal ini kami sampaikan, atas kerjasamanya kami ucapkan terima kasih.
</p>

{{-- ================= TTD ================= --}}
<div class="ttd">
    Barito Kuala,
    {{ \Carbon\Carbon::parse($mcu->tanggal_mcu)->translatedFormat('d F Y') }}<br>
    Hormat Kami,<br><br><br><br><br>

    <strong><u>Ryan Adi Saputro</u></strong><br>
    HRD
    </div>
</div>

<p style="margin-top:30px;">
    <strong>Note:</strong><br>
    Hasil pemeriksaan kesehatan harap dikirimkan secara tertutup ke HRD.<br>
    *) Coret salah satu
</p>

</body>
</html>
