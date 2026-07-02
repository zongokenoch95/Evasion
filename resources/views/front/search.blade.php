
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="search results.css">
    <title>MANGER</title>
</head>

<body>

<header class="header">
    @include('components.header')

    @include('components.research')

   
        
</header>
    <h2></h2>

    <section class="resultats">
        
    <h2>Résultats de la recherche</h2>
        <div class="container">
                <div class="row justify-content-center">
                @foreach ($evens as $even)
                <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="{{ asset('image/' . $even->picture1)}}" class="card-img-top" alt="...">
                            <div class="card-body">
                              <a href=""><h5 class="card-title text-center"></h5>{{  $even->name}} </a>
                            </div>
                            <h6>
                             {{ $even->category->label }}
                              </h6>
                              <h6>
                                Ouverture: {{$even->ouverture}}
                              </h6>
                              <h6>
                              Fermeture : {{$even->fermeture}}
                              </h6>
                              <h6>
                                Contact:{{$even->contact}}
                              </h6>
                        </div>
                    </div> 
                @endforeach  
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