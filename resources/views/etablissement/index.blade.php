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
                 


                    <h6>Liste des etablissements</h6>
                    <p class="text-end ">
                        <a href="{{route('etablissement.create')}}">
                            <button class="btn btn-primary">Ajouter un etablissement</button>
                        </a>
                    </p>
                  </div>
                  <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                      <table class="table align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nom </th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ville </th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">categories</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">type </th>
                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                          </tr>
                        </thead>
                     
                                @forelse ($etablissements as $etablissement)
                                <tbody>
                        <tr>
                          <td>
                            <p class="text-xs font-weight-bold mb-0">{{ $etablissement->name }}</p>
                          </td>
                          <td>
                            <p class="text-xs font-weight-bold mb-0">{{ $etablissement->ville->label }}</p>
                          </td>
                          <td>
                            <p class="text-xs font-weight-bold mb-0">{{ $etablissement->category->label }}</p>
                          </td>
                          <td>
                            <p class="text-xs font-weight-bold mb-0">{{ $etablissement->type->label }}</p>
                          </td>
                          <td class="align-middle text-center text-sm">
                           <form action="{{ route('etablissement.destroy',$etablissement->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="alerte()" type="submit">
                                <i class="fas fa-trash">
                                </i>
                                Supprimer
                            </button>
                            <script>
                            function alerte() {
                                alert('Voulez-vous vraiment retirer cette catégorie ?')
                            }
                            </script>
                        </form>
                          </td>
                        </tr>
                      </tbody>
                                @empty
                                    
                                <h6 class="alert alert-warning text-white text-center">Aucune etablissement</h6>
                                @endforelse
                    
                          
                      </table>
                    </div>
                  </div>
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
    <script src="../assets/js/plugins/chartjs.min.js"></script>
    <script src="../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>
