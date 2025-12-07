<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to MBG - Makan Bersama Gratis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="display-3 mb-4">
                <i class="bi bi-heart-fill text-danger"></i> MBG
            </h1>
            <h2 class="mb-4">Makan Bersama Gratis</h2>
            <p class="lead text-muted">Vote untuk menu makanan favorit Anda setiap hari!</p>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-box-arrow-in-right fs-1 text-primary mb-3"></i>
                        <h4 class="mb-3">Already a Member?</h4>
                        <p class="text-muted mb-4">Login to start voting for tomorrow's menu</p>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-person-plus fs-1 text-success mb-3"></i>
                        <h4 class="mb-3">New Here?</h4>
                        <p class="text-muted mb-4">Join us and start voting for your favorite meals</p>
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-4 text-center">
                <i class="bi bi-calendar-check fs-1 text-info"></i>
                <h5 class="mt-3">Daily Voting</h5>
                <p class="text-muted">Vote for tomorrow's menu every day</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-trophy fs-1 text-warning"></i>
                <h5 class="mt-3">Popular Choice</h5>
                <p class="text-muted">The most voted menu wins!</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-emoji-smile fs-1 text-success"></i>
                <h5 class="mt-3">Free Meals</h5>
                <p class="text-muted">Enjoy free meals together</p>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5 bg-light">
        <p class="text-muted mb-0">&copy; {{ date('Y') }} MBG - Makan Bersama Gratis. All rights reserved.</p>
    </footer>
</body>
</html>
