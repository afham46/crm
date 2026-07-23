<?php

namespace App\Models;

use App\Models\User;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class Order extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone_number', 'order_number', 'word_count', 'deadline',
        'comments', 'status', 'description', 'total_amount', 'amount_paid',
        'remaining_amount', 'file', // Add 'file' to the $fillable array
    ];


    protected $casts = [
        'comments' => 'array',
    ];

    public function comments()
{
    return $this->hasMany(Comment::class);
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
