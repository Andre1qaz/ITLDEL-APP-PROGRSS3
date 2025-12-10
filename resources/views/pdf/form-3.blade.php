<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Formulir 3 - Surat Permohonan Pendanaan</title>
    <style>
        @page {
            margin: 1.0cm 2.0cm;
            size: A4;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
        }

        /* --- HEADER / KOP SURAT --- */
        .header-table {
            width: 100%;
            border-bottom: 3px solid #000;
            margin-bottom: 15px;
            padding-bottom: 5px;
        }

        .title-del {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .address-text {
            font-size: 10pt;
            text-align: center;
        }

        /* --- JUDUL FORMULIR (REVISI: Rata Kiri, Tidak Tebal, Tidak Caps) --- */
        .form-heading {
            text-align: left;       /* Rata Kiri */
            font-weight: normal;    /* Tidak Tebal */
            font-size: 11pt;
            margin-bottom: 20px;
            /* text-transform: uppercase; HAPUS INI */
            /* text-decoration: underline; HAPUS INI */
        }

        /* --- META DATA (TANGGAL, PERIHAL, LAMPIRAN) --- */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .meta-table td {
            vertical-align: top;
        }

        /* --- KEPADA YTH --- */
        .tujuan {
            margin-top: 15px;
            margin-bottom: 15px;
        }

        /* --- ISI SURAT --- */
        .content {
            text-align: justify;
            margin-bottom: 10px;
        }

        /* --- TABEL DATA UTAMA --- */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-left: 5px;
        }
        .data-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        
        .label-col { width: 170px; }
        .sep-col { width: 15px; text-align: center; }

        /* --- CHECKBOX LUARAN --- */
        .luaran-table {
            width: 100%;
            border-collapse: collapse;
        }
        .box {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid #000;
            text-align: center;
            line-height: 10px;
            font-size: 10px;
            margin-right: 5px;
        }

        /* --- TANDA TANGAN --- */
        .ttd-table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }
        .ttd-table td {
            vertical-align: top;
            text-align: center; /* Center alignment within the column */
            width: 50%;
        }
        .ttd-space {
            height: 70px;
        }

        /* --- HALAMAN 2: CEKLIS --- */
        .page-break { page-break-before: always; }
        
        .checklist-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-top: 10px;
        }
        .checklist-table th, .checklist-table td {
            border: 1px solid #000;
            padding: 5px;
            font-size: 11pt;
            vertical-align: middle;
        }
        .center { text-align: center; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td style="width: 15%; vertical-align: top;">
                <?php
                    $imagePath = public_path('img/Logodel.png'); 
                    if (!file_exists($imagePath)) $imagePath = public_path('img/logo/sdi-logo-dark.png');
                    
                    if (file_exists($imagePath)) {
                        $imageData = base64_encode(file_get_contents($imagePath));
                        echo '<img src="data:image/png;base64,' . $imageData . '" style="width: 90px; height: auto;">';
                    }
                ?>
            </td>
            <td style="width: 85%; text-align: center; vertical-align: middle;">
                <div class="title-del">INSTITUT TEKNOLOGI DEL</div>
                <div class="address-text">
                    Jl. Sisingamangaraja, Kec. Laguboti, Kab. Toba Samosir - 22381<br>
                    Sumatera Utara, Indonesia<br>
                    Telp: (0632) 331234, Fax: (0632) 331116<br>
                    Website: www.del.ac.id, Email: lppm@del.ac.id
                </div>
            </td>
        </tr>
    </table>

    <div class="form-heading">
        Formulir 3. Surat Permohonan Pendanaan Registrasi Seminar
    </div>

    <div style="text-align: right; margin-bottom: 5px;">
        Laguboti, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 80px;">Perihal</td>
            <td style="width: 10px;">:</td>
            <td><strong>Surat Permohonan Pendanaan Registrasi Seminar</strong></td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>Artefak Paper</td>
        </tr>
    </table>

    <div class="tujuan">
        Kepada Yth.<br>
        <strong>Ketua LPPM Institut Teknologi Del</strong><br>
        di-<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tempat
    </div>

    <div class="content">
        Saya yang bertanda tangan di bawah ini:
    </div>

    <table class="data-table">
        <tr>
            <td class="label-col">Nama</td>
            <td class="sep-col">:</td>
            <td><strong>{{ $user->name }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">NIDN</td>
            <td class="sep-col">:</td>
            <td>{{ $profil->nidn ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Prodi</td>
            <td class="sep-col">:</td>
            <td>{{ $profil->prodi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Sinta ID</td>
            <td class="sep-col">:</td>
            <td>{{ $profil->sinta_id ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Scopus ID</td>
            <td class="sep-col">:</td>
            <td>{{ $profil->scopus_id ?? '-' }}</td>
        </tr>
    </table>

    <br>

    <div class="content">
        Dengan ini memohon agar disetujui pendanaan registrasi makalah dengan rincian sebagai berikut:
    </div>

    <table class="data-table">
        <tr>
            <td class="label-col">Judul Makalah</td>
            <td class="sep-col">:</td>
            <td>{{ $seminar->judul_makalah }}</td>
        </tr>
        <tr>
            <td class="label-col">Nama Forum</td>
            <td class="sep-col">:</td>
            <td>{{ $seminar->nama_forum }}</td>
        </tr>
        <tr>
            <td class="label-col">Institusi Penyelenggara</td>
            <td class="sep-col">:</td>
            <td>{{ $seminar->institusi_penyelenggara }}</td>
        </tr>
        <tr>
            <td class="label-col">Waktu Pelaksanaan</td>
            <td class="sep-col">:</td>
            <td>{{ \Carbon\Carbon::parse($seminar->tanggal_mulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($seminar->tanggal_selesai)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label-col">Tempat Pelaksanaan</td>
            <td class="sep-col">:</td>
            <td>{{ $seminar->tempat_pelaksanaan }}</td>
        </tr>
        <tr>
            <td class="label-col">Mesin Pengindex</td>
            <td class="sep-col">:</td>
            <td>{{ $seminar->mesin_pengindex ?? '-' }} (Sinta, Scopus, WoS, DOAJ, dll)</td>
        </tr>
        <tr>
            <td class="label-col">Biaya Registrasi</td>
            <td class="sep-col">:</td>
            <td>Rp {{ number_format($seminar->biaya_registrasi, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label-col">Website Penyelenggara</td>
            <td class="sep-col">:</td>
            <td>{{ $seminar->website_penyelenggara ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col" style="vertical-align: top;">Luaran</td>
            <td class="sep-col" style="vertical-align: top;">:</td>
            <td>
                <?php $l = $seminar->kewajiban_penelitian['kategori_luaran'] ?? ''; ?>
                <table class="luaran-table">
                    <tr>
                        <td width="50%"><span class="box">{{ $l == 'Prosiding Nasional' ? 'v' : '' }}</span> Prosiding Nasional</td>
                        <td width="50%"><span class="box">{{ $l == 'Jurnal Nasional' ? 'v' : '' }}</span> Jurnal Nasional</td>
                    </tr>
                    <tr>
                        <td><span class="box">{{ $l == 'Prosiding Internasional' ? 'v' : '' }}</span> Prosiding Internasional</td>
                        <td><span class="box">{{ str_contains($l, 'Jurnal Nasional Terakreditasi') ? 'v' : '' }}</span> Jurnal Nas. Terakreditasi</td>
                    </tr>
                    <tr>
                        <td><span class="box">{{ str_contains($l, 'Prosiding Internasional Terindeks') ? 'v' : '' }}</span> Pros. Int. Terindeks</td>
                        <td><span class="box">{{ $l == 'Jurnal Internasional' ? 'v' : '' }}</span> Jurnal Internasional</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><span class="box">{{ str_contains($l, 'Jurnal Internasional Terindeks') ? 'v' : '' }}</span> Jurnal Int. Terindeks</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <br>

    <div class="content">
        Demikian surat permohonan ini saya sampaikan, terima kasih.
    </div>

    <table class="ttd-table">
        <tr>
            <td>
                Hormat Saya,<br>
                <br>
                <div class="ttd-space"></div>
                <strong>({{ $user->name }})</strong>
            </td>

            <td>
                Diketahui,<br>
                Ketua Program Studi<br>
                <div class="ttd-space"></div>
                (...........................................)
            </td>
        </tr>
    </table>

    <div class="page-break"></div>

    <div style="font-weight: bold; margin-bottom: 10px;">
        Ceklis Artefak
    </div>

    <table class="checklist-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Artefak / Dokumen</th>
                <th style="width: 150px;">Link Google Drive</th> 
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">1</td>
                <td>Bukti review oleh sesama dosen (Berita acara hasil review dan Surat pernyataan telah melakukan perbaikan)</td>
                <td class="center">_______________________</td>
            </tr>
            <tr>
                <td class="center">2</td>
                <td>Bukti submit paper ke penyelenggara</td>
                <td class="center">_______________________</td>
            </tr>
            <tr>
                <td class="center">3</td>
                <td>Bukti makalah diterima</td>
                <td class="center">_______________________</td>
            </tr>
            <tr>
                <td class="center">4</td>
                <td>Catatan reviewer panitia</td>
                <td class="center">_______________________</td>
            </tr>
            <tr>
                <td class="center">5</td>
                <td>Bukti registrasi keikutsertaan mengikuti seminar</td>
                <td class="center">_______________________</td>
            </tr>
            <tr>
                <td class="center">6</td>
                <td>Softcopy versi final paper</td>
                <td class="center">_______________________</td>
            </tr>
        </tbody>
    </table>

</body>
</html>