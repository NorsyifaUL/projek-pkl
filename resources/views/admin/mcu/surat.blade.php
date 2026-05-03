<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar MCU</title>

    <style>
        @page {
            size: A4;
            margin: 2.5cm 2.5cm 2.5cm 2.5cm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.6;
        }

        /* ===== KOP SURAT ===== */
        .kop {
            width: 100%;
            border-bottom: 3px solid black;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-table td {
            vertical-align: middle;
        }

        .kop-logo {
            width: 90px;
        }

        .kop-logo img {
            width: 90px;
        }

        .kop-text {
            text-align: left;
            padding-left: 15px;
        }

        .kop-text h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }

        .kop-text p {
            margin: 2px 0;
            font-size: 11pt;
        }

        /* ===== JUDUL ===== */
        .judul {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }

        .nomor {
            text-align: center;
            margin-bottom: 20px;
        }

        /* ===== ISI ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 6px;
            text-align: center;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 40px;
            text-align: right;
        }

        .catatan {
            margin-top: 25px;
            font-size: 10pt;
        }
    </style>
</head>

<body>

    <!-- KOP SURAT -->
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    <img src="{{ public_path('Logo PT.PBB.png') }}">
                </td>
                <td class="kop-text">
                    <h2>JULONG GROUP</h2>
                    <p><b>PT. PUTRA BANGUN BERSAMA</b></p>
                    <p>NUNGKI ESTATE</p>
                    <p><i>Perkebunan Kelapa Sawit</i></p>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL -->
    <div class="judul">
        MEDICAL CHECK UP
    </div>

    <div class="nomor">
        No: {{ $mcu->nomor_surat }}
    </div>

    <!-- ISI SURAT -->
    <p>
        Kepada Yth : <br>
        Klinik PT. Putra Bangun Bersama <br>
        Di <b>Tempat</b>
    </p>

    <p>
        Dengan hormat, <br>
        Sehubungan dengan adanya penerimaan karyawan baru di
        PT. Putra Bangun Bersama Estate {{ $mcu->pelamar->estate }},
        maka dengan ini kami mohon dilakukan pemeriksaan kesehatan
        <i>(Medical Check Up)</i> terhadap karyawan / calon karyawan atas nama:
    </p>

    <!-- TABEL DATA -->
    <table>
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
                <td>{{ $mcu->pelamar->umur }} Th</td>
                <td>{{ $mcu->pelamar->jabatan }}</td>
                <td>{{ $mcu->pelamar->afdeling }} / {{ $mcu->pelamar->estate }}</td>
                <td>{{ $mcu->pelamar->status }}</td>
                <td>{{ $mcu->pelamar->kemandoran ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <p>
        Demikian surat ini kami sampaikan, atas perhatian dan kerjasamanya
        kami ucapkan terima kasih.
    </p>

    <!-- TANDA TANGAN -->
    <div class="footer">
        <p>
            Barito Kuala, {{ now()->translatedFormat('d F Y') }} <br>
            Hormat Kami,
        </p>

        <br><br><br>

        <p>
            <b>Ryan Adi Saputro</b><br>
            HRD
        </p>
    </div>

    <!-- CATATAN -->
    <div class="catatan">
        <b>Catatan:</b><br>
        Hasil pemeriksaan kesehatan harap dikirimkan secara tertutup ke HRD.
    </div>

</body>
</html>
