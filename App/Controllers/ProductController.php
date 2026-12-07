<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Product;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/** CRUD actions for products, implemented with the built-in Vaííčko ORM. */
class ProductController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $role = $this->user->getRole();

        // All authenticated roles may view the catalogue.
        if ($action === 'index') {
            return in_array($role, ['admin', 'support', 'customer', 'visitor'], true);
        }

        // Only administrators may create, edit, save, or delete products.
        return $role === 'admin'
            && in_array($action, ['add', 'edit', 'save', 'delete'], true);
    }

    public function index(Request $request): Response
    {
        $products = Product::getAll(orderBy: '`id` DESC');
        $categories = Category::getAll(orderBy: '`name` ASC');
        // The view resolves each product's related Category using the ORM.
        return $this->html(['products' => $products, 'categories' => $categories]);
    }

    public function add(Request $request): Response
    {
        $categories = Category::getAll(orderBy: '`name` ASC');
        return $this->html(['product' => new Product(), 'categories' => $categories, 'errors' => []], 'form');
    }

    public function edit(Request $request): Response
    {
        $product = $this->getProductOr404((int)$request->value('id'));
        $categories = Category::getAll(orderBy: '`name` ASC');
        return $this->html(['product' => $product, 'categories' => $categories, 'errors' => []], 'form');
    }

    /** Create or update a product and its Category foreign-key reference. */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $product = $id > 0 ? $this->getProductOr404($id) : new Product();

        $name = trim((string)$request->post('name'));
        $categoryId = (int)$request->post('categoryId');
        $category = $categoryId > 0 ? Category::getOne($categoryId) : null;
        $description = trim((string)$request->post('description'));
        $priceInput = str_replace(',', '.', trim((string)$request->post('price')));
        $size = trim((string)$request->post('size'));
        $color = trim((string)$request->post('color'));
        $stockInput = trim((string)$request->post('stockQuantity'));

        $product->setName($name);
        $product->setCategoryId($category?->getId());
        $product->setDescription($description);
        $product->setPrice($priceInput !== '' ? $priceInput : '0.00');
        $product->setSize($size);
        $product->setColor($color);
        $product->setStockQuantity(ctype_digit($stockInput) ? (int)$stockInput : 0);

        $errors = [];
        if ($name === '') {
            $errors[] = 'Názov produktu je povinný.';
        }
        if ($category === null) {
            $errors[] = 'Vyberte platnú kategóriu produktu.';
        }
        if ($description === '') {
            $errors[] = 'Popis produktu je povinný.';
        }
        if ($size === '') {
            $errors[] = 'Vyberte veľkosť produktu.';
        }
        if ($color === '') {
            $errors[] = 'Vyberte farbu produktu.';
        }
        if (!is_numeric($priceInput) || (float)$priceInput < 0) {
            $errors[] = 'Cena musí byť nezáporné číslo.';
        }
        if ($stockInput === '' || !ctype_digit($stockInput)) {
            $errors[] = 'Skladové množstvo musí byť celé nezáporné číslo.';
        }

        if ($errors !== []) {
            $categories = Category::getAll(orderBy: '`name` ASC');
            return $this->html(['product' => $product, 'categories' => $categories, 'errors' => $errors], 'form');
        }

        $product->save();
        return $this->redirect($this->url('product.index'))->setStatusCode(303);
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $product = $this->getProductOr404((int)$request->post('id'));
        $product->delete();
        return $this->redirect($this->url('product.index'))->setStatusCode(303);
    }

    private function getProductOr404(int $id): Product
    {
        $product = Product::getOne($id);
        if ($product === null) {
            throw new HttpException(404);
        }
        return $product;
    }
}
