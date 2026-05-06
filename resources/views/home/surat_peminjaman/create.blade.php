@extends('layouts.master')

@section('content')

<section class="content pt-3">

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Surat Peminjaman</h3>
            </div>

            <form action="{{ route('surat_peminjaman.store') }}" method="POST">

                @csrf

                <div class="card-body">

                    <div class="form-group">

                        <label>Pegawai</label>

                        <select name="id_pegawai" class="form-control" required>

                            <option value="">-- Pilih Pegawai --</option>

                            @foreach ($pegawai as $p)

                                <option value="{{ $p->id }}">
                                    {{ $p->nama_pegawai }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Tanggal Surat</label>

                        <input
                            type="date"
                            name="tanggal_surat"
                            class="form-control"
                            value="{{ old('tanggal_surat') }}"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Tanggal Pinjam</label>

                        <input
                            type="date"
                            name="tanggal_pinjam"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Tanggal Kembali</label>

                        <input
                            type="date"
                            name="tanggal_kembali"
                            class="form-control"
                        >

                    </div>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('surat_peminjaman.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection