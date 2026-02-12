<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use Bitrix\Main\Localization\Loc;
use JsonSerializable;

/**
 * Class Schedule
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class Schedule implements JsonSerializable
{
    /**
     * @var string
     */
    private $schedule;

    /**
     * @param string $schedule
     */
    public function __construct(string $schedule)
    {
        $this->schedule = $schedule;
    }

    /**
     * @return string
     */
    final public function jsonSerialize(): string
    {
        return str_ireplace(
            ['#mon#', '#tue#', '#wed#', '#thu#', '#fri##', '#sat#', '#sun#'],
            [
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_MON'),
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_TUE'),
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_WED'),
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_THU'),
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_FRI'),
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_SAT'),
                Loc::getMessage('Example_API_DETAIL_SCHEDULE_VO_SUN'),
            ],
            $this->schedule
        );
    }
}