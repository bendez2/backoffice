<?php
declare(strict_types=1);

namespace Application\DTO;

class ContractorTypeDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $title = null)
    {
    }

    /**
     * @param array $array
     * @return self
     */
    static public function createFromArray(array $array): self
    {
        return new self(
            name: $array['name'],
            title: $array['title'] ?? null
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'title' => $this->title ?? null,
        ];
    }
}