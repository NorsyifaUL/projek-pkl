<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perjanjian Kerja - PT PBB</title>
    <style>
        @page { margin: 0.7cm 1.5cm 1cm 1.5cm; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
            line-height: 1.2;
            color: #000;
        }
        
        /* Kop Surat Menggunakan Tabel agar Logo Bisa Besar & Teks Rapi */
        .kop-table {
            width: 100%;
            border-bottom: 4px double #000; /* Garis ganda sesuai template perusahaan */
            padding-bottom: 2px;
            margin-bottom: 5px;
        }
        .kop-logo-td {
            width: 120px; /* Ukuran kolom logo */
            vertical-align: middle;
        }
        .logo-besar {
            width: 110px; /* Ukuran Logo yang diperbesar */
            height: auto;
            margin-top: -5px;
        }
        .kop-text-td {
            text-align: center;
            vertical-align: middle;
        }
        .nama-pt { font-size: 20pt; font-weight: bold; margin: 0; color: #000; }
        .sub-pt { font-size: 15pt; font-weight: bold; margin: 0; }
        .alamat-pt { font-size: 8.5pt; font-style: italic; margin: 0; }

        /* Judul & Kotak Foto */
        .judul-box {
            text-align: center;
            margin: 5px 0;
            position: relative;
        }
        .judul-box .judul {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
        }
        .photo-box {
            position: absolute;
            right: 0;
            top: 0;
            width: 80px;
            height: 100px;
            border: 1.5px solid #000;
            text-align: center;
            line-height: 100px;
            font-size: 8pt;
            font-weight: bold;
        }

        /* Tabel Data Karyawan (Format Kotak-Kotak) */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin: 5px 0;
            font-size: 9pt;
        }
        .table-data td {
            /* Garis tabel dibuat samar (abu-abu muda) */
            border: 1px solid #ddd; 
            padding: 1px 4px; /* Padding diperkecil agar tabel lebih ramping */
            height: 14px;
            background-color: transparent; /* Memastikan tidak ada warna biru/abu */
        }
        .label-col { 
            width: 16%; 
            font-weight: normal; /* Menghilangkan tebal jika ada */
        }
        .sep-col { 
            width: 2%; 
            text-align: center; 
        }
        .val-col { 
            width: 32%; 
        }

        /* Ketentuan Perjanjian */
        ol.ketentuan {
            padding-left: 25px;
            text-align: justify;
            margin-top: 5px;
        }
        ol.ketentuan li { margin-bottom: 4px; }
        .sub-poin {
            list-style-type: none;
            padding-left: 15px;
            margin: 2px 0;
        }
        .sub-poin li::before { content: "- "; }

        /* Footer Halaman */
        .footer-wrapper {
            margin-top: 15px;
            width: 100%;
        }
        .footer-note {
            text-align: right;
            font-style: italic;
            font-size: 9pt;
        }
        .page-number { text-align: center; font-size: 9pt; margin-top: 5px; }

        .page-break { page-break-after: always; }
        .k3l-icon { font-weight: bold; margin-right: 5px; font-size: 12pt; }
    </style>
</head>
<body>

<table class="kop-table">
    <tr>
        <td class="kop-logo-td">
            <img src="{{ public_path('Logo PT. PBB.png') }}" class="logo-besar" alt="Logo">
        </td>
        <td class="kop-text-td">
            <div class="nama-pt">PT. PUTRA BANGUN BERSAMA</div>
            <div class="sub-pt">Perkebunan Kelapa Sawit</div>
            <div class="alamat-pt">JL. HM. Yunus Desa Simpang Nungki, Kec. Cerbon Kabupaten Barito Kuala</div>
        </td>
    </tr>
</table>

<div class="judul-box">
    <div class="photo-box">PHOTO</div>
    <br>
    <div class="judul">SURAT PERJANJIAN KERJA</div>
    <div>No: {{ $spk->nomor_spk ?? '/SPK-HRD/XI/2025' }}</div>
</div>

