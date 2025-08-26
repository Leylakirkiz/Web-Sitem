<?php

namespace App\Providers;

use App\Models\İletisim;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;
use Schema;
use App\Models\Fotoğraf;
use Illuminate\Support\Facades\View;
use App\Models\Hakkimda;
use App\Models\İletisimkutucuk;
use App\Models\Proje;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
      
    Schema::defaultStringLength(191);

    
    View::composer(['front.layouts.homepage'], function ($view) {
        $sonHakkimda = Hakkimda::orderBy('id', 'desc')->first();
        $sonIletisim = İletisimkutucuk::orderBy('id', 'desc')->first();
        $sonproje=Proje::get();
        $sonfotos=Fotoğraf::orderBy('id', 'desc')->first();

        
        $view->with('sonHakkimda', $sonHakkimda);
        $view->with('sonIletisim', $sonIletisim);
        $view->with('sonproje',$sonproje);
        $view->with('sonfotos',$sonfotos);
    });

    
    View::composer('hakkimdaex', function ($view) {
        $hakkimdaListesi = Hakkimda::orderBy('id', 'desc')->get();
        $view->with('hakkimdaListesi', $hakkimdaListesi);
    });

    
    View::composer('iletisimkutusuex', function ($view) {
        $iletisimListesi = İletisimkutucuk::orderBy('id', 'desc')->get();
        $view->with('iletisimListesi', $iletisimListesi);
    });

    View::composer('projeex', function ($view) {
        $projelistesi = Proje::orderBy('id', 'desc')->get();
        $view->with('projelistesi', $projelistesi);
    });
    View::composer('fotografex', function ($view){
        $fotos=Fotoğraf::orderBy('id','desc')->get();
        $view->with('fotos',$fotos);
        });
    View::composer('mesajlar', function($view){
        $mesajlar=İletisim::orderBy('id', 'desc')->get();
        $view->with('mesajlar',$mesajlar);
    });  
}


    


      
   
}
