<!doctype html>
<html lang="en">

<head>
    <title>login</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />

    <!-- CDN Font Awesome -->
     <link 
        rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <div class="d-flex align-items-center justify-content-center" style="height: 50vh;">
        <div class="card w-50 mx-auto border-0">
            <div class="card-header bg-white border-0 py-3">
                <h1 class="text-center text-primary fw-bold display-4">
                    LOGIN 
                    <i class="fa-solid fa-right-to-bracket"></i>
                </h1>
            </div>
            <div class="card-body">
                <form action="../actions/login.php" method="post">
                    <div class="d-flex align-items-center mb-3">
                        <label for="username" class="form-label me-3 mb-0">Username</label>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Username">
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <label for="password" class="form-label me-3 mb-0">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary w-75 rounded-1 mb-2">Login</button>
                        <a href="#" class="btn btn-danger rounded-1" data-bs-toggle="modal" data-bs-target="#registerModal">Create an Account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-5 rounded-0 border-0 shadow-lg">

                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>

                <div class="modal-header border-0 text-center justify-content-center">
                    <h1 class="text-danger fw-bold mb-0">
                        <i class="fa-solid fa-user-plus"></i>
                        Registration
                    </h1>
                </div>

                <div class="modal-body">
                    <form action="../actions/register.php" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-danger w-100">Register</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
  </div> <!-- modal end -->

    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>