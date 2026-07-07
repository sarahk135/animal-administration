<?php

declare(strict_types=1);

/*
 * This file is part of the package sarahk135/animal-administration.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Sarahk135\AnimalAdministration\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use Sarahk135\AnimalAdministration\Domain\Model\Animal;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Context\Context;

class AnimalController extends ActionController
{
    /**
     * @param DomainObjectRepository $domainObjectRepository
     */
    public function __construct(private readonly \Sarahk135\AnimalAdministration\Domain\Repository\AnimalRepository $animalRepository) {}

    public function indexAction(): ResponseInterface
    {
        return $this->htmlResponse();
    }
    public function listAction(): ResponseInterface
    {
        $animalType = GeneralUtility::trimExplode(
            ',',
            (string)($this->settings['animalType'] ?? ''),
            true
        );
        $status = GeneralUtility::trimExplode(
            ',',
            (string)($this->settings['status'] ?? ''),
            true
        );

        $animals = $this->animalRepository->findByTypeStatus($animalType, $this->settings['storagePID'], $status);


        $cObj = $this->request->getAttribute('currentContentObject');
        $pageId = $cObj->data['pid'] ?? null;

        $this->view->assign('animals', $animals);
        $this->view->assign('returnPid', $pageId);

        return $this->htmlResponse();
    }
    public function showAction(Animal $animal, int $returnPid = 0): ResponseInterface
    {
        $cObj = $this->request->getAttribute('currentContentObject');
        $pageId = $cObj->data['pid'] ?? null;



        $this->view->assign('animal', $animal);
        $this->view->assign('returnPid', $returnPid);

        return $this->htmlResponse();
    }
}
