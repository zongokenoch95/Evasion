
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="PAGES MANGER.css">
    <title>MANGER</title>
</head>
<body>
    <header class="header">
    @include('components.header')


        <h1>Trouver le restaurant qu'il vous faut</h1>

<<div class="research">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 mx-auto text-center">
                <form role="search" action="{{route('search')}}" method="get">
                    @csrf
                    <div class="mb-3">
                        <input class="form-control form-control-lg rounded-pill" type="text" placeholder="Quelle cuisine ou plat recherchez-vous? (ex: cuisine africaine, cuisine européenne, ...)" name="search" aria-label="Search">
                    </div>
                    <div class="boutonrecherche">
                       <button class="btn btn-dark  rounded-pill custom-font " type="submit">Rechercher</button> 
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

        </div>
        
    </header>

    <section class="catogeries">
        <h2>Catégories</h2>
        <div class="container">
            
                <div class="row">
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <a href="{{asset('/africaine')}}"><img src="ORW_Riisongo_5.PNG" class="card-img-top" alt="..." ></a>
                            <div class="card-body bg-light">
                              <a href="{{asset('/africaine')}}"><h5 class="card-title text-center">Cuisine locale / africaine</h5> </a>
                              
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="europe.PNG" class="card-img-top" alt="...">
                            <div class="card-body bg-light">
                              <a href="{{asset('/europeen')}}"><h5 class="card-title text-center">Cuisine européene</h5> </a>
                              
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <a href=""><img src="asie.png" class="card-img-top" alt="..."></a>
                            <div class="card-body bg-light">
                              <a href=""><h5 class="card-title text-center">Cuisine asiatique</h5> </a>
                              
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="americaine.png" class="card-img-top" alt="...">
                            <div class="card-body bg-light">
                              <a href=""><h5 class="card-title text-center">Cuisine américaine</h5> </a>
                              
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
                    <span>77121289 / 63885555</span>
                </div>
                <div class="footer-right">
                    <span>Copyright 2023 Evasion.com</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>