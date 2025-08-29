<?php

/**
 * Провайдер коэффициентов дневной ставки
 *
 * Предоставляет коэффициенты для расчета стоимости страховки
 * на основе страховой суммы.
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    Services
 * @package     App\Service\Insurance
 */

namespace App\Service\Insurance;

class DayRateCoefficientProvider
{
    /**
     * @var array Карта коэффициентов для страховых сумм
     */
    private const array RATE_MAP = [
        30000 => '0.6',
        50000 => '0.8',
    ];

    /**
     * Возвращает коэффициент для указанной страховой суммы
     *
     * @param int $amount Страховая сумма
     * @return float Коэффициент дневной ставки
     * @throws \InvalidArgumentException Если страховая сумма не поддерживается
     */
    public function getCoefficient(int $amount): float
    {
        if (!array_key_exists($amount, self::RATE_MAP)) {
            throw new \InvalidArgumentException("Insurance amount '$amount' is not supported.");
        }

        return self::RATE_MAP[$amount];
    }
}
