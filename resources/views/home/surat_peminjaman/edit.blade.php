@extends('layouts.master')

@section('content')

<section class="content pt-3">

    <div class="container-fluid">

        <div class="row justify-content-center">

            <div class="col-lg-12">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Edit Surat Peminjaman</h3>
                    </div>

                    <form action="{{ route('surat_peminjaman.update', $surat_peminjaman->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            <div class="form-group">
                                <label>Pegawai</label>

                                <select name="id_pegawai" class="form-control">
                                    @foreach($pegawai as $p)
                                        <option value="{{ $p->id }}"
                                            {{ $surat_peminjaman->id_pegawai == $p->id ? 'selected' : '' }}>
                                            {{ $p->nama_pegawai }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="form-group">
                                <label>No Surat</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="no_surat"
                                    value="{{ old('no_surat', $surat_peminjaman->no_surat) }}"
                                >

                                @error('no_surat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label>Tanggal Surat</label>

                                <input
                                    type="date"
                                    class="form-control"
                                    name="tanggal_surat"
                                    value="{{ old('tanggal_surat', $surat_peminjaman->tanggal_surat) }}"
                                >

                                @error('tanggal_surat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label>Tanggal Pinjam</label>

                                <input
                                    type="date"
                                    class="form-control"
                                    name="tanggal_pinjam"
                                    value="{{ old('tanggal_pinjam', $surat_peminjaman->tanggal_pinjam) }}"
                                >

                                @error('tanggal_pinjam')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label>Tanggal Kembali</label>

                                <input
                                    type="date"
                                    class="form-control"
                                    name="tanggal_kembali"
                                    value="{{ old('tanggal_kembali', $surat_peminjaman->tanggal_kembali) }}"
                                >

                                @error('tanggal_kembali')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>

                        <a href="{{ route('surat_peminjaman.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection