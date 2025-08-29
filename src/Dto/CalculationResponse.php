<?php

/**
 * Data Transfer Object для ответа с результатом расчета
 *
 * Содержит результат расчета стоимости страховки:
 * - стоимость в валюте и рублях
 * - количество дней и коэффициенты
 * - курс валюты и страховую сумму
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    DTO
 * @package     App\Dto
 */

namespace App\Dto;

class CalculationResponse
{
    /**
     * @param float $priceInCurrency Общая стоимость в валюте страхования
     * @param float $priceInRubles Общая стоимость в рублях
     * @param int $days Количество дней поездки
     * @param float $dayRate Коэффициент 1 дня
     * @param float $currencyRate Курс валюты на сегодняшний день
     * @param int $amount Страховая сумма
     */
    public function __construct(
        public float $priceInCurrency,
        public float $priceInRubles,
        public int $days,
        public float $dayRate,
        public float $currencyRate,
        public int $amount,
    ) {
    }
}
