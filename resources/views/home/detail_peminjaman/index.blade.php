@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <a href="{{ route('detail_peminjaman.create') }}" class="btn btn-primary">
                   + Tambah Detail Peminjaman
                </a>
            </div>

            <div class="card-body">

                <table class="table table-bordered text-center datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>No Surat</th>
                            <th>Jumlah</th>
                            <th>Lokasi Barang</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($detail_peminjaman as $d)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $d->barang->nama_barang ?? '-' }}
                                </td>

                                <td>
                                    {{ $d->no_surat }}
                                </td>

                                <td>
                                    {{ $d->jumlah }}
                                </td>

                                <td>
                                    {{ $d->lokasi_barang }}
                                </td>

                                <td>

                                    <a 
                                        href="{{ route('detail_peminjaman.edit', $d->id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form 
                                        action="{{ route('detail_peminjaman.destroy', $d->id) }}"
                                        method="POST"
                                        style="display:inline-block"
                                        onsubmit="return confirm('Yakin mau dihapus?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>

    </div>
</section>

@endsection