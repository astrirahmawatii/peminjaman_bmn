@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Pegawai</h3>
            </div>

            <form action="{{ route('pegawai.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    <div class="form-group">
                        <label>Nama Pegawai</label>

                        <input 
                            type="text"
                            name="nama_pegawai"
                            class="form-control"
                            value="{{ old('nama_pegawai') }}"
                            required
                        >

                        @error('nama_pegawai')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>NIP</label>

                        <input 
                            type="number"
                            name="nip"
                            class="form-control"
                            value="{{ old('nip') }}"
                            required
                        >

                        @error('nip')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Jabatan</label>

                        <input 
                            type="text"
                            name="jabatan"
                            class="form-control"
                            value="{{ old('jabatan') }}"
                            required
                        >

                        @error('jabatan')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Unit Kerja</label>

                        <input 
                            type="text"
                            name="unit_kerja"
                            class="form-control"
                            value="{{ old('unit_kerja') }}"
                            required
                        >

                        @error('unit_kerja')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a 
                        href="{{ route('pegawai.index') }}"
                        class="btn btn-secondary"
                    >
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>
</section>

@endsection