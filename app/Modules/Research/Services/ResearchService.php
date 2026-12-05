<?php

namespace App\Modules\Research\Services;

use App\Modules\Research\Repositories\ResearchRepository;
use App\Support\Geo;

class ResearchService
{
    public function __construct(
        protected ResearchRepository $repository
    ) {}

    public function getSummary(array $filters): array
    {
        return $this->repository->getVisitSummary($filters);
    }

    public function getSpatial(string $visitUuid): array
    {
        return $this->repository->getSpatialTrace($visitUuid);
    }
}