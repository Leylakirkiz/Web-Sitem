@extends('front.layouts.master')
@section('title') Leyla @endsection
@section('content')
        <!-- Main Content-->

        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <!-- Post preview-->
<section id="hakkımda">
    <div class="post-preview">
        
        <h2 class="post-title text-center">Hakkımda</h2>

        <div class="hakkimda-content-container" style="display: flex; gap: 20px; align-items: flex-start; margin-left: -30px;">
            
            <div class="image-gallery">
                @if($sonfotos)
                    <img src="{{ asset($sonfotos->resim_adresi) }}" alt="Yüklenen Fotoğraf" style="max-width: 400px; height: 400;">
                @else
                    <p>Henüz fotoğraf yüklenmemiş.</p>
                @endif
            </div>

            <div class="aciklama-kutusu">
                @if(isset($sonHakkimda))
                    <p>{{ $sonHakkimda->aciklama }}</p>
                @endif
            </div>

        </div>
    </div>
</section>
                    <!-- Divider-->
                   <section id="projelerim">
    <hr class="my-4" />
    <div class="post-preview">
        
        <h2 class="post-title text-center">Projelerim</h2>
        
        @if(isset($sonproje))
            @foreach ($sonproje as $project )
                <p>
                    <a href="{{ $project->proje_url }}">
                        {{ $project->proje_ad }}
                    </a>
                </p>
            @endforeach
        @endif
    </div>
</section>

<section id="iletişim">
    <!-- Divider-->
    <hr class="my-4" />

    <!-- Post preview-->
   <section id="contact">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            
            <h2 class="text-center">İletişim</h2>
            
            @if(isset($sonIletisim))
                <p>{{ $sonIletisim->iletisimkutusu }}</p>
            @endif 
            
            @if(session('success'))
        <div class="alert alert-sucess">
            {{ session('success') }}
        </div>
    @endif
            
            <form action="{{ route('iletisim') }}" method="POST">
                @csrf
                <div class="form-group mb-4">
                    <label for="name">İsim:</label>
                    <input type="text" class="form-control" name="name" id="name" required>
                </div>
                <div class="form-group mb-4">
                    <label for="email">E-posta:</label>
                    <input type="email" class="form-control" name="email" id="email" required>
                </div>
                <div class="form-group mb-4">
                    <label for="phone_number">Mesajınız:</label>
                    <input type="tel" class="form-control" name="phone_number" id="phone_number">
                </div>
                <button type="submit" class="btn btn-primary">İlet</button>
            </form>
        </div>
    </div>
</section>
</section>

<!-- Divider-->


{{-- Örnek içerikler kapalı bırakıldı 
<div class="post-preview">
    <a href="post.html">
        <h2 class="post-title">Failure is not an option</h2>
        <h3 class="post-subtitle">Many say exploration is part of our destiny, but it’s actually our duty to future generations.</h3>
    </a>
    <p class="post-meta">
        Posted by
        <a href="#!">Start Bootstrap</a>
        on July 8, 2023
    </p>
</div>
<hr class="my-4" />
<div class="d-flex justify-content-end mb-4">
    <a class="btn btn-primary text-uppercase" href="#!">Older Posts →</a>
</div>
--}}

@endsection

<!-- Footer-->
