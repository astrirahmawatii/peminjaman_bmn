@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Barang</h3>
            </div>

            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input
                            type="file"
                            class="form-control"
                            name="gambar"
                            id="gambar"
                        >
                    </div>
                    <div class="form-group mb-3">
                        <label>Nama Barang</label>
                        <input
                            type="text"
                            name="nama_barang"
                            class="form-control"
                            required
                        >
                    </div>
                    <div class="form-group mb-3">
                        <label>Kode Barang</label>
                        <input
                            type="text"
                            name="kode_barang"
                            class="form-control"
                            required
                        >
                    </div>
                    <div class="form-group mb-3">
                        <label>Jenis Barang</label>
                        <input
                            type="text"
                            name="jenis_barang"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Merk</label>
                        <input
                            type="text"
                            name="merk"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Jumlah Barang</label>
                        <input
                            type="number"
                            name="jumlah_barang"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Tahun Perolehan</label>
                        <input
                            type="number"
                            name="tahun_perolehan"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Nilai Perolehan</label>
                        <input
                            type="number"
                            name="nilai_perolehan"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Sumber Perolehan</label>
                        <input
                            type="text"
                            name="sumber_perolehan"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group mb-3">
                        <label>Lokasi</label>
                        <input
                            type="text"
                            name="lokasi"
                            class="form-control"
                            required
                        >
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </div>
</section>

@endsection