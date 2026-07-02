
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('PAGES SE DETENDRE.css')}}">
    <title>MANGER</title>
</head>
<body>
    
    <header class="header">
    @include('components.header')

        <h1 class="title">Trouver le divertissement qu'il vous faut</h1>


        
        <div class="research ">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mx-auto text-center">
                    <form role="search" action="{{route('search')}}" method="get">
                        @csrf
                        <!-- <div class="mb-3">
                            <input class="form-control rounded-pill " type="search" placeholder="Catégorie de plat (plat local, plat chinois....)" aria-label="Search">
                        </div> -->
                        <div class="mb-3">
                            <input class="form-control rounded-pill  " type="text" placeholder="Quelle cuisine ou plât rechercher -vous? ( ex: cuisine africne, cuisine européene. .....)" name='search' aria-label="Search">
                        </div>
                        <button class="btn btn-dark rounded-pill custom-font" type="submit">Rechercher</button>
                    </form>
                </div>
            </div>
        </div>

        </div>
        
        
        
        
       
    </header>

    <section class="catogeries">
        <h2>Catégories</h2>
        <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-3">
            <div class="card">
                <img src="kartingcanvas.PNG" class="card-img-top" alt="...">
                <div class="card-body">
                    <a href=""><h5 class="card-title text-center">Activités en plein air</h5></a>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <img src="weibiland.PNG" class="card-img-top" alt="...">
                <div class="card-body">
                    <a href="{{asset('/activityindoor')}}"><h5 class="card-title text-center">Activités en salle</h5></a>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <img src="bangré.PNG" class="card-img-top" alt="...">
                <div class="card-body">
                    <a href=""><h5 class="card-title text-center">Espace vert</h5></a>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                </div>
            </div>
        </div>
    </div>
</div>

    </section>
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="footer-center">
                    <img src="LOGO FINAL.png"  class="logofooter"  alt="">
                </div>
                <div class="footer-left">
                    <span>Contactez -Nous</span>
                </div>
                <div class="footer-right">
                    <span>Copyright 2023 Evasion.com</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>