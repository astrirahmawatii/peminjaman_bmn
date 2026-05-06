
<!DOCTYPE html>
<html>
<head>

    <title>Cetak Surat</title>

    <style>

        body{
            font-family:"Times New Roman", Times, serif;
            color:#000;
            background:#fff;
        }

        .surat-container{
            width:900px;
            margin:auto;
            padding:40px;
        }

        /* ================= KOP SURAT ================= */

        .kop{
            display:flex;
            align-items:center;
        }

        .logo{
            width:100px;
        }

        .kop-text{
            flex:1;
            text-align:center;
        }

        .kop-text h4{
            margin:0;
            font-weight:bold;
        }

        .kop-text h3{
            margin:2px 0;
            font-weight:bold;
        }

        .kop-text p{
            margin:2px;
            font-size:14px;
        }

        /* Garis Kop */

        .garis{
            border-top:3px solid black;
            border-bottom:1px solid black;
            margin:10px 0 20px 0;
        }

        /* ================= JUDUL ================= */

        .judul{
            text-align:center;
            margin-bottom:25px;
        }

        .judul h5{
            font-size:16px;
            font-weight:bold;
            text-decoration:underline;
            margin-bottom:10px;
        }

        .judul p{
            margin:3px;
        }

        /* ================= ISI ================= */

        .isi{
            margin-bottom:20px;
        }

        /* ================= TABEL ================= */

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        table th,
        table td{
            border:1px solid black;
            padding:8px;
            font-size:14px;
        }

        table th{
            background:#f2f2f2;
            text-align:center;
        }

        table td{
            vertical-align:top;
        }

        /* ================= TTD ================= */

        .ttd{
            width:100%;
            margin-top:80px;
            text-align:center;
        }

        .ttd td{
            border:none;
            width:33%;
            vertical-align:top;
            padding-top:40px;
            font-size:14px;
        }

        /* ================= PRINT ================= */

        @media print{

            .btn-print{
                display:none;
            }

            body{
                margin:0;
            }

            .surat-container{
                width:100%;
            }

        }

        /* Tombol print */

        .btn-print{
            text-align:right;
            margin:20px;
        }

        button{
            padding:8px 18px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }

    </style>

</head>

<body>

<div class="surat-container">

        <!-- ================= KOP ================= -->

        <div class="kop">

            <img src="{{ asset('assets/images/logo psdmbp.png') }}" class="logo">

            <div class="kop-text">

                <h4>KEMENTERIAN ENERGI DAN SUMBER DAYA MINERAL</h4>
                <h4>REPUBLIK INDONESIA</h4>
                <h3>BADAN GEOLOGI</h3>

                <p>PUSAT SUMBER DAYA MINERAL, BATUBARA, DAN PANAS BUMI</p>
                <p>JALAN SOEKARNO HATTA NOMOR 444 BANDUNG 40254</p>
                <p>KOTAK POS:40254 | TELEPON: 022-2505572 | FAKSIMILE: 022-2506263 | <i>e-mail: psdmbp@esdm</i></p>

            </div>

        </div>

        <div class="garis"></div>


        <!-- ================= JUDUL ================= -->

        <div class="judul">

            <h5>SURAT IZIN PENGGUNAAN BARANG MILIK NEGARA</h5>

            <p>
                Nomor : {{ $surat->no_surat }} <br>
                Tanggal : {{ $surat->tanggal_surat }}
            </p>

        </div>


        <!-- ================= ISI ================= -->

        <div class="isi">

            Dengan ini telah menyerahkan dan menerima barang terlampir:

        </div>


        <!-- ================= TABEL BARANG ================= -->

        <table>

            <thead>

                <tr>
                    <th width="5%">No</th>
                    <th width="35%">Nama Barang</th>
                    <th width="20%">Kode Barang</th>
                    <th width="20%">Merk</th>
                    <th width="20%">Lokasi Barang</th>
                </tr>

            </thead>

<tbody>

    @foreach($surat->detailPeminjaman as $detail)

    <tr>

        <td align="center">
            {{ $loop->iteration }}
        </td>

        @if($detail->barang)

            <td>
                {{ $detail->barang->nama_barang }} <br>
                <small>{{ $detail->barang->unit_kerja }}</small>
            </td>

            <td align="center">
                {{ $detail->barang->kode_barang }}
            </td>

            <td align="center">
                {{ $detail->barang->merk }}
            </td>

        @else

            <td colspan="3" style="color:red; text-align:center;">
                Data barang tidak ditemukan
            </td>

        @endif

        <td align="center">
            {{ $detail->lokasi_barang }}
        </td>

    </tr>

    @endforeach

</tbody>        </table>


        <!-- ================= TTD ================= -->

        <table class="ttd">

            <tr>

                <td>

                    Mengetahui,<br>
                    Kepala Bagian Umum
                    <br><br><br><br>

                    Fitri Purnamasari Ilyas S.A.P., M.Ak.<br>
                    NIP. 197601242006042001

                </td>

                <td>

                    Penanggung Jawab,<br>
                    Penyelidik Bumi Ahli Muda
                    <br><br><br><br>

                    Fitro Zamani S.Si., M.Si<br>
                    NIP. 198011132006042001

                </td>

                <td>

                    Yang menyerahkan,<br>
                    Ketua Urusan Administrasi Barang Milik Negara
                    <br><br><br><br>

                    Kevin Gabriel Siregar A.Md.Ak.<br>
                    NIP. 199311112023021003

                </td>

            </tr>

        </table>

</div>


<!-- ================= BUTTON PRINT ================= -->

<div class="btn-print">

    <button onclick="window.print()">
        Print Surat
    </button>

</div>


</body>
</html>