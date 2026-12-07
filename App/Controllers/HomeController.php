<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/** Main dashboard controller. */
class HomeController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        if ($action === 'index') {
            return in_array($this->user->getRole(), ['admin', 'support', 'customer', 'visitor'], true);
        }

        // Legacy shortcut to the product form is administrator-only.
        return $action === 'addProduct' && $this->user->getRole() === 'admin';
    }

    public function index(Request $request): Response
    {
        return $this->html();
    }

    /** Keep the previous URL working, but send administrators to the product form. */
    public function addProduct(Request $request): Response
    {
        return $this->redirect($this->url('product.add'));
    }
}
