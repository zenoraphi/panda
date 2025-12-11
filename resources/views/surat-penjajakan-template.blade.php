<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Penjajakan PKL</title>
    <style>
        @page {
            margin: 2cm 2cm 2cm 2cm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
        }
        
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .kop-surat .instansi {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .kop-surat .nama-sekolah {
            font-size: 16pt;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }
        
        .kop-surat .alamat {
            font-size: 10pt;
            margin-top: 5px;
        }
        
        .nomor-surat {
            margin: 30px 0 20px 0;
        }
        
        .nomor-surat table {
            width: 100%;
            margin-bottom: 20px;
        }
        
        .nomor-surat td {
            vertical-align: top;
            padding: 2px 0;
        }
        
        .nomor-surat .label {
            width: 80px;
        }
        
        .nomor-surat .titik-dua {
            width: 10px;
        }
        
        .tujuan {
            margin: 20px 0;
        }
        
        .isi-surat {
            text-align: justify;
            margin: 20px 0;
        }
        
        .isi-surat p {
            margin-bottom: 12px;
        }
        
        .detail-pkl {
            margin: 15px 0 15px 40px;
        }
        
        .detail-pkl table {
            width: 100%;
        }
        
        .detail-pkl td {
            vertical-align: top;
            padding: 3px 0;
        }
        
        .detail-pkl .label {
            width: 180px;
        }
        
        .detail-pkl .titik-dua {
            width: 20px;
        }
        
        .penutup {
            margin: 20px 0;
            text-align: justify;
        }
        
        .ttd {
            margin-top: 40px;
            text-align: left;
            margin-left: 50%;
        }
        
        .ttd .jabatan {
            margin-bottom: 70px;
        }
        
        .ttd .nama {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .ttd .pangkat,
        .ttd .nip {
            font-size: 11pt;
        }
        
        .indent {
            text-indent: 50px;
        }
    </style>
</head>
<body>
    <!-- KOP SURAT -->
    <div class="kop-surat">
        <div class="instansi">PEMERINTAH PROVINSI JAWA TENGAH</div>
        <div class="instansi">DINAS PENDIDIKAN DAN KEBUDAYAAN</div>
        <div class="nama-sekolah">{{ $sekolah['nama'] }}</div>
        <div class="alamat">
            {{ $sekolah['alamat'] }}, Kode Pos {{ $sekolah['kode_pos'] }}<br>
            Telepon {{ $sekolah['telepon'] }}, Faksimile {{ $sekolah['fax'] }}<br>
            Laman {{ $sekolah['website'] }}, Pos-el {{ $sekolah['email'] }}
        </div>
    </div>

    <!-- TEMPAT DAN TANGGAL -->
    <div style="text-align: right; margin-bottom: 30px;">
        Wonosobo, {{ $tanggal_surat_formatted }}
    </div>

    <!-- NOMOR SURAT -->
    <div class="nomor-surat">
        <table>
            <tr>
                <td class="label">Nomor</td>
                <td class="titik-dua">:</td>
                <td>{{ $nomor_surat }}</td>
            </tr>
            <tr>
                <td class="label">Lampiran</td>
                <td class="titik-dua">:</td>
                <td>2 lembar</td>
            </tr>
            <tr>
                <td class="label">Hal</td>
                <td class="titik-dua">:</td>
                <td><strong>Permohonan PKL</strong></td>
            </tr>
        </table>
    </div>

    <!-- TUJUAN SURAT -->
    <div class="tujuan">
        Yth. Kepala/Pimpinan<br>
        <strong>{{ $nama_dudi }}</strong><br>
        {{ $alamat_dudi }}
    </div>

    <!-- ISI SURAT -->
    <div class="isi-surat">
        <p class="indent">
            Dalam upaya peningkatan penguasaan kompetensi peserta didik SMK Negeri 1 Wonosobo, 
            kami mengharap kesediaan Bapak/Ibu menerima peserta didik kami untuk melaksanakan 
            Praktik Kerja Lapangan (PKL) di Instansi/Perusahaan yang Bapak/Ibu pimpin.
        </p>

        <p>
            Adapun kegiatan Praktik Kerja Lapangan (PKL) tersebut dapat kami jelaskan sebagai berikut:
        </p>

        <!-- DETAIL PKL -->
        <div class="detail-pkl">
            <table>
                <tr>
                    <td class="label">Lama PKL</td>
                    <td class="titik-dua">:</td>
                    <td>{{ $lama_pkl_bulan }} ({{ terbilang($lama_pkl_bulan) }}) bulan</td>
                </tr>
                <tr>
                    <td class="label">Waktu</td>
                    <td class="titik-dua">:</td>
                    <td>
                        - Pembekalan<br>
                        &nbsp;&nbsp;{{ $pembekalan_formatted }}<br>
                        - Pelaksanaan<br>
                        &nbsp;&nbsp;{{ $pelaksanaan_formatted }}<br>
                        - Pengujian<br>
                        &nbsp;&nbsp;{{ $pengujian_formatted }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Tingkat</td>
                    <td class="titik-dua">:</td>
                    <td>{{ $tingkat }}</td>
                </tr>
                <tr>
                    <td class="label">Konsentrasi Keahlian</td>
                    <td class="titik-dua">:</td>
                    <td>{{ $jurusan }}</td>
                </tr>
            </table>
        </div>

        <p class="indent">
            Bersama ini kami lampirkan formulir daya tampung peserta Praktik Kerja Lapangan (PKL), 
            mohon berkenan mengisi formulir dan diserahkan kembali kepada petugas penjajagan atau 
            dikirim ke sekolah paling lambat 3 (tiga) hari setelah surat ini diterima.
        </p>

        <p class="indent">
            Atas perhatian dan kerjasama dari Bapak/Ibu, kami sampaikan terima kasih.
        </p>
    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        <div class="jabatan">
            Kepala Sekolah,
        </div>
        <div class="nama">{{ $sekolah['kepsek_nama'] }}</div>
        <div class="pangkat">{{ $sekolah['kepsek_pangkat'] }}</div>
        <div class="nip">NIP {{ $sekolah['kepsek_nip'] }}</div>
    </div>
</body>
</html>

@php
// Helper function untuk mengubah angka ke terbilang
function terbilang($angka) {
    $angka = abs($angka);
    $huruf = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
    $hasil = "";
    
    if ($angka < 12) {
        $hasil = " " . $huruf[$angka];
    } else if ($angka < 20) {
        $hasil = terbilang($angka - 10) . " belas";
    } else if ($angka < 100) {
        $hasil = terbilang($angka / 10) . " puluh" . terbilang($angka % 10);
    } else if ($angka < 200) {
        $hasil = " seratus" . terbilang($angka - 100);
    } else if ($angka < 1000) {
        $hasil = terbilang($angka / 100) . " ratus" . terbilang($angka % 100);
    } else if ($angka < 2000) {
        $hasil = " seribu" . terbilang($angka - 1000);
    } else if ($angka < 1000000) {
        $hasil = terbilang($angka / 1000) . " ribu" . terbilang($angka % 1000);
    }
    
    return $hasil;
}
@endphp