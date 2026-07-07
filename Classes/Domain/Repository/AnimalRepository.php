<?php

declare(strict_types=1);

/*
 * This file is part of the package sarahk135/animal-administration.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Sarahk135\AnimalAdministration\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class AnimalRepository extends Repository
{
    public function findByTypeStatus(array $animaltype, string $storagePid, array $status = [])
    {
        $query = $this->createQuery();

        $querySettings = $query->getQuerySettings();
        $querySettings->setStoragePageIds(
            GeneralUtility::intExplode(',', $storagePid)
        );


        return $query
                ->matching(
                    $query->logicalAnd(
                        $query->in('type', $animaltype),
                        $query->in('status', $status)
                    )
                )
                ->execute();
    }
}
