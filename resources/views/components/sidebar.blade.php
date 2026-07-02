<aside
class="sidenav bg-primary navbar navbar-vertical navbar-expand-xs border-0  my-0 fixed-start ms-0 "
id="sidenav-main">

<div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
        aria-hidden="true" id="iconSidenav">
    </i>
    <a class="navbar-brand m-0" href="{{asset('/')}}"
        target="_blank">
        <img src="../assets/img/LOGO FINAL.png" class="navbar-brand-img h-100 mx-5" alt="main_logo"  > 
    </a>
</div>
<hr class="horizontal  mt-0">
<div class="collapse navbar-collapse w-auto " id="sidenav-collapse-main">
    <ul class="navbar-nav">
        <li class="nav-item ">
            <a class="nav-link active " href="{{route('dashboard')}}">
                <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                </div>
                <span class="nav-link-text ms-4  text-white  fw-bolder">DASHBORD</span>
            </a>
        </li>
     @if (Auth::user()->role_id === 1)
        <li class="nav-item">
            <a class="nav-link " href="{{route('userManage.index')}}">
                <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-users" aria-hidden="true" text-warning text-md opacity-10></i>
                </div>
                <span class="nav-link-text  ms-1  text-white  ">Gestion d'utilisateur</span>
            </a>
        </li>
     @endif
        <li class="nav-item">
            <a class="nav-link " href="{{route('categorie.index')}}">
                <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="ni ni-calendar-grid-58  text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1 text-white  text-white">Gestion de categorie</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link " href="{{route('ville.index')}}">
                <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="ni ni-calendar-grid-58  text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1 text-white ">Gestion de ville</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link " href="{{route('etablissement.index')}}">
                <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="ni ni-calendar-grid-58  text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1 text-white ">Gestion d'etablissement</span>
            </a>
        </li>

        
    </ul>

   
    
</div>
            <div class="row px-5 py-3 ">
                <a href="{{route('deconnexion')}}" >
                    <button class="btn  bg-danger text-white"> Se déconnecter</button>
                </a>
            </div>
                

</aside>
