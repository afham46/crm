<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\lead;
class Client extends Model
{

    protected $table = 'clients';

    public function leads()
    {
        return $this->hasMany(lead::class);
    }
    protected $fillable = [
        'client_name',
        'website_url',

       
    ];
}
