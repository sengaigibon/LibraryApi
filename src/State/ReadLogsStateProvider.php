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


        if ($filterStartDate) {
            $startDateAfter = $filterStartDate['after'] ?? self::DEFAUL_INITIAL_DATE;
            $startDateBefore = $filterStartDate['before'] ?? date('Y-m-d', time());

            if ($startDateAfter > $startDateBefore) {
                throw new Exception("Wrong startDate arguments");
            }
        }

        if ($filterFinishDate) {
            $finishDateAfter = $filterFinishDate['after'] ?? self::DEFAUL_INITIAL_DATE;
            $finishDateBefore = $filterFinishDate['before'] ?? date('Y-m-d', time());

            if ($finishDateAfter > $finishDateBefore) {
                throw new Exception("Wrong finishDate arguments");
            }
        } 

        if ($filterStartDate || $filterFinishDate) {
            $collection = $this->logsRepo->findByDates(
                $startDateAfter ?? '',
                $startDateBefore ?? '',
                $finishDateAfter ?? '',
                $finishDateBefore ?? ''
            );
        } else {
            $collection = $this->logsRepo->findAll();
        }

        return $collection;
    }
}
