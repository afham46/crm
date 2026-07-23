<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Client;
class lead extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function clients()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    protected $guarded = [];

    protected $fillable = ['name', 'title', 'lead_status', 'email', 'phone_number', 'lead_source', 'city', 'country', 'description', 'client_id', 'user_id'];

}

