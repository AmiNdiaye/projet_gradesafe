<?php

namespace App\Enums;

enum Permission: string
{
    // Administration
    case UsersManage = 'users.manage';
    case AuditsRead = 'audits.read';

    // Structure académique
    case AnneesManage = 'annees.manage';
    case DepartementsManage = 'departements.manage';
    case FilieresManage = 'filieres.manage';
    case ModulesManage = 'modules.manage';

    // Étudiants
    case EtudiantsManage = 'etudiants.manage';

    // Notes — cycle de vie
    case NotesImportCsv = 'notes.import-csv';
    case NotesScan = 'notes.scan';
    case NotesCorrectOcr = 'notes.correct-ocr';
    case NotesSubmit = 'notes.submit';
    case NotesValidateFiliere = 'notes.validate-filiere';
    case NotesReject = 'notes.reject';
    case NotesLock = 'notes.lock';

    // Délibération & exports
    case JurysStart = 'jurys.start';
    case ExportsBulletins = 'exports.bulletins';
    case ExportsRawData = 'exports.raw-data';

    // Portail étudiant
    case NotesViewOwn = 'notes.view-own';
    case BulletinsDownloadOwn = 'bulletins.download-own';

    public static function values(): array
    {
        return array_map(fn (self $p) => $p->value, self::cases());
    }
}
