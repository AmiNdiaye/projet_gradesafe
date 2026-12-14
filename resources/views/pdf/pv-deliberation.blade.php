<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>PV de délibération</title>
    @include('pdf._shared')
</head>
<body>
    <div class="header">
        <h1>GradeSafe — Procès-verbal de délibération</h1>
        <p>{{ $promotion->filiere->intitule }}
           · {{ $promotion->niveau->libelle ?? $promotion->niveau->code }}
           · Année {{ $promotion->anneeAcademique->libelle }}
           · {{ $semestre->code }}</p>
    </div>

    <div class="infos">
        <div><strong>Date du PV :</strong> {{ $date->format('d/m/Y') }}</div>
        <div><strong>Promotion :</strong> {{ $promotion->filiere->code }} {{ $promotion->niveau->code }}</div>
        <div><strong>Nombre d'étudiants délibérés :</strong> {{ $deliberations->count() }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom et prénom</th>
                <th class="text-center">Moyenne</th>
                <th class="text-center">Mention</th>
                <th>Décision</th>
                <th>Observation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($deliberations as $d)
                <tr>
                    <td class="text-mono">{{ $d->etudiant->matricule }}</td>
                    <td>{{ $d->etudiant->nomComplet }}</td>
                    <td class="text-center"><strong>{{ $d->moyenne !== null ? number_format((float) $d->moyenne, 2) : '—' }}</strong></td>
                    <td class="text-center">{{ $d->mention?->label() ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $d->decision?->color() ?? 'red' }}">{{ $d->decision?->label() ?? '—' }}</span>
                    </td>
                    <td style="font-size: 10px;">{{ $d->commentaire }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center" style="color: #888; padding: 20px;">Aucune délibération enregistrée pour cette promotion / semestre.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; width: 33%;"><strong>Le président du jury</strong><br><br><br>_______________________</td>
                <td style="border: none; width: 33%; text-align: center;"><strong>Le chef de filière</strong><br><br><br>_______________________</td>
                <td style="border: none; width: 33%; text-align: right;"><strong>Le responsable scolarité</strong><br><br><br>_______________________</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        GradeSafe · PV généré automatiquement le {{ $date->format('d/m/Y à H:i') }}
    </div>
</body>
</html>
