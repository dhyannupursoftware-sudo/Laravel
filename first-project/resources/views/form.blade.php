<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-card {
            width: 380px;
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .form-title {
            font-weight: 700;
            color: #4e54c8;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .product-box {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 10px;
        }
    </style>
</head>
<body>

<form action="{{route('form')}}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-card">
        <h3 class="text-center mb-4 form-title">🔐 LOGIN FORM</h3>

        <div class="form-floating mb-3">
            <input type="text" name="fname" class="form-control" id="name" placeholder="Enter Name" required>
            <label for="name">Full Name</label>
        </div>

        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email" required>
            <label for="email">Email Address</label>
        </div>

        <div class="form-floating mb-3">
            <input type="password" name="password" class="form-control" id="password" placeholder="Enter Password" required>
            <label for="password">Password</label>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">🎂 Date of Birth</label>
            <input type="date" name="birthday" class="form-control" required>
        </div>

        <div class="mb-3 product-box">
            <p class="fw-bold text-center mb-2">🛒 Select Products</p>
            <div class="d-flex justify-content-between">
                <div class="form-check">
                    <input type="checkbox" name="products[0][name]" value="Laptop" id="p1" class="form-check-input">
                    <label class="form-check-label" for="p1">Laptop</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="products[1][name]" value="Mobile" id="p2" class="form-check-input">
                    <label class="form-check-label" for="p2">Mobile</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="products[2][name]" value="Tablet" id="p3" class="form-check-input">
                    <label class="form-check-label" for="p3">Tablet</label>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">📷 Upload Photo</label>
            <input type="file" name="photo" class="form-control" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg"> Submit</button>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
