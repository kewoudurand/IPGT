<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relevé Récapitulatif Annuel {{ $schoolYear->nom }}</title>
    <style>
        /* Styles de base pour le PDF */
        body { font-family: sans-serif; font-size: 8pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18pt; margin: 5px 0; }
        .header p { font-size: 14pt; margin: 5px 0; }
        
        /* Tableaux */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; table-layout: fixed; }
        th, td { border: 1px solid #000; padding: 4px 6px; text-align: left; word-wrap: break-word; }
        th { background-color: #e0e0e0; text-align: center; font-size: 9pt; }
        
        /* Styles spécifiques au récapitulatif */
        .module-avg-col { background-color: #f0f8ff; font-weight: bold; text-align: center; }
        .general-avg-col { background-color: #ffd966; font-weight: bold; text-align: center; } /* Jaune pour la moyenne générale */
        
        /* Couleurs pour les notes */
        .grade-fail { color: #cc0000; font-weight: bold; } 
        .grade-pass { color: #008000; font-weight: bold; } 
    </style>
</head>
<body>

    <div class="header">
        <h1>RELEVÉ RÉCAPITULATIF ANNUEL</h1>
        <p><strong>Année Scolaire :</strong> {{ $schoolYear->nom ?? 'N/A' }}</p>
        <p style="font-size: 8pt; margin-top: 15px;">Exporté le : {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 15%;">Matricule</th>
                <th style="width: 20%;">Nom & Prénom</th>
                
                {{-- COLONNES DES MOYENNES PAR MODULES --}}
                @foreach($modules as $m)
                    <th class="module-avg-col" style="width: {{ 50 / (count($modules) + 1) }}%;">
                        Moy. Module {{ $m->nom }}
                    </th>
                @endforeach

                {{-- Colonne Moyenne Générale --}}
                <th class="general-avg-col" style="width: 10%;">Moyenne Générale</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recapStudents as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->matricule }}</td>
                    <td>{{ $student->nom }} {{ $student->prenom }}</td>
                    
                    {{-- AFFICHAGE DES MOYENNES PAR MODULES --}}
                    @foreach($modules as $m)
                        @php
                            $moduleMoyenneData = $student->moyennes_modules[$m->id];
                            $moyenne = $moduleMoyenneData['moyenne'];
                            $moyenneDisplay = $moyenne !== null ? number_format($moyenne, 2) : '-';
                            $gradeClass = ($moyenne !== null && $moyenne < 10) ? 'grade-fail' : 'grade-pass';
                        @endphp
                        
                        <td class="module-avg-col">
                            <span class="{{ $gradeClass }}">{{ $moyenneDisplay }}</span>
                        </td>
                    @endforeach
                    
                    {{-- MOYENNE GÉNÉRALE ANNUELLE --}}
                    @php
                        $moyenneGenerale = $student->moyenne_generale;
                        $generalClass = ($moyenneGenerale < 10 && $moyenneGenerale > 0) ? 'grade-fail' : 'grade-pass';
                    @endphp
                    
                    <td class="general-avg-col">
                        <span class="{{ $generalClass }}">
                            {{ $moyenneGenerale > 0 ? number_format($moyenneGenerale, 2) : '-' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 4 + count($modules) }}" style="text-align: center; padding: 20px;">
                        Aucun étudiant trouvé ou aucun module défini pour cette année.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px; font-size: 8pt;">
        <p>Document généré par {{ Auth::user()->name ?? 'Système' }}</p>
    </div>
</body>
</html>