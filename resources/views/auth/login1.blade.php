<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- Link to FontAwesome for social media icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* General body styling */
        body {
            color: #000;
            overflow-x: hidden;
            height: 100%;
        }
        .logo {
            width: 200px;
            height: 100px;
            margin-top: 20px;
            margin-left: 35px;
        }

        .border-line {
            border-right: 1px solid #EEEEEE;
        }
        .line {
            height: 1px;
            width: 45%;
            background-color: #E0E0E0;
            margin-top: 10px;
        }

        .or {
            width: 10%;
            font-weight: bold;
        }

        .text-sm {
            font-size: 14px !important;
        }

        input, textarea {
            padding: 10px 12px;
            border: 1px solid lightgrey;
            border-radius: 2px;
            width: 100%;
            font-size: 14px;
            color: #2C3E50;
        }

        input:focus, textarea:focus {
            border: 1px solid #304FFE;
            outline-width: 0;
        }

        .btn-blue {
            background-color: #1A237E;
            width: 150px;
            color: #fff;
            border-radius: 2px;
            transition: 0.3s ease-in-out;
        }

        .btn-blue:hover {
            background-color: #000;
            cursor: pointer;
        }

        .bg-blue {
            color: #fff;
            background-color: #1A237E;
        }
    </style>
</head>
<body>
        <div class="card  border-0">
            <div class="row d-flex">
                <!-- Left section with logo and illustration -->
                <div class="col-lg-6">
                    <div class=" pb-5">
                        <div class="row">
                            <img src="assets1/img/18.png" alt="Company Logo" >
                        </div>
                        <div class="row px-3 justify-content-center mt-4 mb-5 border-line">
                            <img src="assets1/img/hero-img.png" alt="Illustration" >
                        </div>
                    </div>
                </div>
                <!-- Right section with login form -->
                <div class="col-lg-6">
                    <div class=" card border-0 px-4 py-5">
                        <!-- Social media login -->
                        <div class="text-center">
                          <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Hello! Pengguna Roomify</h2>
                          <p class="mt-2 text-sm text-gray-600">
                              Selamat datang kembali </span>
                          </p>
                        </div>
                        <!-- Divider -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                        <div class="row px-3 mb-4">
                            <div class="line"></div>
                            <small class="or text-center">Login</small>
                            <div class="line"></div>
                        </div>
                        <!-- Email input -->
                        <div class="row px-3">
                            <label class="mb-1"><h6 class="mb-0 text-sm">Email Address</h6></label>
                            <input class="mb-4" type="text" name="email" placeholder="Enter a valid email address">
                        </div>
                        <!-- Password input -->
                        <div class="row px-3">
                            <label class="mb-1"><h6 class="mb-0 text-sm">Password</h6></label>
                            <input type="password" name="password" placeholder="Enter password">
                        </div>
                        <!-- Remember me and forgot password -->
                        <div class="row px-3 mb-4">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input id="chk1" type="checkbox" name="chk" class="custom-control-input"> 
                                <label for="chk1" class="custom-control-label text-sm">Remember me</label>
                            </div>
                            <a href="#" class="ml-auto mb-0 text-sm">Forgot Password?</a>
                        </div>
                        <!-- Login button -->
                        <div class="row mb-3 px-3">
                            <button type="submit" class="btn btn-blue text-center">Login</button>
                        </div>
                        <!-- Register link -->
                        <div class="row mb-4 px-3">
                            <small class="font-weight-bold">Belum punya akun? <a class="text-danger" href="{{ route('register') }}">Register</a></small>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
</body>
</html>
