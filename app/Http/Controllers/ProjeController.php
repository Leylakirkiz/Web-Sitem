<?php

namespace App\Http\Controllers;

use App\Models\Proje;
use App\Models\İletisim;
use Illuminate\Http\Request;
use App\Models\İletisimkutucuk;

class ProjeController extends Controller
{
    //veritabanına proje ekler.
    public function storeproje(Request $request){
        $request->validate([
        'proje_ad'       => 'required|string|max:255',
        'proje_aciklama' => 'required|string',
        'proje_url'      => 'required|url', 
    ]); 
        $proje = new Proje();
        $proje->proje_ad= $request->proje_ad;
        $proje->proje_aciklama = $request->proje_aciklama;
        $proje->proje_url=$request->proje_url;
        $proje->save();
        return view('yönetimpaneli');

    }
   

    //veritabanına iletişimi ekler.

    public function iletisim(Request $request){
        $request->validate([
        'email'       => 'required|string|max:255',
        'phone_number' => 'required|string|max:1000',
        'name'      => 'required|string|max:255', 
        ]); 

        $iletisim =new İletisim();
        $iletisim->email=$request->email;
        $iletisim->name=$request->name;
        $iletisim->phone_number=$request->phone_number;
        $iletisim->save();
        return redirect()->back()->with('success','İletişim için teşekkürler..');

        
    }

    // veritabanına iletişimkutucuk ekler.
   public function store(Request $request){

    $request->validate([
        "iletisimkutusu"=>"required|max:1000",
    ]);
    İletisimkutucuk::create([
        'iletisimkutusu' => $request->iletisimkutusu,

    ]);
     return view('yönetimpaneli');
    

     

    }
    public function destroy($id)
{
    $proje = Proje::find($id);
    if ($proje) {
        $proje->delete();
        return redirect()->back();
        
    }
}
public function destroyil($id)
{
    $iletisimkutucu = İletisimkutucuk::find($id);
    if ($iletisimkutucu) {
        $iletisimkutucu->delete();
        return view('yönetimpaneli');
        
    }
}

public function edit($id)
    {

        $proje = Proje::find($id);

        if (!$proje) {
            abort(404);
        }
        return view('projeedit', compact('proje'));
    }

    
public function update(Request $request, $id)
    {
        $request->validate([
            'proje_ad' => 'required|string|max:255',
            'proje_aciklama' => 'nullable|string',
            'proje_url' => 'nullable|url',
        ]);

        $proje = Proje::find($id);
        if (!$proje) {
            abort(404);
        }

        
        $proje->proje_ad = $request->proje_ad;
        $proje->proje_aciklama = $request->proje_aciklama;
        $proje->proje_url = $request->proje_url;
        $proje->save();
        return view('yönetimpaneli');
        
        
    }
// public function edit($id)
//     {
        
//         $iletisimkutusu = İletisim::find($id);

  
//         if (!$iletisimkutusu) {
//             abort(404);
//         }
//         return view('iletisimedit', compact('iletisimkutusu'));
//     }

    
// public function updateil(Request $request, $id)
//     {
        
//         $request->validate([
//             'iletisimkutusu' => 'required|string|max:1000',
            
//         ]);

//         $iletisimkutusu = İletisim::find($id);
        
//         if (!$iletisimkutusu) {
//             abort(404);
//         }
//         $iletisimkutusu->iletisimkutusu = $request->iletisimkutusu;
//         $iletisimkutusu->save();
//         return view('yönetimpaneli');


        
//     }
}
