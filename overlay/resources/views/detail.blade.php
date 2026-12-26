@extends('layout') @section('kelas','wide') @section('isi')
@php($no=sprintf('%04d',$o->id)) @php($next=config('zilla.status')[array_search($o->status,config('zilla.status'))+1]??null)
<p><a class="m" href="/">‹ Papan order</a></p><h1>Nota #{{ $no }} <span class="tag">{{ $o->status }}</span></h1><p class="m">{{ $o->name }} · {{ $o->phone }}</p>
<a class="btn" target="_blank" href="https://wa.me/62{{ substr($o->phone,1) }}?text={{ rawurlencode("Halo $o->name\nTerima kasih sudah laundry di Zilla Laundry.\nNota #$no, total ".$rp($o->total)."\nCek status cucian: ".url("s/$o->token")) }}">Kirim nota WA</a>
<a class="btn" href="/s/{{ $o->token }}">Halaman status</a> <button class="btn" onclick="print()">Cetak nota</button>
<div class="duo"><form method="post" action="/order/{{ $o->id }}/status" class="card">@csrf<h3>Status cucian</h3><input name="rack" placeholder="Rak (misal A1)" value="{{ $o->rack }}">
@foreach(config('zilla.status') as $s)<button class="btn {{ $s==$o->status?'on':'' }}" name="status" value="{{ $s }}">{{ $s }}</button> @endforeach
@if($next)<button class="btn on full" name="status" value="{{ $next }}">Pindah ke {{ $next }}</button>@endif</form><div>
<div class="card">@foreach(json_decode($o->lines) as $l)<div class="row"><span>{{ $l->name }} · {{ $l->qty }} {{ $l->unit }} × {{ $rp($l->price) }}</span><span>{{ $rp($l->subtotal) }}</span></div>@endforeach<small>Isi: {{ $o->isi ?: '-' }}</small><div class="row"><b>Total</b><b>{{ $rp($o->total) }}</b></div><div class="row"><span>Sisa</span><b class="warn">{{ $rp($o->total-$o->paid) }}</b></div></div>
@if(session('peran')!='cuci' && $o->paid<$o->total)<form method="post" action="/order/{{ $o->id }}/bayar" class="card">@csrf<h3>Catat pembayaran</h3><input type="number" name="amount" value="{{ $o->total-$o->paid }}"><select name="method"><option>Tunai</option><option>QRIS</option><option>Transfer</option></select><button class="btn on full">Simpan pembayaran</button></form>@endif</div></div> @endsection
