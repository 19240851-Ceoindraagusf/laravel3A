<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Produk</title>
        <style>
        /* Styling dasar form dan label */
        body {
            background: #0f2027;  /* gradien gelap teknologi */
            background: linear-gradient(to right, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #e0e0e0;
            padding: 40px;
        }
        form {
            background: #1c1f26;
            max-width: 450px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px #00d2ff;
        }
        label {
            display: block;
            margin: 15px 0 6px;
            font-weight: 600;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 2px solid #444c56;
            background: #2c3e50;
            font-size: 1rem;
            color: #e0e0e0;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            outline: none;
            border-color: #00d2ff;
            box-shadow: 0 0 8px #00d2ff;
            background: #1b2838;
        }
        textarea {
            resize: vertical;
            min-height: 70px;
        }
        /* Grup tombol */
        .button-group {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        /* Tombol Simpan */
        .btn-simpan {
            background: linear-gradient(145deg, #00d2ff, #006bb3);
            border: none;
            color: #fff;
            padding: 12px 28px;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 0 10px #00d2ff;
            transition: background 0.3s, box-shadow 0.3s, transform 0.1s;
            position: relative;
            overflow: hidden;
        }
        .btn-simpan:hover {
            background: linear-gradient(145deg, #00e4ff, #008cd4);
            box-shadow: 0 0 20px #00e4ff;
            transform: scale(1.05);
        }
        .btn-simpan:active {
            transform: scale(0.95);
            box-shadow: 0 0 15px #007bb3 inset;
        }
        /* Tombol Batal */
        .btn-batal {
            background: linear-gradient(135deg, #ff3d3d, #9b0000);
            border: none;
            color: #fff;
            padding: 12px 28px;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 0 10px #ff3d3d;
            transition: background 0.3s, box-shadow 0.3s, transform 0.1s;
            position: relative;
            overflow: hidden;
        }
        .btn-batal:hover {
            background: linear-gradient(135deg, #ff6060, #d10000);
            box-shadow: 0 0 20px #ff6060;
            transform: scale(1.05);
        }
        .btn-batal:active {
            transform: scale(0.95);
            box-shadow: 0 0 15px #b10000 inset;
        }
    </style>
</head>
<body>
    <form action="{{ route('products.update', $products->id) }}" method="POST">
        @csrf
        @method('PUT ')
        <label>Nama :</label><input type="text" name="txtname" value="{{$products->title}}"><br>
        <label>Deskripsi :</label><textarea name="txtdeskripsi">{{$products->description}}</textarea><br>
        <label>Stok :</label><input type="text" name="txtstok" value="{{$products->stock}}"><br>
        <label>Harga :</label><input type="text" name="txtharga" value="{{$products->price}}"><br>
        <button type="Update">Simpan</button>
        <button type="reset">Batal</button>
    </form>
</body>
</html>