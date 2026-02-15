<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | City Management</title>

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

        .reset-box{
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

        .btn-reset{
            height:45px;
            border-radius:10px;
            font-weight:600;
            background:#4f46e5;
            border:none;
        }

        .btn-reset:hover{
            background:#4338ca;
        }

        .extra-links{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .alert{
            font-size:14px;
        }
    </style>
</head>

<body>

<div class="reset-box">

    <div class="logo"> City Management</div>
    <div class="subtitle">Create your new password</div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif


    <form method="POST" action="{{ route('forgot.reset') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" id="password" name="password" class="form-control" required>
                <span class="input-group-text" onclick="togglePass()" style="cursor:pointer">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
        </div>

        <button class="btn btn-reset text-white w-100 mt-3 bg-success">
            Reset Password
        </button>
    </form>

    <div class="extra-links" style="text-decoration: none;">
         <a  href="{{ route('login')}}" style="text-decoration: none">
            Back To Login
         </a>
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
