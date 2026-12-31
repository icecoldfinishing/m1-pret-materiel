<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Validateur;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation
             FROM prets
             JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL
               AND prets.date_retour_prevue < :aujourdhui
             ORDER BY prets.date_retour_prevue, prets.id'
        );
        $stmt->execute([':aujourdhui' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare(
            'SELECT id, equipement_id, date_retour_effective FROM prets WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function valider(array $valeurs): array
    {
        $validateur = new Validateur();
        $validateur->obligatoire($valeurs['emprunteur'], 'Le nom de l’emprunteur');
        $validateur->email($valeurs['email']);
        $dateSortieValide = $validateur->date($valeurs['date_sortie'], 'date de sortie');
        $dateRetourValide = $validateur->date($valeurs['date_retour_prevue'], 'date de retour');
        $erreurs = $validateur->erreurs();

        if (!preg_match('/^\d+$/', $valeurs['equipement'])) {
            $erreurs[] = 'Veuillez choisir un équipement disponible.';
        }
        if ($dateSortieValide && $dateRetourValide && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
            $erreurs[] = 'La date de retour doit être égale ou postérieure à la date de sortie.';
        }
        if ($erreurs === [] && $dateSortieValide && $dateRetourValide) {
            $dateSortie = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_sortie']);
            $dateRetour = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_retour_prevue']);
            if (
                $dateSortie instanceof \DateTimeImmutable &&
                $dateRetour instanceof \DateTimeImmutable &&
                $dateRetour > $dateSortie->modify('+14 days')
            ) {
                $erreurs[] = 'La durée d’un prêt ne peut pas dépasser 14 jours.';
            }
        }
        if (
            $erreurs === [] &&
            preg_match('/^\d+$/', $valeurs['equipement']) &&
            !Equipement::estDisponible((int) $valeurs['equipement'])
        ) {
            $erreurs[] = 'L’équipement choisi n’est plus disponible.';
        }
        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $db = Database::connexion();
        try {
            $db->beginTransaction();
            $miseAJour = $db->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
            );
            $miseAJour->execute([':id' => (int) $valeurs['equipement']]);
            if ($miseAJour->rowCount() !== 1) {
                $db->rollBack();
                return false;
            }

            $stmt = $db->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
            );
            $stmt->execute([
                ':equipement' => (int) $valeurs['equipement'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':sortie' => $valeurs['date_sortie'],
                ':retour' => $valeurs['date_retour_prevue'],
                ':remarques' => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return false;
        }
    }

    public static function rendre(int $id): bool
    {
        $db = Database::connexion();
        try {
            $pret = self::trouver($id);
            if ($pret === false || $pret['date_retour_effective'] !== null) {
                return false;
            }

            $db->beginTransaction();
            $miseAJourPret = $db->prepare(
                'UPDATE prets SET date_retour_effective = :date_retour
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $miseAJourPret->execute([
                ':date_retour' => date('Y-m-d'),
                ':id' => $id,
            ]);
            if ($miseAJourPret->rowCount() !== 1) {
                $db->rollBack();
                return false;
            }

            $miseAJourEquipement = $db->prepare(
                "UPDATE equipements SET etat = 'Disponible' WHERE id = :id"
            );
            $miseAJourEquipement->execute([':id' => (int) $pret['equipement_id']]);
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return false;
        }
    }
}
