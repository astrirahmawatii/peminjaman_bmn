@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <a class="btn btn-primary" href="{{ route('barang.create') }}">
                    + Tambah Barang
                </a>
            </div>

            <div class="card-body">

                <table class="table table-bordered text-center datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <th>Kode</th>
                            <th>Jenis</th>
                            <th>Merk</th>
                            <th>Jumlah</th>
                            <th>Tahun</th>
                            <th>Nilai</th>
                            <th>Sumber</th>
                            <th>Lokasi</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($barang as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if(empty($b->gambar) || $b->gambar == 'nopoto.jpg')
                                    <img 
                                        src="{{ asset('image/nophoto.jpeg') }}" 
                                        class="rounded" 
                                        style="width: 80px; height: auto;" >
                                @else
                                    <img 
                                        src="{{ asset('image/'.$b->gambar) }}" 
                                        class="rounded" 
                                        style="width: 80px; height: auto;">
                                @endif
                            </td>
                            <td>{{ $b->nama_barang }}</td>
                            <td>{{ $b->kode_barang }}</td>
                            <td>{{ $b->jenis_barang }}</td>
                            <td>{{ $b->merk }}</td>
                            <td>{{ $b->jumlah_barang }}</td>
                            <td>{{ $b->tahun_perolehan }}</td>
                            <td>{{ $b->nilai_perolehan }}</td>
                            <td>{{ $b->sumber_perolehan }}</td>
                            <td>{{ $b->lokasi }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a 
                                        class="btn btn-warning btn-sm"
                                        href="{{ route('barang.edit', $b->id) }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <a 
                                        class="btn btn-danger btn-sm"
                                        href="{{ route('barang.destroy', $b->id) }}"
                                        onclick="return confirm('Yakin data mau dihapus ?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>

                                </div>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</section>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    confirmButtonColor: '#FFD700'
})
</script>
@endif

@endsection