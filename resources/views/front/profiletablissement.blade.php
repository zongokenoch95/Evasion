<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Profilrestaurant.css') }}">
    <title>PROFIL RESTAURANT</title>
</head>

<body>
    
    <header class="header">
    <div class="container">
        <div class="row ">
            <div class="col-3 my-2">
                <a href="{{asset('/')}}"><img src="{{asset('LOGO FINAL.png')}}" class="logoheader" alt="" ></a>
            </div>
           

            <nav class="col-5 py-4 ">
    <ul class="nav-list ">
        <li class="list "><a href="{{ asset('manger') }} ">Manger</a></li>
        <li class="list "><a href="{{asset('sedetendre')}}">Se détendre</a></li>
        <li class="list "><a href="">Dormir</a></li>
    </ul>
    </nav>
             
    <div class="col-4  d-flex justify-content-end">
    @auth
        <a href="{{asset('/')}}"><button class="btn rounded-pill border-warning text-light">Déconnexion</button></a>
    @endauth

    @guest
        <button class="inscrire"><a href="{{ asset('register') }}" class='text-decoration-none text-dark fw-bold'>S'inscrire</a></button>
        <button class="connexion"><a href="{{ asset('login') }}" class='text-decoration-none text-white fw-bold'>Se connecter</a></button>
    @endguest
    </div>
    </header>

    <section class="galerie">
    <div class="container w-75 ">     
        <div id="diaporama" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner ">
         
            <div class="carousel-item active">
                <img src="{{ asset('image/' . $africaine->picture1)}}" alt="" class="d-block w-100">
            </div>

              <div class="carousel-item">
                    <img src="{{ asset('image/' . $africaine->picture2)}}" alt="" class="d-block w-100">
                </div> 
                <div class="carousel-item">
                    <img src="{{ asset('image/' . $africaine->picture3)}}" alt="" class="d-block w-100">
                </div> 
                <div class="carousel-item">
                    <img src="{{ asset('image/' . $africaine->picture4)}}" alt="" class="d-block w-100">
                </div> 
                <div class="carousel-item">
                    <img src="{{ asset('image/' . $africaine->picture5)}}" alt="" class="d-block w-100">
                </div> 
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#diaporama" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#diaporama"data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

    </div>
</section>
    <section class="infos">
    <div class="container  w-75">
    <div class="row">
    <div class="col-6 bg-dark border px-2">
      <div class="p-3">
        <h3> {{ $africaine->name }}</h3>
        <h6>Catégorie</h6>
        <p>{{$africaine->category->label}}. </p>
        <h6>Description</h6>
        <p>{{$africaine->description}}
        </p>
        <h6>Ouvertutre</h6><p>{{$africaine->ouverture}}. </p>
        <h6>Fermeture</h6><p>{{$africaine->fermeture}}. </p>

        <button class="favoris">
            <h6>Enregister en favoris</h6>
        </button>
        
    </div>
    </div>
    <div class="col-6 bg-dark border">
        <div class="p-3">
            <h6 class="localisation">Emplacement et contact</h6>
            <div class="maps ">
                <iframe src="{{ $africaine->localisation }}"
                width="380.88" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="gps py-3">
                <img src="Location_500px.PNG" alt="" class="imggps" >
                <a href="https://maps.app.goo.gl/1Qkq2XjCFiBm7csL8">{{$africaine->name}}, 8FCC+6P5, Patte d´oie, Ouagadougou</a> 
            </div>
            <div class="contact px-3 py-2">
                <img src="phone_208px.PNG" alt="" >
            
                <span>Contact</span>
                <p>
                   +226 {{$africaine->contact}}
                </p>
            </div>
            
             
        </div>
    </div>
    </div>
  </div>
</div>
    </section>

    @include('components.footer')



    




    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>