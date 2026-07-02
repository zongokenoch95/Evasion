
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/be-vietnam" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/architects-daughter" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Untitled-2.css') }}">


    <title>ACCUEIL1</title>
</head>
<body>


<header class="first">
   <div class="container">
        <div class="row ">
            <div class="col-3 my-3">
                <a href="{{asset('/')}}"><img src="LOGO FINAL.png" alt=""></a>
            </div>
            <div class="col-5"></div>
@auth
            <div class="col-4 my-4">
            <a href="/deconnexion"><button class="btn rounded-pill border-warning text-light "> Déconnexion</button></a>
            </div>

@endauth

@guest
    <div class="col-4 my-4 ">  
        <button class="inscrire"><a href="{{ asset('register') }}" class='text-decoration-none text-dark fw-bold'>S'inscrire</a></button>
        <button class="connexion"><a href="{{ asset('login') }}" class='text-decoration-none text-white fw-bold'>Se connecter</a></button>
    </div>
@endguest

        </div>
    </div> 
</header>

    <section class="menu">
        <div class="container">

            <div class="row">
                <h1 class="labelmenu">Où allez  ...?</h1>
            </div>

            <div class="row">  
                <div class="col"><a href="{{asset('manger')}}"><button class="m">Manger</button></a></div>  
            
             
            
                <div class="col"> <a href="{{asset('sedetendre')}}"><button class="sd">Se détendre</button></a></div> 
           

            
                <div class="col"><button class="d">Dormir</button></div>
            </div> 
            
        </div>
    </section> 


@include('components.footer')



</body>
</html>