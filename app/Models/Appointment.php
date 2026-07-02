<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Patient;
use App\Models\User;
class Appointment extends Model
{
    use HasFactory;
    protected $fillable=[
        'patient_id',
        'doctor_id',
        'appointment_time',
        'status'
    ];
    public function patient(){
        return $this->belongsTo(Patient::class,'patient_id');
    }
    public function doctor(){
        return $this->belongsTo(Doctor::class,'doctor_id');    
}
}
