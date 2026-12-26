<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Zilla Laundry</title><link rel="stylesheet" href="/zilla.css"></head><body class="{{ session('peran') && !request()->is('s/*') ? 'in' : '' }}"><main class="@yield('kelas')">
<header><div class="logo">zilla<b>.</b> <small>laundry</small></div>@if(session('peran'))<span class="tag g">{{ ucfirst(session('peran')) }}</span>@endif</header>
@if(session('msg'))<div class="card warn">{{ session('msg') }}</div>@endif
@foreach($errors->all() as $e)<div class="card warn">{{ $e }}</div>@endforeach
@yield('isi')</main>
@if(session('peran') && !request()->is('s/*'))<nav><a class="logo" href="/">zilla<b class="g">.</b> <small>laundry</small></a>
@foreach(['/'=>['▦','Order','pkc'],'baru'=>['＋','Baru','pk'],'rekap'=>['📊','Rekap','pk'],'layanan'=>['🧾','Layanan','p'],'lainnya'=>['☰','Lainnya','pkc']] as $u=>[$i,$l,$a])
@if(str_contains($a,session('peran')[0]))<a href="{{ url($u) }}" class="{{ request()->is($u)?'act':'' }}"><i>{{ $i }}</i>{{ $l }}</a>@endif
@endforeach<span class="tag g peran">{{ ucfirst(session('peran')) }}</span></nav>@endif</body></html>
