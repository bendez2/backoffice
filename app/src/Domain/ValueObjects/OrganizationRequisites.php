<?php

declare(strict_types=1);

namespace Domain\ValueObjects;

use Application\DTO\OrganizationRequisitesDTO;
use DateTime;
use Domain\ValueObjects\Address;

class OrganizationRequisites
{
    public const array ORGANIZATION_TYPE = [
        'legal' => 'legal',
        'ip' => 'ip',
    ];

    /**
     * @param string|null $organizationType
     * @param string|null $inn
     * @param string|null $registrationCountry
     * @param string|null $organizationShortName
     * @param string|null $organizationFullName
     * @param DateTime|null $dateOfStateRegistration
     * @param string|null $generalDirector
     * @param Address|null $legalAddress
     * @param Address|null $postalAddress
     * @param string|null $kpp
     * @param string|null $ogrn
     * @param string|null $ogrnip
     * @param string|null $okved
     * @param string|null $okpo
     * @param string|null $oktmo
     */
    public function __construct(
        private ?string   $organizationType = null,          // Правовая форма
        private ?string   $inn = null,                       // ИНН
        private ?string   $registrationCountry = null,       // Страна регистрации
        private ?string   $organizationShortName = null,     // Сокращенное название организации
        private ?string   $organizationFullName = null,      // Полное название организации
        private ?DateTime $dateOfStateRegistration = null,   // дата гос. регистрации
        private ?string   $generalDirector = null,
        private ?Address  $legalAddress = null,
        private ?Address  $postalAddress = null,
        private ?string   $kpp = null,               // КПП
        private ?string   $ogrn = null,              // ОГРН
        private ?string   $ogrnip = null,
        private ?string   $okved = null,
        private ?string   $okpo = null,              // Код по ОКПО (может быть пустым)
        private ?string   $oktmo = null,             // ОКТМО (может быть пустым)
    ) {
    }

    /**
     * @return string
     */
    public function getOrganizationType(): string
    {
        return $this->organizationType;
    }

    /**
     * @param string $organizationType
     */
    public function setOrganizationType(string $organizationType): void
    {
        $this->organizationType = self::ORGANIZATION_TYPE[$organizationType];
    }

    /**
     * @return string
     */
    public function getInn(): string
    {
        return $this->inn;
    }

    /**
     * @param string $inn
     */
    public function setInn(string $inn): void
    {
        $this->inn = $inn;
    }

    /**
     * @return string|null
     */
    public function getKpp(): ?string
    {
        return $this->kpp;
    }

    /**
     * @param string|null $kpp
     */
    public function setKpp(?string $kpp): void
    {
        $this->kpp = $kpp;
    }

    /**
     * @return string
     */
    public function getRegistrationCountry(): string
    {
        return $this->registrationCountry;
    }

    /**
     * @param string $registrationCountry
     */
    public function setRegistrationCountry(string $registrationCountry): void
    {
        $this->registrationCountry = $registrationCountry;
    }

    /**
     * @return string
     */
    public function getOrganizationShortName(): string
    {
        return $this->organizationShortName;
    }

    /**
     * @param string $organizationShortName
     */
    public function setOrganizationShortName(string $organizationShortName): void
    {
        $this->organizationShortName = $organizationShortName;
    }

    /**
     * @return string
     */
    public function getOrganizationFullName(): string
    {
        return $this->organizationFullName;
    }

    /**
     * @param string $organizationFullName
     */
    public function setOrganizationFullName(string $organizationFullName): void
    {
        $this->organizationFullName = $organizationFullName;
    }

    /**
     * @return string|null
     */
    public function getOgrn(): ?string
    {
        return $this->ogrn;
    }

    /**
     * @param string|null $ogrn
     */
    public function setOgrn(?string $ogrn): void
    {
        $this->ogrn = $ogrn;
    }

    /**
     * @return string|null
     */
    public function getOkpo(): ?string
    {
        return $this->okpo;
    }

    /**
     * @param string|null $okpo
     */
    public function setOkpo(?string $okpo): void
    {
        $this->okpo = $okpo;
    }

    /**
     * @return string|null
     */
    public function getOktmo(): ?string
    {
        return $this->oktmo;
    }

    /**
     * @param string|null $oktmo
     */
    public function setOktmo(?string $oktmo): void
    {
        $this->oktmo = $oktmo;
    }

    /**
     * @return DateTime
     */
    public function getDateOfStateRegistration(): DateTime
    {
        return $this->dateOfStateRegistration;
    }

    /**
     * @param DateTime $dateOfStateRegistration
     */
    public function setDateOfStateRegistration(DateTime $dateOfStateRegistration): void
    {
        $this->dateOfStateRegistration = $dateOfStateRegistration;
    }

    /**
     * @return string
     */
    public function getGeneralDirector(): string
    {
        return $this->generalDirector;
    }

    /**
     * @param string $generalDirector
     */
    public function setGeneralDirector(string $generalDirector): void
    {
        $this->generalDirector = $generalDirector;
    }

