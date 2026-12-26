@extends('layout') @section('isi')<h1>Masuk</h1><form method="post">@csrf
<select name="peran"><option value="pemilik">Pemilik</option><option value="kasir">Kasir</option><option value="cuci">Bagian cuci</option></select>
<input type="password" name="pin" placeholder="PIN" required><button class="btn on full">Masuk</button></form>@endsection
