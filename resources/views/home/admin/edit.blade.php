@extends('layouts.master')

@section('content')

<section class="content pt-3">

    <div class="container-fluid">

        <div class="row justify-content-center">

            <div class="col-lg-12">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Edit Admin</h3>
                    </div>

                    <form action="{{ route('admin.update', $admin->id) }}" method="POST" enctype="multipart/form-data"> 
                        @method('PUT')
                        @csrf

                        <div class="card-body">

                            <div class="form-group">
                                <label>Nama Admin</label>
                                <input
                                    type="text"
                                    name="nama_admin"
                                    class="form-control"
                                    value="{{ old('nama_admin', $admin->nama_admin) }}"
                                    required
                                >
                                @error('nama_admin')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Username</label>
                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    value="{{ old('username', $admin->username) }}"
                                    required
                                >
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label>Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', $admin->email) }}"
                                    required
                                >
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                >
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            simpan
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