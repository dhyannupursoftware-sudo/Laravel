<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | City Management</title>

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
            font-family: 'Segoe UI', sans-serif;
        }

        /* Card */
        .login-box{
            width:100%;
            max-width:420px;
            background:white;
            padding:45px;
            border-radius:16px;
            box-shadow:0 10px 35px rgba(0,0,0,0.08);
        }

        .logo{
            font-weight:700;
            font-size:22px;
            text-align:center;
            margin-bottom:25px;
            color:#333;
        }

        .form-control{
            height:45px;
            border-radius:10px;
        }

        .btn-login{
            height:45px;
            border-radius:10px;
            font-weight:600;
            background:#4f46e5;
            border:none;
        }

        .btn-login:hover{
            background:#4338ca;
        }

        .extra-links{
            font-size:14px;
            text-align:center;
            margin-top:15px;
        }

        .alert{
            font-size:14px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="logo">
        🌍 City Management
    </div>

    <h5 class="text-center mb-4 text-muted">Sign in to your account</h5>

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password" class="form-control" required>
                <span class="input-group-text" onclick="togglePass()" style="cursor:pointer">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
        </div>

          <div class="extra-links">
        <a href="{{ route('forgot.form') }}" style="margin-left:200px;text-decoration:none;">Forgot Password?</a>
    </div>

        <button class="btn btn-login text-white w-100 mt-3">
            Login
        </button>
    </form>

    <div class="text-center mt-3">
    Don't have account?
    <a href="{{ route('register.form') }}">Register</a>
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