<p style="margin: 5px 0;">Yang bertanda-tangan di bawah ini :</p>
<table style="width: 90%; margin-bottom: 10px;">
    <tr>
        <td width="20%">I. Nama</td>
        <td width="3%">:</td>
        <td><strong>Ryan Adi Saputro</strong></td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>Asisten HRD</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>JL. HM. Yunus Desa Simpang Nungki Cerbon Kabupaten Barito Kuala</td>
    </tr>
</table>

<p>Bertindak untuk dan atas nama <strong>PT. PBB</strong>, selanjutnya disebut sebagai <strong>Perusahaan</strong> :</p>

<p style="font-weight: bold; margin: 10px 0 5px 0;">II. Data Karyawan</p>
<table class="table-data">
    <tr>
        <td class="label-col">Nama</td><td>:</td><td class="val-col">{{ $spk->pelamar->nama ?? '' }}</td>
        <td class="label-col">Rekening Bank Bni</td><td>:</td><td>{{ $spk->rekening_bni ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">NIK KTP</td><td>:</td><td>{{ $spk->nik_ktp ?? '' }}</td>
        <td class="label-col">Agama</td><td>:</td><td>{{ $spk->agama ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Jenis Kelamin</td><td>:</td><td>{{ $spk->jenis_kelamin ?? '' }}</td>
        <td class="label-col">Status Perkawinan</td><td>:</td><td>{{ $spk->status_perkawinan ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Tempat Lahir</td><td>:</td><td>{{ $spk->tempat_lahir ?? '' }}</td>
        <td class="label-col">Alamat</td><td>:</td><td>{{ $spk->pelamar->alamat ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Tanggal Lahir</td><td>:</td><td>{{ $spk->tanggal_lahir ?? '' }}</td>
        <td class="label-col">Jabatan</td><td>:</td><td>{{ $spk->pelamar->jabatan ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Pendidikan</td><td>:</td><td>{{ $spk->pendidikan ?? '' }}</td>
        <td class="label-col">Tanggal Masuk Kerja</td><td>:</td><td>{{ $spk->tanggal_masuk_kerja ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Estate</td><td>:</td><td>{{ $spk->pelamar->estate ?? '' }}</td>
        <td class="label-col">E-Mail</td><td>:</td><td>{{ $spk->pelamar->email ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Afdeling</td><td>:</td><td>{{ $spk->afdeling ?? '' }}</td>
        <td class="label-col">No. HP</td><td>:</td><td>{{ $spk->pelamar->no_hp ?? '' }}</td>
    </tr>
    <tr>
        <td class="label-col">Ibu Kandung</td><td>:</td><td>{{ $spk->ibu_kandung ?? '' }}</td>
        <td class="label-col"></td><td>:</td><td></td>
    </tr>
</table>

<p style="text-align: justify; margin: 15px 0;">
    Bertindak untuk dan atas nama diri sendiri sebagai <strong>Pekerja Harian</strong> yang selanjutnya disebut sebagai <strong>Pekerja</strong> ; Perusahaan dan Pekerja telah sepakat dan setujui untuk membuat Surat Perjanjian Kerja yang disebut sebagai <strong>Para Pihak</strong>; Bahwa dengan ditandatanganinya Surat Perjanjian Kerja ini, Para Pihak sepakat untuk mengadakan hubungan kerja antara Perusahaan sebagai pemberi kerja dan Pekerja sebagai penerima kerja dengan ketentuan sebagai berikut :
</p>

<ol class="ketentuan">
    <li>Pengaturan jam kerja diatur oleh atasannya masing-masing termasuk jam istirahat, jam makan dan sebagainya.</li>
    <li>Pengupahan sesuai jenis pekerjaanya yang diperintahkan Atasan/Assisten dengan ketentuan upah sebagai berikut :
        <ul class="sub-poin">
            <li>Upah diberikan berdasarkan Upah Minimum Sektoral Propinsi (UMSP) dan atau Upah Minimum Kabupaten (UMK)/Upah Minimum Sektoral Kabupaten (UMSK) yang berlaku pada tahun berjalan <i>atau:</i></li>
            <li>Upah satuan/borongan, dibayar sesuai tarif satuan/borongan yang ditetapkan Perusahaan.</li>
        </ul>
    </li>
    <li>Karena status dan sifat kerjanya sebagai Pekerja Harian Lepas, maka upah tidak dibayarkan apabila Pekerja tidak melakukan pekerjaan, termasuk apabila tidak ada pekerjaan baik dalam waktu sementara dan dalam waktu lama, sehingga untuk itu Perusahaan juga berhak tidak meneruskan hubungan kerja karena kondisi tersebut tanpa ganti rugi apapun.</li>
    <li>Pekerja wajib mematuhi peraturan Perusahaan dan tata tertib yang dikeluarkan oleh Perusahaan. Apabila pekerja tidak mamatuhi peraturan dan tata tertib Perusahaan maka Perusahaan berhak langsung melakukan pemutusan hubungan kerja secara sepihak kepada pekerja tanpa ganti rugi apapun.</li>
    <li>Perusahaan berhak melakukan rotasi atau memutasikan Pekerja sesuai dengan kepentingan Perusahaan dalam satu afdeling, estate ataupun PT. Julong Indonesia.</li>
    <li>Pekerja tidak bisa menuntut untuk menjadi pekerja harian tetap jika tidak memenuhi ketentuan Peraturan Perusahaan ataupun Undang-Undang Ketenagakerjaan.</li>
    <li>Jika meninggal dunia bersedia untuk dimakamkan di lingkungan perusahaan atau desa sekitar.</li>
    <li>Apabila mangkir/tidak bekerja tanpa pemberitahuan tertulis selama 5 hari kerja berturut-turut dianggap mengundurkan diri secara sepihak.</li>
    <li>Tunjangan Hari Raya (THR) diberikan sesuai ketentuan/peraturan ketenagakerjaan yang berlaku serta perhitungan dari Perusahaan berdasarkan Hari Raya Keagamaan Pekerja, jika sudah bekerja selama 1 (Satu) bulan berturut - turut.</li>
</ol>
<br><br><br><br><br>
<div class="footer-wrapper">
    <div class="footer-note">Paraf & Cap Jempol Kiri</div>
    <div class="page-number">- 1 -</div>
</div>

<div class="page-break"></div>

<table class="kop-table">
    <tr>
        <td class="kop-logo-td">
            <img src="{{ public_path('Logo PT. PBB.png') }}" class="logo-besar" alt="Logo">
        </td>
        <td class="kop-text-td">
            <div class="nama-pt">PT. PUTRA BANGUN BERSAMA</div>
            <div class="sub-pt">Perkebunan Kelapa Sawit</div>
            <div class="alamat-pt">JL. HM. Yunus Desa Simpang Nungki, Kec. Cerbon Kabupaten Barito Kuala</div>
        </td>
    </tr>
</table>

<ol class="ketentuan" start="10">
    <li>Perusahaan akan mendaftarkan Pekerja dalam program BPJS Ketenagakerjaan yaitu program Jaminan Kecelakaan Kerja (JKK), Jaminan Kematian (JKM) beserta BPJS Kesehatan dimana iuran 1% ditanggung oleh pihak pekerja.</li>
    <li>Perusahaan dapat langsung memutuskan hubungan kerja secara sepihak kepada Pekerja yang melakukan pelanggaran berat setelah mendapatkan keputusan dari pihak Pengadilan Negeri setempat dengan perhitungan sesuai Undang – undang No. 13 tahun 2003 tentang Ketenagakerjaan, apabila Pekerja melakukan kesalahan berat sebagai berikut :
        <ul class="sub-poin">
            <li>Melakukan penipuan, pencurian, atau penggelapan barang dan/atau uang milik Perusahaan;</li>
            <li>Memberikan keterangan palsu atau yang dipalsukan sehingga merugikan Perusahaan;</li>
            <li>Mabuk, meminum minuman keras yang memabukkan, memakai dan/atau mengedarkan narkotika, psikotropika, dan zat adiktif lainnya di lingkungan kerja;</li>
            <li>Melakukan perbuatan asusila atau perjudian di lingkungan kerja;</li>
            <li>Baku hantam, menyerang, menganiaya, mengancam, atau mengintimidasi teman sekerja atau pengusaha di lingkungan kerja;</li>
            <li>Membujuk teman sekerja atau pengusaha untuk melakukan perbuatan yang bertentangan dengan peraturan perundang-undangan;</li>
            <li>Dengan ceroboh atau sengaja merusak atau membiarkan dalam keadaan bahaya barang milik Perusahaan yang menimbulkan kerugian bagi Perusahaan;</li>
            <li>Dengan ceroboh atau sengaja membiarkan teman sekerja atau pengusaha dalam keadaan bahaya di tempat kerja;</li>
            <li>Membongkar atau membocorkan rahasia Perusahaan yang seharusnya dirahasiakan kecuali untuk kepentingan negara; atau</li>
            <li>Melakukan perbuatan lainnya di lingkungan Perusahaan yang melanggar aturan/perundangan yang berlaku.</li>
        </ul>
    </li>
    <li>Selain syarat-syarat di atas Pekerja wajib mematuhi segala perintah kerja dari atasan serta tunduk pada Peraturan Perusahaan, baik yang sudah ada maupun yang akan dikeluarkan kemudian.</li>
    <li>Dalam pelaksanaan tugas dan pekerjaannya, Pekerja wajib menjaga dan memelihara kebijakan Keselamatan dan Kesehatan Kerja Lingkungan (K3L) Perusahaan sebagai berikut :
        <div style="margin-left: 20px; margin-top: 8px;">
            <span class="k3l-icon" style="color: red;">&#10010;</span> Mencegah kecelakaan dan pencemaran terhadap lingkungan sekitar;<br>
            <span class="k3l-icon" style="color: blue;">&#10010;</span> Mengikuti peraturan K3L dan peraturan lain yang terkait;<br>
            <span class="k3l-icon" style="color: green;">&#10010;</span> Selalu menggunakan Alat Pelindung Diri (APD) sesuai kebutuhan kerja.
        </div>
    </li>
    <li>Surat Perjanjian Kerja ini berlaku sejak ditandatangani oleh Para Pihak.</li>
    <li>Mengenai hal-hal yang belum diatur dalam perjanjian ini, maka akan diatur lebih lanjut atau ditinjau kembali yang tidak terpisahkan dari Surat Perjanjian Kerja ini.</li>
</ol>

<p style="text-align: justify; margin-top: 15px;">
    Demikian Surat Perjanjian Kerja ini dibuat, dibaca serta dimengerti kemudian ditanda-tangani kedua belah pihak dalam keadaan sadar, sehat jasmani dan rohani tanpa ada paksaan dari pihak manapun.
</p>

<table style="width: 100%; margin-top: 30px;">
    <tr>
        <td width="55%"></td>
        <td width="45%" style="text-align: left; padding-left: 30px;">
            Dibuat di : <strong>Barito Kuala</strong><br>
            Pada Tanggal : {{ date('d F Y') }}
        </td>
    </tr>
</table>

<table style="width: 100%; margin-top: 20px; text-align: center;">
    <tr style="height: 20px;">
        <td width="50%"><strong>Pihak Pekerja,</strong></td>
        <td width="50%"><strong>Pihak Perusahaan,</strong></td>
    </tr>
    <tr style="height: 80px;">
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td><br><br><br><br>
            <strong>{{ $spk->pelamar->nama }}</strong><br>
            Karyawan
        </td>
        <td>
            <br><br><br><br>
            <strong><u>Ryan Adi Saputro</u></strong><br>
            HRD
        </td>
    </tr>
</table>
<br><br><br><br>
<div class="footer-wrapper" style="margin-top: 50px;">
    <div class="footer-note">Paraf & Cap Jempol Kiri</div>
    <div class="page-number">- 2 -</div>
</div>

</body>
</html>