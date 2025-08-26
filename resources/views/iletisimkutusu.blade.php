<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Formu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .iletisim-form {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 550px;
            box-sizing: border-box;
        }

        .form-baslik {
            text-align: center;
            color: #343a40;
            margin-bottom: 24px;
            font-size: 2rem;
            font-weight: 600;
        }

        .form-grup {
            margin-bottom: 20px;
        }

        .form-etiket {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 500;
        }

        .form-girdi {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 1rem;
            color: #495057;
            transition: border-color 0.3s, box-shadow 0.3s;
            box-sizing: border-box;
            resize: vertical;
        }

        .form-girdi:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }

        .form-girdi::placeholder {
            color: #adb5bd;
        }

        .gonder-buton {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: #d50a69;
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .gonder-buton:hover {
            background-color: #d50a69;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<form action="{{ route('store.iletisimkutusu') }}" method="POST" class="iletisim-form">
    @csrf
    
    <h2 class="form-baslik">İletişim Açıklaması</h2>

    <div class="form-grup">
        <label for="iletisimkutusu" class="form-etiket">İletişim Açıklaması:</label>
        <textarea id="iletisimkutusu" name="iletisimkutusu" rows="6" class="form-girdi" placeholder="Açıklamanızı buraya yazın..." required></textarea>
    </div>

    <button type="submit" class="gonder-buton">Açıklamayı Kaydet</button>
</form>

</body>
</html>