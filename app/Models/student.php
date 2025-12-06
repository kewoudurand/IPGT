<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Note; // Le modèle de vos notes (créez-le si non existant)
use Illuminate\Database\Eloquent\Relations\HasMany;


class student extends Model
{
    protected $fillable = [
        'matricule','nom','prenom','date_naissance',
        'adresse','telephone','email','annee_scolaire_id'
    ];

    public function annee()
    {
        return $this->belongsTo(SchoolYear::class,'annee_scolaire_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notes(): HasMany
    {
        // Assurez-vous que la table `notes` contient la clé étrangère `student_id`
        return $this->hasMany(Note::class, 'student_id');
    }

    public function noteForCourse($course_id)
    {
        return $this->notes()->where('course_id', $course_id)->first();
    }



}
