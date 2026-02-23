<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Контроллер аутентификации для административной панели.
 * Обрабатывает вход и выход менеджеров/администраторов.
 */
class AuthController extends Controller
{
    /**
     * Отображает страницу формы входа в административную панель.
     *
     * @return View
     */
    public function loginForm(): View
    {
        return view('admin.login');
    }

    /**
     * Обрабатывает данные формы входа.
     *
     * Проверяет учётные данные, затем убеждается, что у пользователя
     * есть роль manager или admin. При успехе — редиректит в список заявок,
     * при ошибке — возвращает назад с сообщением об ошибке.
     *
     * @param  Request           $request  HTTP-запрос с полями email и password
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->hasRole(['manager', 'admin'])) {
                Auth::logout();

                return back()->withErrors(['email' => 'Access denied. Manager or admin role required.']);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.tickets.index'));
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    /**
     * Завершает сессию пользователя и перенаправляет на страницу входа.
     * Инвалидирует сессию и обновляет CSRF-токен.
     *
     * @param  Request           $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
