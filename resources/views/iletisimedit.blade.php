<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Proje Düzenle</title>
    <style>
        body { font-family: sans-serif; background-color: #f0f2f5; }
        .container { max-width: 600px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { display: block; width: 100%; padding: 12px; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn-submit:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h1>İletişim Düzenle</h1>

    <form action="{{ route('iletisim.update', $iletisimListesi->id) }}" method="POST">
        @csrf
        @method('PUT')

       

        <div class="form-group">
            <label for="iletisimkutusu">Açıklama</label>
            <textarea id="iletisimkutusu" name="iletisimkutusu" rows="5">{{ $iletisimListesi->iletisimkutusu }}</textarea>
        </div>

        

        <button type="submit" class="btn-submit">Değişiklikleri Kaydet</button>
    </form>
</div>

</body>
</html>