@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3> Tambah Detail Peminjaman</h3>
            </div>

            <form action="{{ route('detail_peminjaman.store') }}" method="POST">
                @csrf

                <div class="card-body">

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

                    <hr>

                    <div id="barang-wrapper">

                        <div class="row barang-item">

                            <div class="col-md-4">
                                <label>Barang</label>

                                <select name="id_barang[]" class="form-control">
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
                                    name="jumlah[]"
                                    class="form-control"
                                >
                            </div>

                            <div class="col-md-4">
                                <label>Lokasi Barang</label>

                                <input 
                                    type="text"
                                    name="lokasi_barang[]"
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

                    <button 
                        type="button"
                        id="btn-tambah"
                        class="btn btn-success"
                    >
                        + Tambah Barang
                    </button>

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

                </div>

            </form>

        </div>

    </div>
</section>

<script>

    document.getElementById('btn-tambah').addEventListener('click', function(){

        let wrapper = document.getElementById('barang-wrapper')

        let item = document.querySelector('.barang-item').cloneNode(true)

        item.querySelectorAll('input').forEach(input => input.value = '')

        item.querySelectorAll('select').forEach(select => select.selectedIndex = 0)

        wrapper.appendChild(item)

    })

    document.addEventListener('click', function(e){

        if(e.target.classList.contains('btn-remove')){

            let items = document.querySelectorAll('.barang-item')

            if(items.length > 1){

                e.target.closest('.barang-item').remove()

            }

        }

    })

</script>

@endsection