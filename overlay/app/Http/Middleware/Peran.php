<?php namespace App\Http\Middleware;
class Peran { function handle($r, $next, ...$roles){
 $p=session('peran'); if(!$p) return redirect('/masuk');
 abort_if($roles && !in_array($p,$roles),403); return $next($r);
}}
