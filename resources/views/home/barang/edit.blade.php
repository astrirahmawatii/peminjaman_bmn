@extends('layouts.master')

@section('content')

<section class="content">
    <div class="row">

        <div class="col-lg-12">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Edit Barang</h3>
                </div>

                <div class="card-body">

<form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">                        @csrf
                        @method('PUT')

                         <div class="mb-3">
                            <label class="form-label">Gambar</label>
                                <div class="mb-2">
                                    @if (!empty($barang->gambar))
                                        <img src="{{ url('images/' . $barang->gambar) }}" alt="Gambar Barang"
                                             class="rounded" style="max-width: 150px; height: auto;">
                                    @else
                                        <img src="{{ url('images/nophoto.jpg') }}" alt="Tidak Ada Gambar"
                                             class="rounded" style="max-width: 150px; height: auto;">
                                    @endif
                                </div>
                                <input type="file" class="form-control" name="gambar" id="gambar">
                            </div>
<!-- nama barang  -->
<div class="mb-3">
    <label for="" class="form-label">nama_barang</label>

    <input
        type="text"
        class="form-control"
        name="nama_barang"
        id=""
        placeholder=""
        value="{{ $barang->nama_barang }}"
    />

    @error('nama_barang')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- kode barang  -->
<div class="mb-3">
    <label for="" class="form-label">kode_barang</label>

    <input
        type="number"
        class="form-control"
        name="kode_barang"
        id=""
        placeholder=""
        value="{{ $barang->kode_barang }}"
    />

    @error('kode_barang')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- jenis barang -->
<div class="mb-3">
    <label for="" class="form-label">jenis barang</label>

    <input
        type="text"
        class="form-control"
        name="jenis_barang"
        id=""
        placeholder=""
        value="{{ $barang->jenis_barang }}"
    />

    @error('jenis_barang')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- merk  -->
<div class="mb-3">
    <label for="" class="form-label">merk</label>

    <input
        type="text"
        class="form-control"
        name="merk"
        id=""
        placeholder=""
        value="{{ $barang->merk }}"
    />

    @error('merk')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- jumlah barang -->
<div class="mb-3">
    <label for="" class="form-label">jumlah barang</label>

    <input
        type="number"
        class="form-control"
        name="jumlah_barang"
        id=""
        placeholder=""
        value="{{ $barang->jumlah_barang }}"
    />

    @error('jumlah_barang')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- tahun perolehan  -->
<div class="mb-3">
    <label for="" class="form-label">tahun perolehan</label>

    <input
        type="number"
        class="form-control"
        name="tahun_perolehan"
        id=""
        placeholder=""
        value="{{ $barang->tahun_perolehan }}"
    />

    @error('tahun_perolehan')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- nilai perolehan  -->
<div class="mb-3">
    <label for="" class="form-label">nilai perolehan</label>

    <input
        type="number"
        class="form-control"
        name="nilai_perolehan"
        id=""
        placeholder=""
        value="{{ $barang->nilai_perolehan }}"
    />

    @error('nilai_perolehan')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- sumber perolehan -->
<div class="mb-3">
    <label for="" class="form-label">sumber perolehan</label>

    <input
        type="text"
        class="form-control"
        name="sumber_perolehan"
        id=""
        placeholder=""
        value="{{ $barang->sumber_perolehan }}"
    >
    @error('sumber_perolehan')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- lokasi -->
<div class="mb-3">
    <label for="" class="form-label">lokasi</label>

    <input
        type="text"
        class="form-control"
        name="lokasi"
        id=""
        placeholder=""
        value="{{ $barang->lokasi }}"
    />

    @error('lokasi')
        <div class="alert alert-denger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    Simpan
</button>

<a class="btn btn-warning" href="{{ route ('admin.index') }}">
    kembali 
</a>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

</div>

@endsection