<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
            font-size:14px;
        }

        .sidebar{

            width:260px;
            min-height:100vh;
            background:linear-gradient(180deg,#4e54c8,#3f37ff);

        }

        .brand{

            font-size:22px;
            font-weight:700;
            color:#fff;

        }

        .sidebar a{

            color:#fff;
            text-decoration:none;
            padding:12px 18px;
            display:flex;
            align-items:center;
            gap:10px;
            border-radius:8px;
            margin-bottom:6px;
            transition:.2s;

        }

        .sidebar a:hover,
        .sidebar a.active{

            background:rgba(255,255,255,.18);

        }

        .menu-title{

            font-size:11px;
            color:#ddd;
            margin-top:18px;
            margin-bottom:8px;
            text-transform:uppercase;

        }

        .content{

            margin-left:260px;
            padding:30px;

        }

        .offcanvas{
            background: linear-gradient(180deg,#4e54c8,#3f37ff);
        }

        .offcanvas-body{
            padding:20px;
        }   

        .offcanvas .brand{
            color:#fff;
        }

        .offcanvas .menu-title{
            color:rgba(255,255,255,.7);
        }

        .offcanvas a{
            color:#fff;
            text-decoration:none;
            display:flex;
            align-items:center;
            gap:10px;
            padding:12px 18px;
            border-radius:8px;
            margin-bottom:6px;
        }

        .offcanvas a:hover,
        .offcanvas a.active{
            background:rgba(255,255,255,.15);       
        }
        
        @media (max-width:991px){

            .content{

                margin-left:0;
                padding:20px;

            }

        }

    </style>

</head>

<body>

{{-- Navbar Mobile --}}
<nav class="navbar navbar-light bg-white shadow-sm d-lg-none">

    <div class="container-fluid">

        <button class="btn btn-primary"
                data-bs-toggle="offcanvas"
                data-bs-target="#sidebar">

            <i class="bi bi-list"></i>

        </button>

        <span class="fw-bold">
            Dashboard Admin
        </span>

    </div>

</nav>

{{-- Sidebar Desktop --}}
<div class="sidebar position-fixed p-3 d-none d-lg-block">

    @include('layouts.admin-menu')

</div>

{{-- Sidebar Mobile --}}
<div class="offcanvas offcanvas-start text-bg-primary" tabindex="-1" id="sidebar">

    <div class="offcanvas-header">

        <h5 class="offcanvas-title">

            Halo Admin

        </h5>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas">
        </button>

    </div>

    <div class="offcanvas-body p-3">

        @include('layouts.admin-menu')

    </div>

</div>

<div class="content">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')

@if(session('success'))

<script>

Swal.fire({

    icon:'success',

    title:'Berhasil',

    text:@json(session('success')),

    confirmButtonColor:'#0d6efd'

});

</script>

@endif

<script>

document.querySelectorAll('.btn-delete').forEach(btn=>{

    btn.addEventListener('click',()=>{

        const form=btn.closest('.delete-form');

        Swal.fire({

            title:'Yakin hapus data?',

            text:'Data yang dihapus tidak dapat dikembalikan',

            icon:'warning',

            showCancelButton:true,

            confirmButtonText:'Hapus',

            cancelButtonText:'Batal',

            confirmButtonColor:'#dc3545'

        }).then((r)=>{

            if(r.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

</body>
</html>