<table>
    <thead>
        {{-- En-tête du fichier Excel avec les infos du module --}}
        <tr>
            {{-- Colspan ajusté au nombre maximum de colonnes (5 colonnes de base + N cours + 1 Moyenne) --}}
            <th colspan="{{ 5 + count($courses) }}" style="font-weight: bold; text-align: center; font-size: 14px;">
                RELEVÉ DE NOTES DU MODULE : {{ $module->nom ?? 'Module Inconnu' }}
            </th>
        </tr>
        <tr>
            <th colspan="{{ 5 + count($courses) }}" style="text-align: center;">
                Année Scolaire : {{ $module->schoolYear->nom ?? 'N/A' }}
            </th>
        </tr>
        <tr>
            {{-- Ligne vide pour espacer --}}
            <th colspan="{{ 5 + count($courses) }}"></th>
        </tr>
        
        {{-- En-têtes des colonnes --}}
        <tr style="background-color: #cccccc; font-weight: bold;">
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Année Scolaire</th>
            
            {{-- EN-TÊTES DYNAMIQUES DES COURS --}}
            @foreach($courses as $c)
                <th style="text-align: center;" title="Coef: {{ $c->coefficient ?? 1 }}">
                    {{ $c->nom }} (Coef: {{ $c->coefficient ?? 1 }})
                </th>
            @endforeach
            
            {{-- MOYENNE DU MODULE --}}
            <th style="background-color: #ffd966; text-align: center;">Moyenne Module</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->matricule }}</td>
                <td>{{ $student->nom }}</td>
                <td>{{ $student->prenom }}</td>
                <td>{{ $student->annee?->nom ?? '-' }}</td>
                
                @php
                    $totalScorePondere = 0;
                    $totalCoeff = 0;
                @endphp
                
                {{-- NOTES DYNAMIQUES --}}
                @foreach($courses as $c)
                    @php
                        $note = $student->notes->firstWhere('course_id', $c->id);
                        $value = $note?->value;
                        $coeff = $c->coefficient ?? 1;

                        if (is_numeric($value)) {
                            $totalScorePondere += $value * $coeff;
                            $totalCoeff += $coeff;
                        }
                        $noteDisplay = is_numeric($value) ? $value : 'N/A';
                    @endphp
                    
                    <td style="text-align: center;">
                        {{ $noteDisplay }}
                    </td>
                @endforeach
                
                {{-- CALCUL ET AFFICHAGE DE LA MOYENNE DU MODULE --}}
                @php
                    $moyenne = $totalCoeff > 0 ? round($totalScorePondere / $totalCoeff, 2) : 'N/A';
                    // Style conditionnel pour la moyenne (utilisé par Maatwebsite/Excel si vous configurez les styles)
                    $moyenneStyle = is_numeric($moyenne) && $moyenne < 10 ? 'color: red;' : 'color: green;';
                @endphp
                
                <td style="font-weight: bold; text-align: center; {{ $moyenneStyle }}">
                    {{ $moyenne }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ 5 + count($courses) }}" style="text-align: center;">Aucun étudiant trouvé pour ce module.</td>
            </tr>
        @endforelse
    </tbody>
</table>