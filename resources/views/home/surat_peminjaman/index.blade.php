@extends('layouts.master')
@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <a class="btn btn-primary" href="{{ route('surat_peminjaman.create') }}">
                    + Tambah surat peminjaman
                </a>
            </div>

            <div class="card-body">
                <table class="table table-bordered text-center datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pegawai</th>
                            <th>No Surat</th>
                            <th>Tanggal Surat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($surat_peminjaman as $s)
                        <tr>

                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->pegawai->nama_pegawai ?? '-' }}</td>
                            <td>{{ $s->no_surat }}</td>
                            <td>{{ $s->tanggal_surat }}</td>
                            <td>{{ $s->tanggal_pinjam }}</td>
                            <td>{{ $s->tanggal_kembali }}</td>
                            <td>

                                <a class="btn btn-warning"
                                   href="{{ route('surat_peminjaman.edit', $s->id) }}">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a class="btn btn-danger"
                                   href="{{ route('surat_peminjaman.destroy', $s->id) }}"
                                   onclick="return confirm('Yakin surat mau dihapus ?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>

                                <a class="btn btn-success"
                                   href="{{ route('surat_peminjaman.cetak', $s->id) }}"
                                   target="_blank">
                                    <i class="fas fa-print"></i> Cetak
                                </a>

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