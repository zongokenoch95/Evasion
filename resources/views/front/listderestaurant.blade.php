
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="liste de restaurants.css">
    <title>Liste de restaurant</title>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="row">
                <div class="col-2  my-3">
                    <img src="LOGO FINAL.png" class="logoheader" alt="">
                </div>
               <nav class="col-8">
                   <ul class="nav-list">
                        <li class="list"><a href="">Manger</a></li>
                        <li class="list"><a href="">Se détendre</a></li>
                        <li class="list"><a href="">Dormir</a></li>
                   </ul>
                </nav>
                <div class="col-2 my-4 ">
                    <button class="connexion">Se connecter</button>
                </div>
            </div>
        </div>
    </header>

    <section class="catogeries">

        <div class="container">
            
            <div class="firstcategory">
                <div class="row">
                  @foreach ($restaurants as $restaurant)
                  <div class="col-3">
                        <div class="card" style="width: 275px;">
                        <img src="{{ asset('image/' . $restaurant->picture1)}}" class="card-img-top" alt="...">
                            <div class="card-body">
                              <a href="{{ route('restaurantpresentation.show',$restaurant->id) }}"><h5 class="card-title text-center">{{  $restaurant->category->label}}</h5> </a>
                            </div>
                        </div>
                    </div>
                  @endforeach    
                </div>
            </div>

            <!-- <div class="secondcategory">
                <div class="row">
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="VIDALOCADESIGN.png" class="card-img-top" alt="...">
                            <div class="card-body">
                              <a href=""><h5 class="card-title text-center">Vida Loca</h5> </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="Designsunset.png" class="card-img-top" alt="...">
                            <div class="card-body">
                              <a href=""><h5 class="card-title text-center">sunset Ouaga</h5> </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="DesignUPRIGHT.png" class="card-img-top" alt="...">
                            <div class="card-body">
                              <a href=""><h5 class="card-title text-center">Up Right Café</h5> </a>
                            </div>
                        </div>
                    </div> 
                    <div class="col-3">
                        <div class="card" style="width: 275px;">
                            <img src="Designpetitparis.png" class="card-img-top" alt="...">
                            <div class="card-body">
                             <a href=""><h5 class="card-title text-center">Petit Paris</h5> </a> 
                            </div>
                        </div>
                    </div>    
                </div>
            </div> -->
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