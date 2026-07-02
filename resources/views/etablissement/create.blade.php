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
                <div class="mt-5 mx-auto">
                    <div class="card ">
                        <div class="card-header text-center pt-4">
                            <h5>Enregistrer un établissement</h5>
                        </div>

                       
                        <div class="card-body row">
                            <form role="form" class="row" action="{{route('etablissement.store')}}" method="post" enctype="multipart/form-data">
                                <div class="col-6">
                                        @csrf
                                        <div>
                                            <input type="hidden" value="{{ Auth::user()->id }}" name="user_id" id="">
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" class="form-control" name="name"
                                                placeholder="nom de l'établissementt">
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" class="form-control" name="ouverture"
                                                placeholder="heure d'ouverture(exemple: 08h00)">
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" class="form-control" name="fermeture"
                                                placeholder="heure de fermeture(exemple: 20h00)">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="textAreaExample">Image 1</label>
                                            <input type="file" class="form-control" name="picture1">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="textAreaExample">Image 2</label>
                                            <input type="file" class="form-control" name="picture2">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="textAreaExample">Image 3</label>
                                            <input type="file" class="form-control" name="picture3">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="textAreaExample">Image 4</label>
                                            <input type="file" class="form-control" name="picture4">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="textAreaExample">Image 5</label>
                                            <input type="file" class="form-control" name="picture5">
                                        </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <select class="form-select" name="category_id" >
                                            @foreach ($categories as $categorie)
                                            <option value="{{$categorie->id}}">{{ $categorie->label }}</option>
                                            @endforeach
                                        </div>
                                    </select> 
                                    <div class="mb-3">
                                        <select class="form-select" name="ville_id">
                                            @foreach ($villes as $ville)
                                            <option value="{{$ville->id}}" >{{ $ville->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <select class="form-select" name="type_id">
                                            @foreach ($types as $type)
                                            <option value="{{$type->id}}" >{{ $type->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="localisation"
                                            name="localisation">
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="contact" name="contact">
                                    </div>
                                    <div class="form-outline">
                                        <label class="form-label" for="textAreaExample">Message</label>
                                        <textarea class="form-control" name="description" id="textAreaExample1" rows="5"></textarea>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit"
                                            class="btn bg-gradient-dark w-100 my-4 mb-2">S'enregistrer</button>
                                    </div>
                                </form>
                           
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
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>
