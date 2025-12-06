<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Relevé de {{ $student->nom }} {{ $student->prenom }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
        }
        .header .annee {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .module-title {
            margin-top: 20px;
            font-weight: bold;
            text-decoration: underline;
        }
        .moyenne {
            margin-top: 15px;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="student-name">
            <h2>Élève: {{ $student->nom }} {{ $student->prenom }}</h2>
        </div>
        <div class="annee">
            Année scolaire: {{ $anneeScolaire }}
        </div>
    </div>

    @php
        $modulesGrouped = $courses->groupBy('module.nom');
    @endphp

    @foreach($modulesGrouped as $moduleName => $moduleCourses)
        <div class="module-title">Module: {{ $moduleName }}</div>
        <table>
            <thead>
                <tr>
                    <th>Matière</th>
                    <th>Note</th>
                    <th>Coefficient</th>
                </tr>
            </thead>
            <tbody>
                @foreach($moduleCourses as $course)
                    <tr>
                        <td>{{ $course->nom }}</td>
                        <td>{{ $course->notes->first()?->value ?? 'N/A' }}</td>
                        <td>{{ $course->coefficient }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="moyenne">
        Moyenne finale: {{ $moyenneFinale }}
    </div>

</body>
</html>
