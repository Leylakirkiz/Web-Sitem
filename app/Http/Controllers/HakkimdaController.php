<?php

namespace App\Http\Controllers;

use App\Models\Hakkimda;
use App\Models\Fotoğraf;
use App\Models\İletisimkutucuk;
// Fotoğraf modelini de import edin
use App\Models\Proje;
use Illuminate\Http\Request;

class HakkimdaController extends Controller
{
    public function index()
    {
        return view('front.layouts.homepage');
        
    }


    public function store(Request $request){
        //hakkımda kutusunu veri tabanına kayıt ediyor.
        $request->validate([
            'aciklama'=>'required|max:1000',
        ]);

         Hakkimda::create([
        'aciklama' => $request->aciklama,
        

    ]);
    return view('yönetimpaneli');
  
    

        
    }
public function destroy($id) //siler
{
    $proje = Hakkimda::find($id);
    if ($proje) {
        $proje->delete();
        return view('yönetimpaneli');
       
    }
}

public function edit($id)
    {
        
        $hakkimda = Hakkimda::find($id);

        if (!$hakkimda) {
            abort(404);
        }
        return view('hakkimdaedit', compact('hakkimda'));
    }

    // güncellleme
public function update(Request $request, $id)
    {
        
        $request->validate([
            'aciklama' => 'required|string|max:1000',
            
        ]);

        $hakkimda = Hakkimda::find($id);

        if (!$hakkimda) {
            abort(404);
        }

       
        $hakkimda->aciklama = $request->aciklama;
        $hakkimda->save();
        return view('yönetimpaneli');


        
    }
}