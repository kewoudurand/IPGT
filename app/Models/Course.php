<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Course extends Model
{
    protected $fillable = ['nom','coefficient','module_id'];

    // Relation BelongsTo vers le module parent
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id'); // Supposons 'module_id' par convention
    }
    
    // Relation Many-to-Many vers les professeurs
    public function profs(): BelongsToMany
    {
        // Assurez-vous que le nom de la table pivot et les clés sont EXACTEMENT corrects.
        // L'exemple ci-dessous est le plus probable, ajustez-le si vos conventions sont différentes.

        return $this->belongsToMany(
            User::class, 
            'course_prof', // Nom de la table pivot (doit exister dans votre DB)
            'course_id',   // Clé étrangère du modèle courant (Course) dans la table pivot
            'user_id'      // Clé étrangère du modèle distant (User) dans la table pivot
        ); 
    }
    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
