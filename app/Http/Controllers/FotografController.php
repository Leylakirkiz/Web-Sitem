<?php

namespace App\Http\Controllers;
use App\Models\Fotoğraf;
use App\Models\İletisimkutucuk;
use App\Models\İletisim;

use Illuminate\Http\Request;

class FotografController extends Controller
{
    //veritabanına fotoğraf ekler.
  public function store(Request $request){
            $request->validate([
            'resim_adresi' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        // Dosya yükleme işlemi
        if ($request->hasFile('resim_adresi')) {
          
            $image = $request->file('resim_adresi');
            
            // Dosya için benzersiz bir isim oluştur
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            // Dosyayı 'public/images' klasörüne taşı 
            $image->move(public_path('images'), $imageName);

            // Veritabanına kaydetme
            $fotograf = new Fotoğraf();
            $fotograf->resim_adresi = 'images/' . $imageName; // Veritabanına dosya yolunu kaydet
            $fotograf->save();

            // Başarı mesajıyla birlikte geri dön
            return view('yönetimpaneli');
        }

      
        return redirect()->back()->with('error', 'Fotoğraf yüklenemedi. Lütfen tekrar deneyin.');
    }




public function mesaj(){
    return view('mesajlar');
}
public function destroy($id)
{
    $proje = Fotoğraf::find($id);
    if ($proje) {
        $proje->delete();

        
    }
    return redirect()->back();
}
public function destroymesaj($id){
    $mesajlar=İletisim::find($id);
    if ($mesajlar) {
        $mesajlar->delete();
        
    }
    return redirect()->back();

}


public function edit($id)
    {
        $iletisimListesi = İletisimkutucuk::find($id);
        // dd($iletisimListesi);

        if (!$iletisimListesi) {
            abort(404);
        }
        return view('iletisimedit', compact('iletisimListesi'));
    }

    
public function update(Request $request, $id)
    {
        
        $request->validate([
            'iletisimkutusu' => 'required|string|max:1000',
            
        ]);

        $iletisimListesi = İletisimkutucuk::find($id);
        
        if (!$iletisimListesi) {
            abort(404);
        }
        $iletisimListesi->iletisimkutusu = $request->iletisimkutusu;
        $iletisimListesi->save();
        return view('yönetimpaneli');
        


        
    }
    
}


