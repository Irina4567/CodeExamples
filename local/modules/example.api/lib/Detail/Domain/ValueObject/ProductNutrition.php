<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use JsonSerializable;

class ProductNutrition implements JsonSerializable
{
    /**
     * @var ?float
     */
    private $ccal;

    /**
     * @var ?float
     */
    private $protein;

    /**
     * @var ?float
     */
    private $fats;

    /**
     * @var ?float
    */
    private $carbs;

    /**
     * @param ?float $ccal
     * @param ?float $protein
     * @param ?float $fats
     * @param ?float $carbs
     */
    public function __construct(?float $ccal, ?float $protein, ?float $fats, ?float $carbs)
    {
        $this->ccal = $ccal;
        $this->protein = $protein;
        $this->fats = $fats;
        $this->carbs = $carbs;
    }

    /**
     * @return array
     */
    final public function jsonSerialize(): array
    {
        return [
            'ccal' => $this->ccal,
            'protein' => $this->protein,
            'fats' => $this->fats,
            'carbs' => $this->carbs,
        ];
    }
}