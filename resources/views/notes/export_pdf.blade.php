<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relevé de Notes du Module {{ $module->nom }}</title>
    <style>
        /* Styles de base pour le PDF (DomPDF ou similaire) */
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 16pt; margin: 5px 0; }
        .header p { font-size: 12pt; margin: 5px 0; }
        
        /* Tableaux */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px 8px; text-align: left; }
        th { background-color: #e0e0e0; text-align: center; font-size: 10pt; }
        
        /* Lignes de titre du tableau */
        .module-header th { background-color: #cccccc; font-weight: bold; }
        .grade-fail { color: #cc0000; font-weight: bold; } /* Note inférieure à 10 */
        .grade-pass { color: #008000; } /* Note supérieure ou égale à 10 */
        .avg-column { background-color: #fffacd; font-weight: bold; text-align: center; } /* Jaune clair pour la moyenne */
    </style>
</head>
<body>

    <div class="header">
        <h1>RELEVÉ DE NOTES DU MODULE</h1>
        <p><strong>Module :</strong> {{ $module->nom ?? 'N/A' }}</p>
        <p><strong>Année Scolaire :</strong> {{ $module->schoolYear->nom ?? 'N/A' }}</p>
        <p style="font-size: 8pt; margin-top: 15px;">Date d'exportation : {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr class="module-header">
                <th style="width: 5%;">#</th>
                <th style="width: 15%;">Matricule</th>
                <th style="width: 20%;">Nom & Prénom</th>
                
                {{-- COLONNES DES COURS DYNAMIQUES --}}
                @foreach($courses as $c)
                    <th style="width: {{ 60 / (count($courses) + 1) }}%;">
                        {{ $c->nom }} (Coef: {{ $c->coefficient ?? 1 }})
                    </th>
                @endforeach

                <th class="avg-column" style="width: 10%;">Moyenne Module</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->matricule }}</td>
                    <td>{{ $student->nom }} {{ $student->prenom }}</td>
                    
                    @php
                        $totalScorePondere = 0;
                        $totalCoeff = 0;
                    @endphp

                    {{-- AFFICHAGE DYNAMIQUE DES NOTES --}}
                    @foreach($courses as $c)
                        @php
                            $note = $student->notes->firstWhere('course_id', $c->id);
                            $value = $note?->value;
                            $noteDisplay = is_numeric($value) ? number_format($value, 2) : '-';
                            $gradeClass = (is_numeric($value) && $value < 10) ? 'grade-fail' : 'grade-pass';

                            if (is_numeric($value)) {
                                $totalScorePondere += $value * ($c->coefficient ?? 1);
                                $totalCoeff += ($c->coefficient ?? 1);
                            }
                        @endphp
                        
                        <td style="text-align: center;">
                            <span class="{{ $gradeClass }}">{{ $noteDisplay }}</span>
                        </td>
                    @endforeach
                    
                    {{-- MOYENNE DU MODULE --}}
                    @php
                        $moyenne = $totalCoeff > 0 ? round($totalScorePondere / $totalCoeff, 2) : 'N/A';
                        $moyenneClass = (is_numeric($moyenne) && $moyenne < 10) ? 'grade-fail' : 'grade-pass';
                    @endphp
                    
                    <td class="avg-column">
                        <span class="{{ $moyenneClass }}">{{ $moyenne }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 4 + count($courses) }}" style="text-align: center; padding: 20px;">
                        Aucun étudiant trouvé pour ce module.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px; font-size: 8pt;">
        <p>Édition réalisée par {{ Auth::user()->frist_name ?? 'Système' }}</p>
    </div>
</body>
</html>