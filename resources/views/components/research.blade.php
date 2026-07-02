<div class="research">
    <h1>Trouver le restaurant qu'il vous faut</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <form role="search" action="{{route('search')}}" method="get">
                    @csrf
                    <div class="mb-3">
                        <input class="form-control form-control-lg rounded-pill" type="text" placeholder="Quelle cuisine ou plat recherchez-vous? (ex: cuisine africaine, cuisine européenne, ...)" name="search" aria-label="Search">
                    </div>
                    <button class="btn btn-dark rounded-pill custom-font" type="submit">Rechercher</button>
                </form>
            </div>
        </div>
    </div>
</div>

