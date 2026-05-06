@extends('layouts.master')
@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <a class="btn btn-primary" href="{{ route('admin.create') }}">
                    + Tambah Admin
                </a>
            </div>

            <div class="card-body">

                <table class="table table-bordered text-center datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Admin</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($admin as $a)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $a->nama_admin }}</td>
                                <td>{{ $a->username }}</td>
                                <td>{{ $a->email }}</td>

                                <td>

                                    <a class="btn btn-warning" href="{{ route('admin.edit', $a->id) }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <a class="btn btn-danger"
                                       href="{{ route('admin.destroy', $a->id) }}"
                                       onclick="return confirm('Yakin barang mau dihapus ?')">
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

</div>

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