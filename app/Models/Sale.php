<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Sale extends Model { protected $fillable=['invoice_number','cashier_id','subtotal','discount','total','payment_method','paid_amount','change_amount','status','notes']; protected function casts():array{return ['subtotal'=>'decimal:2','discount'=>'decimal:2','total'=>'decimal:2','paid_amount'=>'decimal:2','change_amount'=>'decimal:2'];} public function items(){return $this->hasMany(SaleItem::class);} public function cashier(){return $this->belongsTo(User::class,'cashier_id');} }
