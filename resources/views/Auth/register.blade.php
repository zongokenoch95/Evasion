 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title>
        Argon Dashboard 2 by Creative Tim
    </title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="">
    <main class="main-content  mt-0">
        <div class="container">
            <div class="row  justify-content-center">
                <div class="col-xl-4 col-lg-5 mt-5 col-md-7 mx-auto">
                    <div class="card ">
                        <div class="card-header text-center pt-4">
                            <h5>S'inscrire</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('register') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="firstname" placeholder="Nom">
                                    @error('firstname')
                                        <h6 class="fw-bold mt-1 text-danger">{{ $message }}
                                        @enderror
                                </div>
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="lastname" placeholder="Prenom(s)">
                                    @error('lastname')
                                        <h6 class="fw-bold mt-1 text-danger">{{ $message }}
                                        @enderror
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" name="email" placeholder="Email"
                                        aria-label="Email">
                                    @error('email')
                                        <h6 class="fw-bold mt-1 text-danger">{{ $message }}
                                        @enderror
                                </div>
                                <div class="mb-3">
                                    <input type="password" class="form-control" name="password"
                                        placeholder="Mot de passe" aria-label="Password">
                                    @error('password')
                                        <h6 class="fw-bold mt-1 text-danger">{{ $message }}
                                        @enderror
                                </div>
                                <div class="text-center">
                                    <button type="submit"
                                        class="btn btn-lg btn-warning w-100 my-4 mb-2">S'enregistrer</button>
                                </div>
                                <p class="text-sm mt-3 mb-0">Avez-vous un compte? <a href="{{asset('login')}}"
                                        class="text-warning font-weight-bolder">se connecter</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>
