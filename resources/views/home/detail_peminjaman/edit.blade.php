@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Edit Detail Peminjaman</h3>
            </div>

            <div class="card-body">

                <form action="{{ route('detail_peminjaman.update', $detail_peminjaman->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>No Surat</label>

                        <select name="no_surat" class="form-control" required>
                            <option value="">-- Pilih Surat --</option>

                            @foreach ($surat as $s)
                                <option value="{{ $s->no_surat }}">
                                    {{ $s->no_surat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="barang-wrapper">

                        <div class="row barang-item">

                            <div class="col-md-4">
                                <label>Barang</label>

                                <select name="id_barang" class="form-control">
                                    <option value="">-- Pilih Barang --</option>

                                    @foreach ($barang as $b)
                                        <option value="{{ $b->id }}">
                                            {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label>Jumlah</label>

                                <input 
                                    type="number"
                                    name="jumlah"
                                     value="{{ old('jumlah', $detail_peminjaman->jumlah) }}"
                                    class="form-control"
                                >
                            </div>


                            <div class="col-md-4">
                                <label>Lokasi Barang</label>

                                <input 
                                    type="text"
                                    name="lokasi_barang"
                                     value="{{ old('lokasi_barang', $detail_peminjaman->lokasi_barang) }}"
                                    class="form-control"
                                >
                            </div>

                            <div class="col-md-2 mt-4">
                                <button 
                                    type="button"
                                    class="btn btn-danger btn-remove"
                                >
                                    Hapus
                                </button>
                            </div>

                        </div>

                    </div>

                    <br>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a 
                        href="{{ route('detail_peminjaman.index') }}"
                        class="btn btn-secondary"
                    >
                        Kembali
                    </a>


                </form>

            </div>

        </div>

    </div>
</section>

@endsection