@extends('layout') @section('kelas','wide') @section('isi')
<h1>Papan order</h1><p class="m">{{ $all->count() }} order aktif · {{ $all->where('status','Siap ambil')->count() }} siap diambil</p>
@if(session('peran')!='cuci')<a class="btn on" href="/baru">+ Order baru</a> <small>Belum dibayar: <b>{{ $rp($all->sum(fn($o)=>$o->total-$o->paid)) }}</b></small>@endif
@if($telat->count())<div class="card alert"><b class="warn">▾ {{ $telat->count() }} cucian belum diambil lebih dari 3 hari</b>
@foreach($telat as $o)<div class="row"><span>#{{ sprintf('%04d',$o->id) }} · {{ $o->name }}</span><a class="btn on" target="_blank" href="https://wa.me/62{{ substr($o->phone,1) }}?text={{ rawurlencode("Halo $o->name, cucian nota #".sprintf('%04d',$o->id)." sudah siap diambil di Zilla Laundry. Sisa pembayaran: ".$rp($o->total-$o->paid).". Rincian: ".url("s/$o->token")) }}">Ingatkan</a></div>@endforeach</div>@endif
<div class="board">@foreach(array_slice(config('zilla.status'),0,4) as $s) @php($g=$all->where('status',$s))
<section><h3>{{ $s }} <span class="tag">{{ $g->count() }}</span></h3>
@foreach($g as $o) @php($b=$o->paid>=$o->total?'Lunas':($o->paid?'DP':'Belum bayar'))
<a class="card" href="/order/{{ $o->id }}"><div class="row"><span>#{{ sprintf('%04d',$o->id) }} <span class="tag {{ $b }}">{{ $b }}</span></span><b>{{ $rp($o->total) }}</b></div><b>{{ $o->name }}</b><br><small>@foreach(json_decode($o->lines) as $l){{ $l->name }} {{ $l->qty }} {{ $l->unit }}. @endforeach<br>Selesai {{ \Carbon\Carbon::parse($o->eta)->locale('id')->translatedFormat('l, j M, H.i') }} {{ $o->rack?'· Rak '.$o->rack:'' }}</small></a>
@endforeach</section> @endforeach</div> @endsection
