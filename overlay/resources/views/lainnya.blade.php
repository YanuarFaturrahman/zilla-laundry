@extends('layout') @section('isi')<h1>Lainnya</h1><div class="card"><b>{{ config('zilla.nama') }}</b><br><small>{{ config('zilla.alamat') }} · {{ config('zilla.jam') }}</small></div>
<form method="post" action="/keluar">@csrf<button class="btn full">Keluar</button></form>@endsection
