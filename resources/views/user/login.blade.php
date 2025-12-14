<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Furshield</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        :root {
            --dark-blue: #0A192F;
            --mid-blue: #112240;
            --accent-blue: #1E3A8A;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --black: #000000;
            --transition: all 0.3s ease-in-out;
            --radius: 10px;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-gray);
            color: var(--black);
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        h1, h2, h3, h4, h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 80px 0;
            flex-grow: 1;
        }
        .login-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 50px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 2.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }
        .form-control {
            border-radius: var(--radius);
            border: 1px solid #d1d5db;
            padding: 12px 15px;
            font-size: 1rem;
            transition: var(--transition);
            margin-bottom: 20px;
        }
        .form-control:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.2);
            outline: none;
        }
        .btn-login {
            background: var(--accent-blue);
            color: var(--white);
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius);
            transition: var(--transition);
            width: 100%;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: var(--dark-blue);
            color: var(--white);
            transform: translateY(-3px);
        }
        .message {
            margin: 20px 0;
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: var(--radius);
            font-weight: 600;
        }
        .errors {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            border-radius: var(--radius);
            padding: 15px;
            margin-bottom: 25px;
            text-align: left;
            font-size: 0.95rem;
        }
        .errors ul {
            margin: 0;
            padding-left: 20px;
        }
        .register-link {
            margin-top: 30px;
            color: #555;
            font-size: 0.95rem;
        }
        .register-link a {
            color: var(--accent-blue);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }
        .register-link a:hover {
            color: var(--dark-blue);
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .login-card {
                padding: 30px 20px;
                margin: 0 15px;
            }
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
@include('user.navbar')
<div class="login-container mt-5">
    <div class="login-card">
        <h2 class="section-title">Login</h2>
        
        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif
        
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <div class="register-link">
            <p>No account? <a href="{{ route('register') }}">Register here</a></p>
        </div>
    </div>
</div>
@include('user.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>