<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Nurse_Prescription extends Model
{
    use HasFactory,Notifiable;
    Protected $guarded=[];
    public function patient(){
        return $this->belongsTo(Patient::class);

    }
    public function nurse(){
        return $this->belongsTo(User::class,'nurse_id','id');

    }
}
