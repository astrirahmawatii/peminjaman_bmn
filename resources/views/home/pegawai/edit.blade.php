@extends('layouts.master')

@section('content')

<section class="content">

    <div class="row">
        <div class="col-lg-12">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        Edit Pegawai
                    </h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label>Nama Pegawai</label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama_pegawai"
                                value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}"
                                required
                            >

                            @error('nama_pegawai')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>NIP</label>

                            <input
                                type="number"
                                class="form-control"
                                name="nip"
                                value="{{ old('nip', $pegawai->nip) }}"
                                required
                            >

                            @error('nip')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Jabatan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="jabatan"
                                value="{{ old('jabatan', $pegawai->jabatan) }}"
                                required
                            >

                            @error('jabatan')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Unit Kerja</label>

                            <input
                                type="text"
                                class="form-control"
                                name="unit_kerja"
                                value="{{ old('unit_kerja', $pegawai->unit_kerja) }}"
                                required
                            >

                            @error('unit_kerja')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            simpan
                        </button>

                        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>

            </div>

        </div>
    </div>

</section>

@endsection