<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projelerim</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7f9fc;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #d50a69;
            color: #fff;
            text-align: left;
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-edit {
            background-color: #ff0000;
        }

        .btn-edit:hover {
            background-color: #4fd1ee;
        }

        .btn-delete {
            background-color: #4fd1ee;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Proje Yönetimi</h1>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Proje Adı</th>
                    <th>Açıklama</th>
                    <th>URL</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @if($projelistesi->isNotEmpty())
                    @foreach($projelistesi as $proje)
                        <tr>
                            <td>{{ $proje->id }}</td>
                            <td>{{ $proje->proje_ad }}</td>
                            <td>{{ $proje->proje_aciklama }}</td>
                            <td><a href="{{ $proje->proje_url }}" target="_blank">{{ $proje->proje_url }}</a></td>
                            <td class="action-buttons">
                                <a href="{{ route('proje.edit', $proje->id) }}" class="btn btn-edit">Düzenle</a>
                                
                                <form action="{{ route('proje.sil', $proje->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Bu projeyi silmek istediğinize emin misiniz?');">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" style="text-align: center;">Henüz proje eklenmemiş.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

</body>
</html>