
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('page restaurant.css')}}">
    <title>PAGE DE RESTAURANT</title>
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

<section class="carousel">
       <div class="container">
            <div class="row">
                <div class="col">
                <img src="{{ asset('image/' . $restaurant->picture1)}}"  alt="...">
                </div>
           </div>
        </div>
    </section>

    <div class="inforesto">
        <div class="container">
            <div class="row">
                <h1>{{ $restaurant->name }}</h1>
                <p>{{ $restaurant->category->label }}</p>
                <p>{{ $restaurant->description }}</p>
                <p>{{ $restaurant->ouverture }}/{{ $restaurant->fermeture }}</p>
                <button class="favoris"><a href="">Enrégistrer en favoris</a></button>
            </div>
        </div>
    </div>

    <div class="carte">
        <div class="container">
            <div class="row">
                <p>Localisation et contact</p>
                <div class="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15591.762270402533!2d-1.5280893!3d12.3197872!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xe2e97c7e32f419d%3A0xe05ac7749cd5aa79!2sSUNSET%20OUAGA!5e0!3m2!1sfr!2sbf!4v1703259692049!5m2!1sfr!2sbf" width="1000" height="242" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="gps">
                    <a href="https://maps.app.goo.gl/1Qkq2XjCFiBm7csL8">Suivre l'itinéraire</a>
                    <br>
                    <br>
                    <span>226 {{ $restaurant->contact }}</span>
                    
                </div>
            </div>
        </div>
    </div>

    <footer>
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
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>