<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\etablissement;
use App\Models\category;
class frontController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() // index est le nom de la fonction 
    {
        return view('front/index'); // index ici c'est le nom de la page se trouvant dans resource/views/front
    }

    

    public function  affichermangerr () // index est le nom de la fonction 
    {
        return view('front/manger'); // index ici c'est le nom de la page se trouvant dans resource/views/front
    }


    public function  afficherrestaurant()
    {
        $restaurants = etablissement::all();
        return view('front/listderestaurant',compact('restaurants'));
    }

    public function  presentationrestaurant()
    {
        return view('front/pagerestaurant');
    }
   
    public function  affichersedetendre()
    {
        return view('front/sedetendre');
    }

    public function  montrerinfoetablissement()
    {
        return view('front/profiletablissement');
    }
    public function  montrerinfoetablissementeu()
    {
        return view('front/profiletablissementeu');
    }

    public function  activityindoor()
    {
        return view('Activitesensale/activityindoor');
    }

    

  

    public function search(Request $request)
    {
        $request->validate([
            'search' => 'required|min:2'
        ]);

    
    $q = $request->search;

    $evens = Etablissement::where('name', 'LIKE', "%$q%")
        ->orWhere('description', 'LIKE', "%$q%")
        ->orWhereHas('ville', function ($query) use ($q) {
            $query->where('label', 'LIKE', "%$q%");
        })
        ->orWhereHas('type', function ($query) use ($q) {
            $query->where('label', 'LIKE', "%$q%");
        })
        ->orWhereHas('category', function ($query) use ($q) {
            $query->where('label', 'LIKE', "%$q%");
        })
        ->paginate(12);

    return view('front/search',compact('evens'));
     }


public function africaine(){

$africaines = etablissement::where('category_id',1)->get();
    return view('africaine.africaine',compact('africaines'));
}


public function  affichermanger()  
    {
        $categories = category::all();
        return view('front/manger',compact('categories'));
    }  

public function africainDetails($id){
    $africaine = etablissement::find($id);
    return view('front.profiletablissement',compact('africaine'));
}

public function europeenDetails($id){
    $europeen = etablissement::find($id);
    return view('front.profiletablissementeu',compact('europeen'));
}

public function europeen(){

    $europeens = etablissement::where('category_id',2)->get();
        return view('europeen.europeen',compact('europeens'));
    }
    


    public function asiatique(){

        $asiatiques = etablissement::where('category_id',3)->get();
            return view('asiatique.asiatique',compact('asiatiques'));
        }

        public function ensale(){

            $ensales = etablissement::where('category_id',3)->get();
                return view('ensale.ensale',compact('ensales'));
            }

     
        

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etablissement = etablissement::find($id);
        return redirect()->route('presentationrestaurant',['etablissement'=>$etablissement]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

}
