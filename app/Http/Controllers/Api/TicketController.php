<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTicketRequest;
use App\Http\Resources\StatisticsResource;
use App\Http\Resources\TicketResource;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

/**
 * REST API контроллер для работы с заявками.
 * Все ответы формируются через API Resources.
 */
class TicketController extends Controller
{
    /**
     * @param  TicketService $ticketService  Сервис бизнес-логики заявок
     */
    public function __construct(
        private readonly TicketService $ticketService,
    ) {}

    /**
     * Создаёт новую заявку от клиента.
     *
     * Принимает multipart/form-data для поддержки загрузки файлов.
     * Ограничение: не более 1 заявки в сутки с одного email или телефона.
     *
     * @OA\Post(
     *     path="/api/tickets",
     *     summary="Create a new ticket",
     *     tags={"Tickets"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","phone","email","subject","text"},
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="phone", type="string", example="+79001234567"),
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="subject", type="string"),
     *             @OA\Property(property="text", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Ticket created"),
     *     @OA\Response(response=422, description="Validation error"),
     *     @OA\Response(response=429, description="Rate limit exceeded")
     * )
     *
     * @param  StoreTicketRequest $request  Валидированный запрос (FormRequest)
     * @return JsonResponse                 Созданная заявка с HTTP 201
     */
    public function store(StoreTicketRequest $request): JsonResponse
    {
        $ticket = $this->ticketService->createTicket(
            $request->validated(),
            $request->file('files', []),
        );

        return (new TicketResource($ticket))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Возвращает статистику заявок за три периода: день, неделя, месяц.
     *
     * Использует Eloquent scopes модели Ticket и Carbon для расчёта границ периодов.
     *
     * @OA\Get(
     *     path="/api/tickets/statistics",
     *     summary="Get ticket statistics",
     *     tags={"Tickets"},
     *     @OA\Response(
     *         response=200,
     *         description="Statistics",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="daily", type="integer"),
     *                 @OA\Property(property="weekly", type="integer"),
     *                 @OA\Property(property="monthly", type="integer")
     *             )
     *         )
     *     )
     * )
     *
     * @return JsonResponse  Объект с ключами daily, weekly, monthly
     */
    public function statistics(): JsonResponse
    {
        $stats = $this->ticketService->getStatistics();

        return (new StatisticsResource($stats))->response();
    }
}
