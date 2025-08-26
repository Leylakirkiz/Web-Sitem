<div style="font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 30px; border: 1px solid #ccc; border-radius: 12px; background-color: #f9f9f9; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    
    <h2 style="text-align: center; color: #333; margin-bottom: 25px;">Yeni Proje Ekle</h2>

    <form action="{{ route('store.proje') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label for="proje_ad" style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Proje Adı:</label>
            <input type="text" name="proje_ad" id="proje_ad" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 16px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="proje_aciklama" style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Proje Açıklaması:</label>
            <textarea name="proje_aciklama" id="proje_aciklama" rows="5" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 16px;"></textarea>
        </div>

        <div style="margin-bottom: 25px;">
            <label for="proje_url" style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Proje Linki (URL):</label>
            <input type="url" name="proje_url" id="proje_url" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 16px;" required>
        </div>

        <button type="submit" style="width: 100%; padding: 12px; border: none; border-radius: 8px; background-color:  #d50a69; color: white; font-size: 18px; font-weight: bold; cursor: pointer;">
            Projeyi Ekle
        </button>
    </form>
</div>