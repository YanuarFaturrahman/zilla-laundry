<?php
use App\Http\Controllers\Zilla as Z;
use App\Http\Middleware\Peran as P;
use Illuminate\Support\Facades\Route as R;
Illuminate\Support\Facades\View::share('rp',fn($n)=>'Rp'.number_format($n,0,',','.'));
R::view('/masuk','masuk'); R::post('/masuk',[Z::class,'masuk'])->middleware('throttle:5,1');
R::get('/s/{token}',[Z::class,'publik']);
R::middleware(P::class)->group(function(){
 R::get('/',[Z::class,'papan']); R::get('/order/{id}',[Z::class,'detail']); R::post('/order/{id}/status',[Z::class,'status']);
 R::view('/lainnya','lainnya');
 R::post('/keluar',function(){session()->invalidate();return redirect('/masuk');});
});
R::middleware(P::class.':pemilik,kasir')->group(function(){
 R::get('/baru',[Z::class,'baru']); R::post('/order',[Z::class,'simpan']); R::post('/order/{id}/bayar',[Z::class,'bayar']); R::get('/rekap',[Z::class,'rekap']);
});
R::middleware(P::class.':pemilik')->group(function(){ R::get('/layanan',[Z::class,'layanan']); R::post('/layanan',[Z::class,'ubahLayanan']); });
