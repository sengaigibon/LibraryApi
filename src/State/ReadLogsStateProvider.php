<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Repository\ReadLogRepository;
use Exception;

class ReadLogsStateProvider implements ProviderInterface
{
    private const string DEFAUL_INITIAL_DATE = "1984-10-15";

    public function __construct(private ReadLogRepository $logsRepo)
    { }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        
        $filterStartDate = $context['filters']['startDate'] ?? null;
        $filterFinishDate = $context['filters']['finishDate'] ?? null;

        if ($filterFinishDate) {
            $startDate = $filterFinishDate['after'] ?? self::DEFAUL_INITIAL_DATE;
            $finishDate = $filterFinishDate['before'] ?? date('Y-m-d', time());

            if ($startDate > $finishDate) {
                throw new Exception("Wrong arguments");
            }

            $collection = $this->logsRepo->findByFinishDates(
                $startDate,
                $finishDate
            );
        } else {
            $collection = $this->logsRepo->findAll();
        }

        return $collection;
    }
}
