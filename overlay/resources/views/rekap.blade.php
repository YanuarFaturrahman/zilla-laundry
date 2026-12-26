@extends('layout') @section('kelas','wide') @section('isi')
<h1>Rekap</h1><p class="m">Uang masuk dihitung dari pembayaran yang dicatat, jadi bisa dicocokkan dengan uang di laci.</p>
<a class="btn {{ $mode=='hari'?'on':'' }}" href="?mode=hari">Harian</a> <a class="btn {{ $mode=='bulan'?'on':'' }}" href="?mode=bulan">Bulanan</a>
<form><input type="hidden" name="mode" value="{{ $mode }}"><input type="date" name="tgl" value="{{ $d->toDateString() }}" onchange="this.form.submit()"></form>
<div class="card">Uang masuk<div class="big g">{{ $rp($bayar->sum('amount')) }}</div><small>@foreach(['Tunai','QRIS','Transfer'] as $m){{ $m }} {{ $rp($bayar->where('method',$m)->sum('amount')) }} · @endforeach</small></div>
<div class="row"><div class="card">Order masuk<div class="big">{{ $masuk->count() }}</div></div><div class="card">Kiloan<div class="big">{{ str_replace('.',',',round($kg,1)) }} kg</div></div></div>
<div class="duo"><div><h3>Pembayaran</h3>@foreach($bayar as $p)<div class="card row"><span>#{{ sprintf('%04d',$p->order_id) }} · {{ $p->name }}<br><small>{{ $p->method }} · {{ $p->by }}</small></span><b>{{ $rp($p->amount) }}</b></div>@endforeach
</div><div><h3>Belum lunas <small class="warn">{{ $utang->count() }} order · {{ $rp($utang->sum(fn($o)=>$o->total-$o->paid)) }}</small></h3>
@foreach($utang as $o)<a class="card row" href="/order/{{ $o->id }}"><span>#{{ sprintf('%04d',$o->id) }} · {{ $o->name }}</span><b>{{ $rp($o->total-$o->paid) }}</b><span class="btn">Tagih</span></a>@endforeach</div></div> @endsection
