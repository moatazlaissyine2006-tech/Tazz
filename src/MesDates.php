<?php

/**
 * Fichier contenant la classe MesDates.
 *
 * PHP version 8
 *
 * @category Date
 * @package  UPJV
 * @author   Etudiant <etudiant@etud.u-picardie.fr>
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     http://localhost
 */

namespace UPJV;

use DateTimeImmutable;

/**
 * Classe permettant de manipuler des dates.
 *
 * @category Date
 * @package  UPJV
 * @author   Etudiant <etudiant@etud.u-picardie.fr>
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     http://localhost
 */
class MesDates
{
    /**
     * Renvoie la date de demain au format JSON.
     *
     * @return string Objet JSON contenant la date de demain (dd-mm-YYYY)
     */
    public function demain(): string
    {
        $demain = (new DateTimeImmutable('tomorrow'))->format('d-m-Y');

        return json_encode(['demain' => $demain], JSON_THROW_ON_ERROR);
    }
}
