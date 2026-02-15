<!DOCTYPE html>
<html>
<head>
    <title>Orders List</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }
        .card{
            border-radius:15px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }
        .title{
            font-weight:600;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card p-4">

        <h3 class="mb-4 title text-center">🛒 Users Orders List   <div class="d-flex justify-content-between">
            <a href="{{ route('user.index') }}" class="btn btn-outline-secondary bg-primary text-white">
                ← Back
            </a></h3>

        <table class="table table-bordered table-striped table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>User Name</th>
                    <th>Product</th>
                    <th>Price (₹)</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $index => $row)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->product }}</td>
                    <td class="text-success fw-bold">{{ $row->price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
