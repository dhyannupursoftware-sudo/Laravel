<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>City Users Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            transition:0.3s;
        }

        /* ---------- LIGHT THEME ---------- */
        body.light{
            background: linear-gradient(135deg,#667eea,#764ba2);
            color:#000;
        }

        /* ---------- DARK THEME ---------- */
        body.dark{
            background:#121212;
            color:#fff;
        }

        body.dark .card{
            background:#1e1e1e;
            color:#fff;
        }

        body.dark .table{
            color:#fff;
        }

        body.dark .table-dark{
            background:#000;
        }

        body.dark footer{
            background:#000;
            color:#bbb;
        }

        /* HEADER */
        .navbar{
            background: rgba(0,0,0,0.75);
        }

        .brand-title{
            font-weight:700;
            letter-spacing:1px;
            font-size:20px;
        }

        .main-card{
            border-radius:18px;
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
        }

        .welcome-badge{
            background:#ffc107;
            color:black;
            font-weight:600;
            padding:6px 12px;
            border-radius:20px;
        }

        footer{
            margin-top:auto;
            padding:12px;
            text-align:center;
        }
    </style>
</head>


<body class="light">


<!-- ================= HEADER ================= -->
<nav class="navbar navbar-dark px-4">

    <span class="navbar-brand brand-title">🌍 City Management System</span>

    <div class="text-white fw-bold">
        Dashboard Panel
    </div>

    <div class="d-flex align-items-center gap-2">

        <span class="welcome-badge">
            👋 {{ session('user_name') }}
        </span>

        <a href="{{ route('city.index') }}" class="btn btn-info btn-sm">Query Builder</a>
        <a href="{{ route('join.index') }}" class="btn btn-secondary btn-sm">Joins</a>

        <!-- THEME BUTTON -->
        <button onclick="toggleTheme()" class="btn btn-light btn-sm">
            <i id="themeIcon" class="bi bi-moon"></i>
        </button>

        <a href="/logout" class="btn btn-danger btn-sm" style="margin-left: 30px">Logout</a>
    </div>
</nav>



<!-- ================= MAIN ================= -->
<div class="container my-5">

    <div class="card main-card p-4">

        <h3 class="text-center text-primary fw-bold mb-4">
            👥 City Users Management (ORM)
        </h3>

        <table class="table table-hover table-bordered text-center align-middle table-striped">

            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>City</th>
                <th>Age</th>
                <th width="170">Action</th>
            </tr>
            </thead>

            <tbody>
            @foreach($city as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->password }}</td>
                    <td><span class="badge bg-success">{{ $item->city_name }}</span></td>
                    <td>{{ $item->age }}</td>
                    <td>
                        <a href="{{ route('users.edit',$item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('users.delete',$item->id) }}" class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete sure?')">Delete</a>
                    </td>
                </tr>
            @endforeach
            </tbody>

        </table>

    </div>
</div>



<!-- ================= FOOTER ================= -->
<footer style="background-color: black;color:white;">
    © 2026 City Management System | Made with ❤️ using Laravel + Bootstrap
</footer>



<!-- ================= THEME SCRIPT ================= -->
<script>
let body = document.body;
let icon = document.getElementById("themeIcon");

// load saved theme
let saved = localStorage.getItem("theme");
if(saved){
    body.className = saved;
    icon.className = saved === "dark" ? "bi bi-sun" : "bi bi-moon";
}

function toggleTheme(){
    body.classList.toggle("dark");
    body.classList.toggle("light");

    let current = body.classList.contains("dark") ? "dark" : "light";
    localStorage.setItem("theme", current);

    icon.className = current === "dark" ? "bi bi-sun" : "bi bi-moon";
}
</script>

</body>
</html>
