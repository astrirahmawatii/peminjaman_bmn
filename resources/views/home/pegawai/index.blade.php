@extends('layouts.master')

@section('content')

<section class="content pt-3">

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
                   + Tambah Pegawai
                </a>
            </div>

            <div class="card-body">

                <table class="table table-bordered text-center datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Pegawai</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Unit Kerja</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($pegawai as $p)

                        <tr>

                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->nama_pegawai }}</td>
                            <td>{{ $p->nip }}</td>
                            <td>{{ $p->jabatan }}</td>
                            <td>{{ $p->unit_kerja }}</td>

                            <td>

                                <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="{{ route('pegawai.destroy', $p->id) }}"
                                   class="btn btn-danger"
                                   onclick="return confirm('Yakin pegawai mau dihapus?')">
                                    <i class="fas fa-trash"></i> Hapus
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