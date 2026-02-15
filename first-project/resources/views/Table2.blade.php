<!DOCTYPE html>
<html>
<head>
    <title>City Users Table</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .card{
            border-radius:18px;
            border:none;
        }

        .form-control{
            border-radius:10px;
            height:42px;
        }

        .form-control:focus{
            box-shadow:none;
            border-color:#667eea;
        }

        table{
            border-radius:12px;
            overflow:hidden;
        }

        th{
            text-align:center;
        }

        td{
            vertical-align:middle;
        }

        .btn{
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Card Wrapper -->
    <div class="card shadow-lg p-4">

        <h2 class="text-center text-primary fw-bold mb-4">
            🌍 City Users Management Created with Query Builder   <div class="d-flex justify-content-between">
            <a href="{{ route('user.index') }}" class="btn btn-outline-secondary bg-primary text-white">
                ← Back
            </a>
        </h2>


        <!--  Success Message -->
        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif


        <!--  Table -->
        <table class="table table-bordered table-hover table-striped text-center">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Age</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $us)
                <tr>
                    <td>{{ $us->id }}</td>
                    <td>{{ $us->name }}</td>
                    <td>{{ $us->email }}</td>

                    <td>
                        <span class="badge bg-success">
                            {{ $us->city_name }}
                        </span>
                    </td>

                    <td>{{ $us->age }}</td>

                    <td>
                        <a href="{{ route('city.edit',$us->id) }}"
                           class="btn btn-warning btn-sm me-2">
                           Edit
                        </a>

                        <a href="{{ route('city.delete',$us->id) }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete sure?')">
                           Delete
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

</body>
</html>
