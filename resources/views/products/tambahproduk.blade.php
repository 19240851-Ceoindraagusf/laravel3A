<!DOCTYPE html>
<html lang="en">
<head>
   <style>
  body { padding-top: 40px; }
  label { display: inline-block; width: 80px; text-align: right; margin-right: 10px; vertical-align: top; }
  input, textarea { width: 250px; padding: 5px; margin-bottom: 12px; }
  textarea { height: 60px; }
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nama Barangg</title>
</head>
<body>
    <form action="{{ route('products.store') }}" method="POST">
    @csrf
    <label>Nama :</label><input type="text" name="txtname"><br>
    <label>Deskripsi :</label><textarea name="txtdeskripsi"></textarea><br>
    <label>Stok :</label><input type="text" name="txtstok"><br>
    <label>Harga :</label><input type="text" name="txtharga"><br>
    <button type="submit">Simpan</button>
    <button type="reset">Batal</button>
</form>
</body>
</html>