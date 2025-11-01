<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model {
    use HasFactory;
    protected $fillable = ['user_id','status','total','shipping_address','phone','meta'];

    protected $casts = [
        'meta' => 'array',
        'total' => 'decimal:2',
    ];

    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }
}