    /**
     * @return Address
     */
    public function getLegalAddress(): Address
    {
        return $this->legalAddress;
    }

    /**
     * @param Address $legalAddress
     */
    public function setLegalAddress(Address $legalAddress): void
    {
        $this->legalAddress = $legalAddress;
    }

    /**
     * @return Address
     */
    public function getPostalAddress(): Address
    {
        return $this->postalAddress;
    }

    /**
     * @param Address $postalAddress
     */
    public function setPostalAddress(Address $postalAddress): void
    {
        $this->postalAddress = $postalAddress;
    }

    /**
     * @return string|null
     */
    public function getOgrnip(): ?string
    {
        return $this->ogrnip;
    }

    /**
     * @param string|null $ogrnip
     */
    public function setOgrnip(?string $ogrnip): void
    {
        $this->ogrnip = $ogrnip;
    }

    /**
     * @return string|null
     */
    public function getOkved(): ?string
    {
        return $this->okved;
    }

    /**
     * @param string|null $okved
     */
    public function setOkved(?string $okved): void
    {
        $this->okved = $okved;
    }

    /**
     * @param OrganizationRequisitesDTO $organizationRequisitesDTO
     * @return self
     */
    public static function mapDTOToEntity(OrganizationRequisitesDTO $organizationRequisitesDTO): self
    {
        $legalAddress = Address::mapDTOToEntity($organizationRequisitesDTO->legalAddress);

        $postalAddress = Address::mapDTOToEntity($organizationRequisitesDTO->postalAddress);

        return new self(
            organizationType: $organizationRequisitesDTO->organizationType,
            inn: $organizationRequisitesDTO->inn,
            registrationCountry: $organizationRequisitesDTO->registrationCountry,
            organizationShortName: $organizationRequisitesDTO->organizationShortName,
            organizationFullName: $organizationRequisitesDTO->organizationFullName,
            dateOfStateRegistration: new DateTime($organizationRequisitesDTO->dateOfStateRegistration),
            generalDirector: $organizationRequisitesDTO->generalDirector,
            legalAddress: $legalAddress,
            postalAddress: $postalAddress,
            kpp: $organizationRequisitesDTO->kpp,
            ogrn: $organizationRequisitesDTO->ogrn,
            ogrnip: $organizationRequisitesDTO->ogrnip,
            okved: $organizationRequisitesDTO->okved,
            okpo: $organizationRequisitesDTO->okpo,
            oktmo: $organizationRequisitesDTO->oktmo,
        );
    }

    /**
     * @param array $data
     * @return self
     * @throws \Exception
     */
    public static function createFromArray(array $data): self
    {
        $legalAddress = Address::createFromArray($data['legalAddress']);
        $postalAddress = Address::createFromArray($data['postalAddress']);

        return new self(
            organizationType: $data['organizationType'],
            inn: $data['inn'],
            registrationCountry: $data['registrationCountry'],
            organizationShortName: $data['organizationShortName'],
            organizationFullName: $data['organizationFullName'],
            dateOfStateRegistration: new \DateTime($data['dateOfStateRegistration']),
            generalDirector: $data['generalDirector'],
            legalAddress: $legalAddress,
            postalAddress: $postalAddress,
            kpp: $data['kpp'],
            ogrn: $data['ogrn'],
            ogrnip: $data['ogrnip'],
            okved: $data['okved'],
            okpo: $data['okpo'],
            oktmo: $data['oktmo'],
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'organizationType' => $this->organizationType,
            'inn' => $this->inn ?? null,
            'kpp' => $this->kpp ?? null,
            'registrationCountry' => $this->registrationCountry,
            'organizationShortName' => $this->organizationShortName,
            'organizationFullName' => $this->organizationFullName,
            'dateOfStateRegistration' => $this->dateOfStateRegistration?->format('d.m.Y'),
            'generalDirector' => $this->generalDirector,
            'legalAddress' => $this->legalAddress?->toArray(),
            'postalAddress' => $this->postalAddress?->toArray(),
            'ogrn' => $this->ogrn,
            'ogrnip' => $this->ogrnip,
            'okved' => $this->okved,
            'okpo' => $this->okpo,
            'oktmo' => $this->oktmo
        ];
    }

    /**
     * @return array
     */
    public function toDehydratedArray(): array
    {
        return [
            'organizationType' => $this->organizationType,
            'inn' => $this->inn ?? null,
            'kpp' => $this->kpp ?? null,
            'registrationCountry' => $this->registrationCountry,
            'organizationShortName' => $this->organizationShortName,
            'organizationFullName' => $this->organizationFullName,
            'dateOfStateRegistration' => $this->dateOfStateRegistration?->format('Y-m-d'),
            'generalDirector' => $this->generalDirector,
            'legalAddress' => $this->legalAddress?->toDehydratedArray(),
            'postalAddress' => $this->postalAddress?->toDehydratedArray(),
            'ogrn' => $this->ogrn,
            'ogrnip' => $this->ogrnip,
            'okved' => $this->okved,
            'okpo' => $this->okpo,
            'oktmo' => $this->oktmo
        ];
    }
}
