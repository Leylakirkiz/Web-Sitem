<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli Menüsü</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .menu-container {
            max-width: 900px;
            width: 100%;
            margin-bottom: 30px;
            background-color: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            text-align: center;
        }
        
        .menu-container h2 {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .button-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .buton {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 60px;
            background-color:  #d50a69;
            color: #fff;
            font-size: 1rem;
            font-weight: 500;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .buton:hover {
            background-color:  #d50a69;
            transform: translateY(-3px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="menu-container">
    <h2>Ekleme Menüsü</h2>
    <nav class="button-grid">
        <a href="{{ route('projebuton') }}" class="buton">Proje Ekle</a>
        <a href="{{ route('hakkimda') }}" class="buton">Hakkımda Ekle</a>
        
        <a href="{{ route('fotograf') }}" class="buton">Fotoğraf Ekle</a>
        <a href="{{ route('iletisimkutusu') }}" class="buton">İletişim Açıklama Ekle</a>
    </nav>
</div>

<div class="menu-container">
    <h2>Görüntüleme Menüsü</h2>
    <nav class="button-grid">
        <a href="{{ route('projeex') }}" class="buton">Eklenen Projeler</a>
        <a href="{{ route('mesajlar') }}" class="buton">Gelen Mesajlar</a>
        <a href="{{ route('hakkimdaex') }}" class="buton">Eklenen Hakkımda</a>
        <a href="{{ route('fotografex') }}" class="buton">Eklenen Fotoğraflar</a>
        <a href="{{ route('iletisimkutusuex') }}" class="buton">İletişim Açıklaması</a>
    </nav>
</div>

</body>
</html>