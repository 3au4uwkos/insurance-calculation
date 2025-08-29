<?php

/**
 * Mock-сервис конвертации валют для тестирования
 *
 * Предоставляет заглушку для сервиса конвертации валют с фиксированными курсами.
 * Используется для тестирования и разработки без доступа к реальным API курсов валют.
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    Services
 * @package     App\Service\Currency
 */

namespace App\Service\Currency;

use Money\Converter;
use Money\Currencies\ISOCurrencies;
use Money\Currency;
use Money\Exchange\FixedExchange;
use Money\Money;

class MockCurrencyExchangeService implements CurrencyExchangeServiceInterface
{
    /**
     * @var array Карта фиксированных курсов валют
     */
    private const array RATE_MAP = [
        'USD' => [
            'RUB' => '70'
        ],
        'EUR' => [
            'RUB' => '80'
        ]
    ];

    /**
     * Конвертирует денежную сумму в указанную валюту
     *
     * @param Money $from Исходная денежная сумма
     * @param string $toCode Код целевой валюты
     * @return array Массив [курс_конвертации, сконвертированная_сумма]
     * @throws \InvalidArgumentException Если валюта не поддерживается
     */
    public function convert(Money $from, string $toCode = "RUB"): array
    {
        $fromCode = $from->getCurrency()->getCode();
        if (!array_key_exists($fromCode, self::RATE_MAP)) {
            throw new \InvalidArgumentException("Currency code '$fromCode' is not supported.");
        }

        $converter = new Converter(new ISOCurrencies(), new FixedExchange(self::RATE_MAP));

        return [self::RATE_MAP[$fromCode][$toCode], $converter->convert($from, new Currency($toCode))];
    }
}
