@extends('layouts.master')

@section('content')

<section class="content pt-3">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-md-12">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Tambah Admin</h3>
                    </div>

                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        <div class="card-body">

                            <div class="form-group mb-3">
                                <label>Nama Admin</label>
                                <input
                                    type="text"
                                    name="nama_admin"
                                    class="form-control"
                                    required
                                >
                                @error('nama_admin')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label>Username</label>
                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    required
                                >
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label>Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    required
                                >
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label>Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    required
                                >
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="card-footer">

                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>

                            <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection