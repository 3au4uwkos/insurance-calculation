<?php

/**
 * Интерфейс сервиса конвертации валют
 *
 * Определяет контракт для сервисов, предоставляющих функциональность
 * конвертации денежных средств между валютами.
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    Services
 * @package     App\Service\Currency
 */

namespace App\Service\Currency;

use Money\Money;

interface CurrencyExchangeServiceInterface
{
    /**
     * Конвертирует денежную сумму в указанную валюту
     *
     * @param Money $from Исходная денежная сумма
     * @param string $toCode Код целевой валюты (по умолчанию RUB)
     * @return array Массив [курс_конвертации, сконвертированная_сумма]
     * @throws \InvalidArgumentException Если валюта не поддерживается
     */
    public function convert(Money $from, string $toCode) : array;
}
