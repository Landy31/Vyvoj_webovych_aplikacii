<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/** Login and logout actions. Registration is not required for this assignment because demo users are seeded. */
class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'login' => true,
            'logout' => $this->user->isLoggedIn(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('auth.login'));
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $error = null;

        if ($request->isPost()) {
            $username = trim((string)$request->post('username'));
            $password = (string)$request->post('password');
            $authenticator = $this->app->getAuthenticator();

            if (
                $username !== ''
                && $password !== ''
                && $authenticator !== null
                && $authenticator->login($username, $password)
            ) {
                return $this->redirect($this->url('home.index'))->setStatusCode(303);
            }

            // Use one generic message to avoid revealing whether a username exists.
            $error = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(['error' => $error]);
    }

    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->app->getAuthenticator()?->logout();

        return $this->redirect($this->url('auth.login'))->setStatusCode(303);
    }
}
