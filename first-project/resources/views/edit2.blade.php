<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User | City Management</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            height:100vh;
            background:#f5f7fb;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI', sans-serif;
        }

        .edit-box{
            width:100%;
            max-width:460px;
            background:white;
            padding:40px;
            border-radius:16px;
            box-shadow:0 10px 35px rgba(0,0,0,0.08);
        }

        .logo{
            font-weight:700;
            font-size:22px;
            text-align:center;
            margin-bottom:8px;
        }

        .subtitle{
            text-align:center;
            color:#777;
            font-size:14px;
            margin-bottom:25px;
        }

        .form-control{
            height:45px;
            border-radius:10px;
        }

        .input-group-text{
            width:45px;
            justify-content:center;
        }

        .btn-update{
            height:45px;
            border-radius:10px;
            font-weight:600;
            background:#4f46e5;
            border:none;
        }

        .btn-update:hover{
            background:#4338ca;
        }

        .btn-back{
            height:45px;
            border-radius:10px;
        }
    </style>
</head>

<body>

<div class="edit-box">

    <div class="logo">🌍 City Management</div>
    <div class="subtitle">Update user details</div>

    <form action="{{ route('city.update',$us->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="name" value="{{ $us->name }}" class="form-control">
        </div>

        <!-- Email -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ $us->email }}" class="form-control">
        </div>

        <!-- City -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
            <input type="text" name="city_name" value="{{ $us->city_name }}" class="form-control">
        </div>

        <!-- Age -->
        <div class="mb-4 input-group">
            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
            <input type="number" name="age" value="{{ $us->age }}" class="form-control">
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('city.index')}}" class="btn btn-outline-secondary btn-back w-50">
                ← Back
            </a>

            <button type="submit" class="btn btn-update text-white w-50">
                Update
            </button>
        </div>

    </form>

</div>

</body>
</html>
