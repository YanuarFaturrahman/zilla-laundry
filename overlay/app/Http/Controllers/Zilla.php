<?php namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Http};
use Illuminate\Support\Str;
class Zilla extends Controller {
 private function order($id){ $o=DB::table('orders')->find($id); abort_unless($o,404); return $o; }
 function masuk(Request $r){
  $pin=config('zilla.pin')[$r->input('peran')]??null;
  if(!$pin || !hash_equals((string)$pin,(string)$r->input('pin'))) return back()->with('msg','PIN salah');
  $r->session()->regenerate(); session(['peran'=>$r->peran]); return redirect('/');
 }
 function papan(){
  $all=DB::table('orders')->where('status','!=','Diambil')->orderByDesc('id')->get();
  return view('papan',['all'=>$all,'telat'=>$all->filter(fn($o)=>$o->ready_at && $o->status=='Siap ambil' && $o->ready_at<now()->subDays(3))]);
 }
 function baru(){ return view('baru',['services'=>DB::table('services')->get()]); }
 function simpan(Request $r){
  $r->validate(['name'=>'required|max:60','phone'=>'required|regex:/^0[0-9 \-]{8,15}$/']);
  $lines=DB::table('services')->get()->map(fn($s)=>['name'=>$s->name,'unit'=>$s->unit,'price'=>$s->price,'days'=>$s->days,'qty'=>max(0,(float)str_replace(',','.',$r->input("qty.$s->id")??0))])->all();
  try { $res=Http::timeout(3)->post(config('zilla.rust').'/hitung',['lines'=>$lines]); }
  catch(\Exception $e){ return back()->withInput()->with('msg','Layanan hitung (Rust) belum jalan'); }
  if($res->failed()) return back()->withInput()->with('msg','Isi berat atau jumlah minimal satu layanan');
  $isi=collect($r->input('isi',[]))->filter(fn($n)=>$n>0)->map(fn($n,$k)=>"$k ".(int)$n)->implode(', ');
  $id=DB::table('orders')->insertGetId(['token'=>Str::random(20),'name'=>$r->name,'phone'=>preg_replace('/\D/','',$r->phone),'lines'=>json_encode($res['lines']),'isi'=>$isi,'total'=>$res['total'],'times'=>json_encode(['Diterima'=>now()->toDateTimeString()]),'eta'=>now()->addDays($res['days']),'created_at'=>now(),'updated_at'=>now()]);
  return redirect("/order/$id");
 }
 function detail($id){ return view('detail',['o'=>$this->order($id)]); }
 function status(Request $r,$id){
  $o=$this->order($id); $s=$r->input('status');
  abort_unless(in_array($s,config('zilla.status')),422);
  if($s=='Diambil'){ abort_if(session('peran')=='cuci',403); if($o->paid<$o->total) return back()->with('msg','Lunasi dulu sebelum diambil'); }
  $t=json_decode($o->times,true); $t[$s]=now()->toDateTimeString();
  DB::table('orders')->where('id',$id)->update(['status'=>$s,'times'=>json_encode($t),'rack'=>$r->input('rack',$o->rack),'ready_at'=>$s=='Siap ambil'?now():$o->ready_at,'updated_at'=>now()]);
  return back();
 }
 function bayar(Request $r,$id){
  DB::transaction(function() use($r,$id){
   $o=DB::table('orders')->lockForUpdate()->find($id); abort_unless($o,404);
   $v=$r->validate(['amount'=>'required|integer|min:1|max:'.($o->total-$o->paid),'method'=>'required|in:Tunai,QRIS,Transfer']);
   DB::table('payments')->insert($v+['order_id'=>$id,'by'=>session('peran'),'created_at'=>now(),'updated_at'=>now()]);
   DB::table('orders')->where('id',$id)->increment('paid',$v['amount']);
  });
  return back();
 }
 function rekap(Request $r){
  $mode=$r->query('mode')=='bulan'?'bulan':'hari';
  $d=\Carbon\Carbon::parse($r->query('tgl',today()->toDateString()));
  $range=$mode=='bulan'?[$d->copy()->startOfMonth(),$d->copy()->endOfMonth()]:[$d->copy()->startOfDay(),$d->copy()->endOfDay()];
  $masuk=DB::table('orders')->whereBetween('created_at',$range)->get();
  return view('rekap',['mode'=>$mode,'d'=>$d,'masuk'=>$masuk,
   'kg'=>$masuk->flatMap(fn($o)=>json_decode($o->lines))->where('unit','kg')->sum('qty'),
   'bayar'=>DB::table('payments')->join('orders','orders.id','=','order_id')->whereBetween('payments.created_at',$range)->select('payments.*','orders.name')->latest('payments.created_at')->get(),
   'utang'=>DB::table('orders')->whereColumn('paid','<','total')->get()]);
 }
 function layanan(){ return view('layanan',['services'=>DB::table('services')->get()]); }
 function ubahLayanan(Request $r){
  $v=$r->validate(['id'=>'nullable|integer','name'=>'required|max:50','unit'=>'required|in:kg,item','price'=>'required|integer|min:0','days'=>'required|integer|min:1|max:30']);
  $id=$v['id']??null; unset($v['id']);
  $id?DB::table('services')->where('id',$id)->update($v):DB::table('services')->insert($v);
  return back()->with('msg','Tersimpan');
 }
 function publik($token){ $o=DB::table('orders')->where('token',$token)->first(); abort_unless($o,404); return view('publik',['o'=>$o]); }
}
