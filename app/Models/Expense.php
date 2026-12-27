<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model { protected $fillable=['user_id','expense_date','name','category','amount','notes']; protected function casts():array{return ['expense_date'=>'date','amount'=>'decimal:2'];} public function user(){return $this->belongsTo(User::class);} }
