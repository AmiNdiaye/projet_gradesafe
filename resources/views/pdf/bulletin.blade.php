<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bulletin — {{ $deliberation->etudiant->matricule }}</title>
    @include('pdf._shared')
</head>
<body>
    <div class="header">
        <h1>GradeSafe — Bulletin de notes</h1>
        <p>{{ $deliberation->promotion->filiere->intitule }} · {{ $deliberation->promotion->niveau->libelle ?? $deliberation->promotion->niveau->code }}
           · Année {{ $deliberation->anneeAcademique->libelle }} · {{ $deliberation->semestre->code }}</p>
    </div>

    <div class="infos">
        <div><strong>Étudiant :</strong> {{ $deliberation->etudiant->nomComplet }}</div>
        <div><strong>Matricule :</strong> <span class="text-mono">{{ $deliberation->etudiant->matricule }}</span></div>
        <div><strong>Promotion :</strong> {{ $deliberation->promotion->filiere->code }} {{ $deliberation->promotion->niveau->code }}</div>
        <div><strong>Date d'édition :</strong> {{ now()->format('d/m/Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th class="text-center">Coeff</th>
                <th class="text-center">Crédits</th>
                <th class="text-center">Note /20</th>
                <th class="text-center">Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lignes as $l)
                <tr>
                    <td class="text-mono">{{ $l->module->code }}</td>
                    <td>{{ $l->module->intitule }}</td>
                    <td class="text-center">{{ $l->module->coefficient }}</td>
                    <td class="text-center">{{ $l->module->credits_ects }}</td>
                    <td class="text-center">
                        @if ($l->note !== null)
                            <strong>{{ number_format((float) $l->note, 2) }}</strong>
                        @else
                            —
                        @endif
                    </td>
                    <td class="text-center">{{ $l->statut }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="infos" style="margin-top: 20px;">
        <div><strong>Moyenne semestre :</strong>
            <strong style="color: #135bec; font-size: 14px;">
                {{ $deliberation->moyenne !== null ? number_format((float) $deliberation->moyenne, 2) : '—' }} / 20
            </strong>
        </div>
        <div><strong>Mention :</strong> {{ $deliberation->mention?->label() ?? '—' }}</div>
        <div><strong>Décision du jury :</strong>
            <span class="badge badge-{{ $deliberation->decision?->color() ?? 'red' }}">
                {{ $deliberation->decision?->label() ?? 'Non délibéré' }}
            </span>
        </div>
        @if ($deliberation->commentaire)
            <div><strong>Observation :</strong> {{ $deliberation->commentaire }}</div>
        @endif
    </div>

    <div class="footer">
        Délibéré par {{ $deliberation->deliberePar?->name ?? '—' }}
        le {{ $deliberation->delibere_le?->format('d/m/Y à H:i') ?? '—' }}
        · GradeSafe · Ce bulletin est généré automatiquement.
    </div>
</body>
</html>
