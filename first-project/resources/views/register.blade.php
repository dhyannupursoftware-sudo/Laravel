<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | City Management</title>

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

        .register-box{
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
            margin-bottom:10px;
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

        .btn-register{
            height:45px;
            border-radius:10px;
            font-weight:600;
            background:#4f46e5;
            border:none;
        }

        .btn-register:hover{
            background:#4338ca;
        }

        .extra-links{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .input-group-text{
            width:45px;
            justify-content:center;
        }
    </style>
</head>

<body>

<div class="register-box">

    <div class="logo">🌍 City Management</div>
    <div class="subtitle">Create your account</div>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <!-- Email -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <!-- Password -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
            <span class="input-group-text" onclick="togglePass()" style="cursor:pointer">
                <i class="bi bi-eye"></i>
            </span>
        </div>

        <!-- City -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
            <input type="text" name="city_name" class="form-control" placeholder="City" required>
        </div>

        <!-- Age -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
            <input type="number" name="age" class="form-control" placeholder="Age" required>
        </div>

        <button class="btn btn-register text-white w-100">
            Create Account
        </button>
    </form>

    <div class="extra-links">
        Already have account?
        <a href="/login">Login</a>
    </div>

</div>


<script>
function togglePass(){
    let pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
