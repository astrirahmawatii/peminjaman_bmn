<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PSDMBP</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f4f6f9;
        }

        /* BOX LOGIN */
        .login-box{
            max-width:500px;
            min-height:500px;
            margin:80px auto;
            padding:40px 30px;
            background:#ffffff;
            border-radius:12px;
            box-shadow:0 0 20px rgba(0,0,0,0.6);
        }

        /* LOGO */
        .logo img{
            width:150px;
            display:block;
            margin:0 auto 20px auto;
        }

        /* JUDUL */
        .login-box h4{
            text-align:center;
            font-weight:bold;
            margin-bottom:20px;
        }

        /* INPUT */
        .form-control{
            border-radius:8px;
            border:1px solid #000;
            padding:10px;
        }

        /* BUTTON LOGIN */
        .login-btn{
            background-color:#FFD700;
            border:none;
            border-radius:8px;
            padding:10px;
            font-weight:bold;
            color:#000;
        }

        .login-btn:hover{
            background-color:#FFD700;
            color:#000;
        }

        .login-btn:focus{
            background-color:#FFD700;
            color:#000;
            box-shadow:none;
        }

        .login-btn:active{
            background-color:#FFD700 !important;
            color:#000 !important;
        }

    </style>
</head>

<body>

    <div class="login-box">

        <div class="logo">
            <img src="{{ asset('assets/images/logo psdmbp.png') }}">
        </div>

        <h4>Sistem Informasi Peminjaman Barang</h4>
        <h4>Login</h4>

        <form action="{{ route('actionLogin') }}" method="POST">
            @csrf

            <div class="mb-3">
                <input 
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Email"
                    required
                >
            </div>

            <div class="mb-3">
                <input 
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Password"
                    required
                >
            </div>

            <div class="d-grid">
                <button type="submit" class="login-btn">
                    Login
                </button>
            </div>

        </form>

    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Login Berhasil',
            text: '{{ session('success') }}',
            confirmButtonColor: '#FFD700'
        })
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33'
        })
        @endif

        @if(session('logout'))
        Swal.fire({
            icon: 'success',
            title: 'Logout Berhasil',
            text: '{{ session('logout') }}',
            confirmButtonColor: '#FFD700'
        })
        @endif

        document.getElementById('btnLogout')?.addEventListener('click', function(e){
            e.preventDefault();

            Swal.fire({
                title: 'Yakin ingin logout?',
                text: "Anda akan keluar dari sistem",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#FFD700',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if(result.isConfirmed){
                    document.getElementById('logoutForm').submit();
                }

            });

        });

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>