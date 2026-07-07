<?php

declare(strict_types=1);

namespace Sarahk135\AnimalAdministration\Domain\Model;

use DateTime;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use Sarahk135\AnimalAdministration\Domain\Model\AnimalType;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

final class Animal extends AbstractEntity
{
    protected string $name = '';
    protected ?\DateTime $birthday = null;
    protected string $description = '';
    protected int $gender = 0;

    protected ?\DateTime $arrivaldate = null;
    protected string $warning = '';
    protected string $notice = '';
    protected int $neutered = 0;

    protected string $status = 'available';

    protected ?AnimalType $type = null;

    protected string $breed = '';

    /**
     * @var ObjectStorage<FileReference>
     */
    protected ObjectStorage $image;

    public function __construct()
    {
        $this->initializeObject();
    }

    public function initializeObject(): void
    {
        $this->birthday = new DateTime();
        $this->image = new ObjectStorage();
        $this->arrivaldate = new DateTime();
    }

    public function getBirthday(): DateTime
    {
        return $this->birthday;
    }

    public function setBirthday(DateTime $birthday): void
    {
        $this->birthday = $birthday;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getGender(): int
    {
        return $this->gender;
    }

    public function setGender(int $gender): void
    {
        $this->gender = $gender;
    }

    /**
     * @return ObjectStorage<FileReference>
     */
    public function getImage(): ObjectStorage
    {
        return $this->image;
    }

    public function setImage(ObjectStorage $image): void
    {
        $this->image = $image;
    }

    public function addImage(FileReference $image): void
    {
        $this->image->attach($image);
    }

    public function removeImage(FileReference $image): void
    {
        $this->image->detach($image);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getType(): ?AnimalType
    {
        return $this->type;
    }

    public function setType(?AnimalType $type): void
    {
        $this->type = $type;
    }

    public function getArrivaldate(): ?\DateTime
    {
        return $this->arrivaldate;
    }

    public function setArrivaldate(?\DateTime $arrivaldate): void
    {
        $this->arrivaldate = $arrivaldate;
    }

    public function getWarning(): string
    {
        return $this->warning;
    }

    public function setWarning(string $warning): void
    {
        $this->warning = $warning;
    }

    public function getNotice(): string
    {
        return $this->notice;
    }

    public function setNotice(string $notice): void
    {
        $this->notice = $notice;
    }

    public function getNeutered(): int
    {
        return $this->neutered;
    }

    public function setNeutered(int $neutered): void
    {
        $this->neutered = $neutered;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getBreed(): string
    {
        return $this->breed;
    }

    public function setBreed(string $breed): void
    {
        $this->breed = $breed;
    }

    public function getAge(): string
    {

        if (!$this->birthday instanceof \DateTime) {
            return null;
        }

        $diff = $this->birthday->diff(new \DateTime());

        $yearText =  LocalizationUtility::translate(
            'years',
            'AnimalAdministration'
        );
        $monthText =  LocalizationUtility::translate(
            'months',
            'AnimalAdministration'
        );

        if ($diff->y == 1) {
            $yearText =  LocalizationUtility::translate(
                'year',
                'AnimalAdministration'
            );
        }
        if ($diff->m == 1) {
            $monthText =  LocalizationUtility::translate(
                'month',
                'AnimalAdministration'
            );
        }
        if ($diff->y === 0 && $diff->m === 0) {
            return '< 1 ' . $monthText;
        }

        if ($diff->y === 0) {
            return $diff->m . ' ' . $monthText;
        }

        if ($diff->m === 0) {
            return $diff->y . ' ' . $yearText;
        }

        return $diff->y . ' ' . $yearText . ', ' . $diff->m . ' ' . $monthText;
    }
}
