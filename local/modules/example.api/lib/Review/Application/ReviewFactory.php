<?php

declare(strict_types=1);

namespace Example\Api\Review\Application;

use Example\Api\Review\Domain\Service\ReviewService;

class ReviewFactory
{
    /**
     * @return ReviewService
     */
    public function createReviewService(): ReviewService
    {
        return new ReviewService();
    }
}