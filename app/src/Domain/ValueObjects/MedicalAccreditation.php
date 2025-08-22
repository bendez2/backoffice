<?php

namespace Domain\ValueObjects;

use DateTime;
use Application\DTO\MedicalAccreditationDTO;

class MedicalAccreditation
{
    /**
     * @param string $number
     * @param DateTime $issueDate
     * @param string $issuer
     * @param DateTime $expiresAfter
     * @param bool|null $isUnlimited
     */
    public function __construct(
        private string   $number,
        private DateTime $issueDate,
        private string $issuer, 
        private DateTime $expiresAfter, 
        private ?bool $isUnlimited = false)
    {
    }

    /**
     * @return string
     */
    public
    function getNumber(): string
    {
        return $this->number;
    }

    /**
     * @param string $number
     *
     * @return void
     */
    public
    function setNumber(string $number): void
    {
        $this->number = $number;
    }

    /**
     * @return DateTime
     */
    public
    function getIssueDate(): DateTime
    {
        return $this->issueDate;
    }

    /**
     * @param DateTime $issueDate
     *
     * @return void
     */
    public
    function setIssueDate(DateTime $issueDate): void
    {
        $this->issueDate = $issueDate;
    }

    /**
     * @return string
     */
    public
    function getIssuer(): string
    {
        return $this->issuer;
    }

    /**
     * @param string $issuer
     *
     * @return void
     */
    public
    function setIssuer(string $issuer): void
    {
        $this->issuer = $issuer;
    }

    /**
     * @return DateTime
     */
    public
    function getExpiresAfter(): DateTime
    {
        return $this->expiresAfter;
    }

    /**
     * @param DateTime $expiresAfter
     *
     * @return void
     */
    public
    function setExpiresAfter(DateTime $expiresAfter): void
    {
        $this->expiresAfter = $expiresAfter;
    }

    /**
     * @return bool
     */
    public function getIsUnlimited(): bool
    {
        return $this->isUnlimited;
    }

    /**
     * @param bool $isUnlimited
     * 
     * @return void
     */
    public function setIsUnlimited(bool $isUnlimited): void
    {
        $this->isUnlimited = $isUnlimited;
    }

    public static function mapDTOToEntity(MedicalAccreditationDTO $medicalAccreditationDTO): self
    {
        return new self(
            number: $medicalAccreditationDTO->number,
            issueDate: new DateTime($medicalAccreditationDTO->issueDate),
            issuer: $medicalAccreditationDTO->issuer,
            expiresAfter: new DateTime($medicalAccreditationDTO->expiresAfter),
            isUnlimited: $medicalAccreditationDTO->isUnlimited ?? false,
        );
    }

        /**
     * @param array $data
     * @return self
     */
    public static function createFromArray(array $data): self
    {
        return new self(
            number: $data['number'],
            issueDate: new DateTime($data['issueDate']),
            issuer: $data['issuer'],
            expiresAfter: new DateTime($data['expiresAfter']),
            isUnlimited: $data['isUnlimited'] ?? false,
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'issueDate' => $this->issueDate?->format('d.m.Y'),
            'issuer' => $this->issuer,
            'expiresAfter' => $this->expiresAfter?->format('d.m.Y'),
            'isUnlimited' => $this->isUnlimited,
        ];
    }

    /**
     * @return array
     */
    public function toDehydratedArray(): array
    {
        return $this->toArray();
    }
}