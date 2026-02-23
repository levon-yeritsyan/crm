<?php

namespace App\Http\Controllers\Widget;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Контроллер публичного виджета обратной связи.
 * Страница не требует аутентификации и готова для встраивания через <iframe>.
 */
class WidgetController extends Controller
{
    /**
     * Отображает страницу виджета с формой обратной связи.
     *
     * Форма отправляет данные через AJAX на POST /api/tickets.
     * Страница не использует общий layout, чтобы корректно
     * отображаться внутри iframe на сторонних сайтах.
     *
     * @return View
     */
    public function index(): View
    {
        return view('widget.index');
    }
}
