<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Patient;
use App\Models\User;
use App\Models\Admin;
class Doctor extends Model
{
    use HasFactory;
    protected $fillable=[
        'id',
        'specialization',
        'license'
    ];
    public $incrementing=false;
    protected $primaryKey='id';
    public function user(){
        return $this->belongsTo(User::class, 'id');
    }
    public function appointments(){
        return $this->hasMany(Appointment::class,'doctor_id');
    }
    public function patients(){
        return $this->belongsToMany(Patient::class,'appointments','doctor_id','patient_id')
        ->withPivot('appointment_time','status')
        ->withTimestamps();
        foreach($doctor->patients as $p){
        echo $p->pivot->appointment_time;
        echo $p->pivot->status;
    }
    }
    
}
