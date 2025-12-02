<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Récupérer les données
    */
    public function collection()
    {
        // On récupère tout, on filtrera dans la fonction map()
        return User::all();
    }

    /**
    * Mapper les données (Choisir quelle colonne va où)
    */
    public function map($user): array
    {
        return [
            $user->id,
            $user->frist_name, // Ici on utilise le nom réel de la DB (avec la faute)
            $user->last_name,
            $user->email,
            $user->role,
        ];
    }

    /**
    * Définir les entêtes du fichier Excel
    */
    public function headings(): array
    {
        return [
            'ID',
            'Nom', // Ici on écrit correctement pour l'affichage final
            'Prenom',
            'Email',
            'Rôle',
        ];
    }
}
