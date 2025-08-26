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
    <h1>Proje Düzenle</h1>

    <form action="{{ route('proje.update', $proje->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="proje_ad">Proje Adı</label>
            <input type="text" id="proje_ad" name="proje_ad" value="{{ $proje->proje_ad }}" required>
        </div>

        <div class="form-group">
            <label for="proje_aciklama">Açıklama</label>
            <textarea id="proje_aciklama" name="proje_aciklama" rows="5">{{ $proje->proje_aciklama }}</textarea>
        </div>

        <div class="form-group">
            <label for="proje_url">Proje URL</label>
            <input type="text" id="proje_url" name="proje_url" value="{{ $proje->proje_url }}">
        </div>

        <button type="submit" class="btn-submit">Değişiklikleri Kaydet</button>
    </form>
</div>

</body>
</html>