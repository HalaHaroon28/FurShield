<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Navbar + Sidebar Black Theme</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background-color: #f8f8f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #121212;
            overflow-x: hidden;
        }

        .navbar {
            background-color: #121212 !important;
            box-shadow: 0 2px 8px rgb(0 0 0 / 0.4);
            border-bottom: 1px solid #222;
            padding: 0.6rem 1.25rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1100;
        }

        .navbar .container-fluid {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #0dcaf0 !important;
            letter-spacing: 1.2px;
            user-select: none;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover {
            color: #38d9f9 !important;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            color: #ccc !important;
            font-weight: 500;
            font-size: 1rem;
            transition: color 0.3s ease;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:focus {
            color: #0dcaf0 !important;
            background-color: rgba(13, 202, 240, 0.1);
            text-decoration: none;
        }

        .navbar-toggler {
            border: none;
            background: none;
            filter: brightness(140%);
            transition: filter 0.3s ease;
        }

        .navbar-toggler:hover {
            filter: brightness(180%);
            cursor: pointer;
        }

        .navbar-toggler-icon {
            filter: invert(100%);
            width: 28px;
            height: 28px;
        }

        #sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            width: 220px;
            height: calc(100vh - 56px);
            background-color: #000;
            color: #eee;
            padding-top: 1.5rem;
            box-shadow: 3px 0 12px rgb(0 0 0 / 0.8);
            border-right: 1px solid #222;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            z-index: 1050;
            transition: transform 0.3s ease;
            transform: translateX(0);
        }

        #sidebar a {
            color: #eee;
            text-decoration: none;
            padding: 14px 25px;
            font-weight: 600;
            font-size: 1rem;
            border-left: 4px solid transparent;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            user-select: none;
            transition:
                background-color 0.3s ease,
                color 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease;
            border-radius: 0 6px 6px 0;
            box-shadow: inset 0 0 0 0 #0dcaf0;
        }

        #sidebar a:hover,
        #sidebar a:focus {
            background-color: #0dcaf0;
            color: #000 !important;
            border-left-color: #38d9f9;
            box-shadow: inset 5px 0 15px -2px #38d9f9;
            text-decoration: none;
            outline: none;
        }

        #sidebar a.active {
            background-color: #0a8db0;
            color: #fff !important;
            border-left-color: #0adcf0;
            box-shadow: inset 5px 0 15px -2px #0adcf0;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            #sidebar {
                top: 56px;
                height: auto;
                width: 100%;
                max-width: 100%;
                transform: translateX(-100%);
                box-shadow: 0 4px 20px rgb(0 0 0 / 0.9);
                border-right: none;
                border-bottom: 1px solid #222;
            }

            #sidebar.show {
                transform: translateX(0);
            }
        }

        main {
            margin-left: 220px;
            padding: 80px 20px 20px 20px;
            color: #121212;
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">FURSHEILD</a>

            <button class="navbar-toggler" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand mx-auto text-center" href="#">ADMIN</a>

            <div class="d-flex">
                <ul class="navbar-nav flex-row">
                    <li class="nav-item">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" class="nav-link"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <nav id="sidebar" aria-label="Sidebar Navigation">
        <a href="{{ route('admin.index') }}">Dashboard</a>
        <a href="{{ route('admin.products.index') }}">Products</a>
        <a href="{{ route('admin.categories.index') }}">Categories</a>
        <a href="{{ route('admin.vets') }}">Veterinarians</a>
        <a href="{{ route('admin.feedback') }}">Feedbacks</a>
        <a href="{{ route('admin.orders.index') }}">Orders</a>
        <a href="{{ route('admin.appointments.index') }}">Appointments</a>

    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    </script>
</body>

</html>