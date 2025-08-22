<?php
declare(strict_types=1);

namespace Application\DTO;

class ContractParametersDTO
{
    public function __construct(
        public string   $number,
        public string   $dateCreated,
        public string   $dateStart,
        public string   $dateEnd,
        public bool     $prolongation
    )
    {
    }

    /**
     * @param array $data
     * @return self
     * @throws \Exception
     */
    public static function createFromArray(array $data): self
    {
        return new self(
            $data['number'],
            $data['dateCreated'],
            $data['dateStart'],
            $data['dateEnd'],
            $data['prolongation']
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'dateCreated' => $this->dateCreated,
            'dateStart' => $this->dateStart,
            'dateEnd' => $this->dateEnd,
            'prolongation' => $this->prolongation,
        ];
    }
}