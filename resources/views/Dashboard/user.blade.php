<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title>
        Dashboard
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

<body class="g-sidenav-show   bg-gray-100">
<div class="min-height-200 bg-white position-absolute w-100"></div>
    @include('components.sidebar')
    <main class="main-content position-relative border-radius-lg ">
        <!-- Navbar -->
        
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            @include('components.secondnavbar')
        </div>

        </div>
        </div>
        </div>
        </div>
        <div class="container-fluid py-4">
            <div class="row">
              <div class="col-12">
                <div class="card mb-4">
                  <div class="card-header pb-0">
                    @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close ml-1 btn -ml-3" data-dismiss="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-x-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                <path
                                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </button>
                        <strong>{{ $message }}</strong>
                    </div>
                    @endif
                    <h6>Liste des administrateurs</h6>
                    <p class="text-end ">
                        <a href="{{asset('addAdmin')}}">
                            <button class="btn btn-primary">Ajouter un admin</button>
                        </a>
                    </p>
                  </div>
                  <div class="card-body px-0 pt-0 pb-2 ">
                    <div class="table-responsive p-0 ">
                      <table class="table align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">identité</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Fonction</th>
                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                          </tr>
                        </thead>
                       @forelse ($users as $user)
                       <tbody>
                        <tr>
                          <td>
                            <div class="d-flex px-2 py-1">
                              <div class="d-flex flex-column justify-content-center">
                                <h6 class="mb-0 text-sm">{{$user->firstname}} {{$user->lastname}}</h6>
                                <p class="text-xs text-secondary mb-0">{{$user->email}}</p>
                              </div>
                            </div>
                          </td>
                          <td>
                            <p class="text-xs font-weight-bold mb-0">{{ $user->role->label }}</p>
                          </td>
                          <td class="align-middle text-center text-sm">
                           <form action="{{ route('userManage.destroy',$user->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="alerte()" type="submit">
                                <i class="fas fa-trash">
                                </i>
                                Supprimer
                            </button>
                            <script>
                            function alerte() {
                                alert('Voulez-vous vraiment retirer cet utilisateur ?')
                            }
                            </script>
                        </form>
                          </td>
                        </tr>
                      </tbody>
                       @empty
                           <h6 class="alert alert-warning text-white text-center">Aucun administrateur ajouté</h6>
                       @endforelse
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <footer class="footer">
  <div class="container  ">
    <div class="row text-center"> 
      <div class="col-12">
        <i class="fas fa-phone"></i><span>+226 77 12 12 89</span>
      </div>
      <div class="col-12">
        <span>Copyright 2023 Evasion.com</span>
      </div>
    </div>
  </div>
</footer>
  
    </main>

    
    
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/chartjs.min.js"></script>
    <script src="../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>
