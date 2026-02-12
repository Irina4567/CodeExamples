<?php

declare(strict_types=1);

namespace Example\Api\Review\Application\DTO;

/**
 *
 */
class FilterDTO
{
    /**
     * @var int
     */
    public int $rate;

    /**
     * @var string
     */
    public string $sortBy;

    /**
     * @var string
     */
    public string $sortDir;
    
    /**
     * @param array $arr
     * @return self
     */
    public static function createFromArray(array $arr): self
    {
        $dto = new self();

        $dto->rate = max(1, min(5, (int) $arr['rate']));
        $dto->sortBy = !empty($arr['sortBy']) ? trim((string) $arr['sortBy']) : 'date';
        $dto->sortDir = strtoupper(trim($arr['sortDir'] ?? 'desc'));
        
        return $dto;
    }
}