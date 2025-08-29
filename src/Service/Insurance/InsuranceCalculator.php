<?php

/**
 * Сервис расчета стоимости страховки
 *
 * Выполняет основной расчет стоимости страховки на основе входных параметров.
 * Использует провайдер коэффициентов и сервис конвертации валют.
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    Services
 * @package     App\Service\Insurance
 */

namespace App\Service\Insurance;

use App\Dto\CalculationRequest;
use App\Dto\CalculationResponse;
use App\Service\Currency\CurrencyExchangeServiceInterface;
use Money\Currency;
use Money\Money;

class InsuranceCalculator
{
    /**
     * @param DayRateCoefficientProvider $coefficientProvider Провайдер коэффициентов
     * @param CurrencyExchangeServiceInterface $exchangeService Сервис конвертации валют
     */
    public function __construct(
        private readonly DayRateCoefficientProvider $coefficientProvider,
        private readonly CurrencyExchangeServiceInterface $exchangeService
    ) {
    }

    /**
     * Выполняет расчет стоимости страховки
     *
     * @param CalculationRequest $request DTO с данными для расчета
     * @return CalculationResponse DTO с результатом расчета
     * @throws \InvalidArgumentException При невалидных входных данных
     * @throws \DateMalformedStringException При невалидном формате дат
     */
    public function calculate(CalculationRequest $request): CalculationResponse
    {
        $startDate = new \DateTimeImmutable($request->startDate);
        $endDate = new \DateTimeImmutable($request->endDate);
        if ($startDate > $endDate) {
            throw new \InvalidArgumentException("The start date of the trip must be before the end date of the trip.");
        }
        $days = $endDate->diff($startDate)->days + 1;


        $dayRate = $this->coefficientProvider->getCoefficient($request->amount);

        $oneDayCost = new Money($dayRate * 100, new Currency($request->currencyCode));

        $priceInCurrency = $oneDayCost->multiply($days, Money::ROUND_UP);

        list($currencyRate, $priceInRubles) = $this->exchangeService->convert($priceInCurrency, "RUB");

        return new CalculationResponse(
            priceInCurrency: $priceInCurrency->getAmount() / 100,
            priceInRubles: $priceInRubles->getAmount() / 100,
            days: $days,
            dayRate: $dayRate,
            currencyRate: $currencyRate,
            amount: $request->amount
        );
    }
}
