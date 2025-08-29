<?php

/**
 * Контроллер расчета стоимости страховки
 *
 * Обрабатывает запросы на расчет стоимости страховки для выезжающих за рубеж.
 * Принимает JSON данные, валидирует их и возвращает результат расчета.
 *
 * @author      Matvei Zaitsev <3au4uwkos@gmail.com>
 * @category    Controllers
 * @package     App\Controller
 */

namespace App\Controller;

use App\Dto\CalculationRequest;
use App\Service\Insurance\InsuranceCalculator;
use App\Dto\CalculationResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

class InsuranceCalculationController extends AbstractController
{
    /**
     * Расчет стоимости страховки
     *
     * @param CalculationRequest $calculationRequest DTO с данными для расчета
     * @param InsuranceCalculator $calculator Сервис расчета стоимости
     * @return JsonResponse Ответ с результатом расчета или ошибкой
     */
    #[Route('/api/calculate', name: 'app_insurance_calculate', methods: ['POST'])]
    public function calculate(
        #[MapRequestPayload] CalculationRequest $calculationRequest,
        InsuranceCalculator                     $calculator
    ): JsonResponse
    {
        try {
            $response = $calculator->calculate($calculationRequest);
        } catch (\InvalidArgumentException $exception) {
            return $this->json([
                'success' => false,
                'message' => $exception->getMessage()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $exception) {
            return $this->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        return $this->json($response, Response::HTTP_OK);
    }
}
