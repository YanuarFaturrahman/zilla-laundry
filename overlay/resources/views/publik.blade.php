@extends('layout') @section('isi')
@php($times=json_decode($o->times,true)) @php($at=array_search($o->status,config('zilla.status')))
<div class="card"><small class="g">STATUS CUCIAN</small><h1>Zilla Laundry</h1><p class="m">Nota #{{ sprintf('%04d',$o->id) }} · {{ $o->name }}</p>
@foreach(config('zilla.status') as $i=>$s)<div class="step {{ $i<=$at?'done':'' }}"><b>{{ $s }}</b><br><small>{{ $i<=$at && isset($times[$s])?\Carbon\Carbon::parse($times[$s])->locale('id')->translatedFormat('l, H.i'):'' }}</small></div>@endforeach
<div class="card"><div class="row"><b>Total</b><b>{{ $rp($o->total) }}</b></div><div class="row"><span>Pembayaran</span><span class="{{ $o->paid>=$o->total?'g':'warn' }}">{{ $o->paid>=$o->total?'Lunas':'Sisa '.$rp($o->total-$o->paid) }}</span></div><small>Isi: {{ $o->isi ?: '-' }}</small></div>
<p class="m">{{ config('zilla.jam') }} · {{ config('zilla.alamat') }}</p></div>@endsection
