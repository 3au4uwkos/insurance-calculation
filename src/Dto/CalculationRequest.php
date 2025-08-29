<?php

/**
 * Data Transfer Object для запроса расчета страховки
 *
 * Содержит данные, необходимые для расчета стоимости страховки:
 * - страховую сумму
 * - даты поездки
 * - код валюты
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    DTO
 * @package     App\Dto
 */

namespace App\Dto;
class CalculationRequest
{
    /**
     * @var int Страховая сумма (30000 или 50000)
     */
    public int $amount;

    /**
     * @var string Дата начала поездки в формате YYYY-MM-DD
     */
    public string $startDate;

    /**
     * @var string Дата окончания поездки в формате YYYY-MM-DD
     */
    public string $endDate;

    /**
     * @var string Код валюты (3 символа: EUR или USD)
     */
    public string $currencyCode;
}
