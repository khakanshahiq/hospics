<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Patientservicesdetail extends Model
{
    use HasFactory,Notifiable;
    Protected $guarded=[];
    public function patient(){
        return $this->belongsTo(Patient::class);

    }
}
