<div class="container">
        <div class="row ">
            <div class="col-3 my-4">
                <a href="{{asset('/')}}"><img src="LOGO FINAL.png" class="logoheader" alt="" ></a>
            </div>
           

    <nav class="col-5 py-5 ">
        <ul class="nav-list ">
            <li class="list "><a href="{{ asset('manger') }} ">Manger</a></li>
            <li class="list "><a href="{{asset('sedetendre')}}">Se détendre</a></li>
            <li class="list "><a href="">Dormir</a></li>
        </ul>
    </nav>
             
    <div class="col-4 my-4 d-flex justify-content-end">
    @auth
        <a href="{{asset('/')}}"><button class="btn rounded-pill border-warning text-light">Déconnexion</button></a>
    @endauth

    @guest
        <button class="inscrire"><a href="{{ asset('register') }}" class='text-decoration-none text-dark fw-bold'>S'inscrire</a></button>
        <button class="connexion"><a href="{{ asset('login') }}" class='text-decoration-none text-white fw-bold'>Se connecter</a></button>
    @endguest
</div>