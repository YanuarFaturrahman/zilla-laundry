<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration {
 function up(): void {
  Schema::create('services',function(Blueprint $t){$t->id();$t->string('name');$t->string('unit');$t->unsignedInteger('price');$t->unsignedInteger('days');});
  Schema::create('orders',function(Blueprint $t){$t->id();$t->string('token')->unique();$t->string('name');$t->string('phone');$t->text('lines');$t->string('isi')->nullable();$t->unsignedBigInteger('total');$t->unsignedBigInteger('paid')->default(0);$t->string('status')->default('Diterima');$t->string('rack')->nullable();$t->text('times');$t->dateTime('eta');$t->dateTime('ready_at')->nullable();$t->timestamps();});
  Schema::create('payments',function(Blueprint $t){$t->id();$t->foreignId('order_id');$t->unsignedBigInteger('amount');$t->string('method');$t->string('by');$t->timestamps();});
  foreach([['Cuci setrika','kg',7000,2],['Cuci kering lipat','kg',5000,2],['Setrika saja','kg',4000,1],['Bed cover','item',25000,3],['Sepatu','item',35000,3]] as [$n,$u,$p,$d])
   DB::table('services')->insert(['name'=>$n,'unit'=>$u,'price'=>$p,'days'=>$d]);
 }
};
