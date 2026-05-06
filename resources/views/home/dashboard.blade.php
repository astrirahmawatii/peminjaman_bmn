@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm text-center" style="background:#17a2b8; color:white;">
                <div class="card-body">
                    <h3 class="font-weight-bold mb-1">
                        SISTEM INFORMASI PEMINJAMAN BARANG
                    </h3>
                    <small>
                        Pusat Sumber Daya Mineral Batubara dan Panas Bumi
                    </small>
                </div>
            </div>
        </div>
    </div>


    {{-- STATISTIK --}}
    <div class="row">

        {{-- Pegawai --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('pegawai.index') }}" style="text-decoration:none;">
                <div class="card text-white shadow" style="background:#17a2b8;">
                    <div class="card-body d-flex align-items-center">

                        <div style="font-size:40px; margin-right:15px;">
                            <i class="fas fa-users"></i>
                        </div>

                        <div class="text-center w-100">
                            <h4 class="font-weight-bold">Jumlah Pegawai</h4>
                            <h2 class="font-weight-bold">{{ $pegawai }}</h2>
                        </div>

                    </div>
                </div>
            </a>
        </div>


        {{-- Barang --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('barang.index') }}" style="text-decoration:none;">
                <div class="card text-white shadow" style="background:#28a745;">
                    <div class="card-body d-flex align-items-center">

                        <div style="font-size:40px; margin-right:15px;">
                            <i class="fas fa-box"></i>
                        </div>

                        <div class="text-center w-100">
                            <h4 class="font-weight-bold">Jumlah Barang</h4>
                            <h2 class="font-weight-bold">{{ $barang }}</h2>
                        </div>

                    </div>
                </div>
            </a>
        </div>


        {{-- Surat --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('surat_peminjaman.index') }}" style="text-decoration:none;">
                <div class="card text-dark shadow" style="background:#ffc107;">
                    <div class="card-body d-flex align-items-center">

                        <div style="font-size:40px; margin-right:15px;">
                            <i class="fas fa-file-alt"></i>
                        </div>

                        <div class="text-center w-100">
                            <h4 class="font-weight-bold">Surat Peminjaman</h4>
                            <h2 class="font-weight-bold">{{ $surat_peminjaman }}</h2>
                        </div>

                    </div>
                </div>
            </a>
        </div>


        {{-- Detail --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('detail_peminjaman.index') }}" style="text-decoration:none;">
                <div class="card text-white shadow" style="background:#dc3545;">
                    <div class="card-body d-flex align-items-center">

                        <div style="font-size:40px; margin-right:15px;">
                            <i class="fas fa-hand-holding"></i>
                        </div>

                        <div class="text-center w-100">
                            <h4 class="font-weight-bold">Barang Dipinjam</h4>
                            <h2 class="font-weight-bold">{{ $detail_peminjaman }}</h2>
                        </div>

                    </div>
                </div>
            </a>
        </div>

    </div>


    {{-- HISTORY PEMINJAMAN --}}
    <div class="row mt-4">
        <div class="col-12">

            <div class="card shadow border-0">

                <div class="card-header text-white" style="background:#17a2b8;">
                    <h5 class="mb-0">
                        History Peminjaman Barang
                    </h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered text-center datatable">

                            <thead style="background:#f1f5f9;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pegawai</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Pinjam</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($history as $key => $data)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $data->surat->pegawai->nama_pegawai ?? '-' }}</td>
                                        <td>{{ $data->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $data->jumlah }}</td>
                                        <td>{{ $data->surat->tanggal_pinjam ?? '-' }}</td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil',
    text: '{{ session('success') }}',
    confirmButtonColor: '#17a2b8'
})
</script>
@endif

@if(session('logout'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Logout Berhasil',
    text: '{{ session('logout') }}',
    confirmButtonColor: '#17a2b8'
})
</script>
@endif

@endsection