<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Module extends Model
{
    protected $fillable = ['nom','school_year_id'];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function schoolYear(): BelongsTo
    {
        // La méthode s'appelle 'schoolYear', et elle utilise la clé étrangère 'annee_scolaire_id'
        return $this->belongsTo(SchoolYear::class, 'school_year_id');
    }

    public function modules(): HasMany
    {
        // Supposons que la clé étrangère dans la table 'modules' est 'school_year_id'
        return $this->hasMany(Module::class);
    }
}
