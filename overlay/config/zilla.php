<?php return ['nama'=>'Zilla Laundry','jam'=>'Setiap hari 07.00–21.00','alamat'=>env('ZILLA_ALAMAT','Isi alamat di .env'),'rust'=>env('ZILLA_RUST','http://127.0.0.1:8081'),
'pin'=>['pemilik'=>env('PIN_PEMILIK'),'kasir'=>env('PIN_KASIR'),'cuci'=>env('PIN_CUCI')],
'status'=>['Diterima','Dicuci','Disetrika','Siap ambil','Diambil']];
