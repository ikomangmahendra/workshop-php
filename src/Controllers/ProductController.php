<?php

namespace App\Controllers;

use App\Core\View;
use App\Database\Connection;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Product;
use App\Exceptions\InvalidPriceException;
use App\Exceptions\InvalidQuantityException;

class ProductController
{
    private ProductRepository $products;
    private CategoryRepository $categories;

    public function __construct()
    {
        $this->products = new ProductRepository(Connection::get());
        $this->categories = new CategoryRepository(Connection::get());
    }

    public function index(): void
    {
        echo View::render('products/index', [
            'products' => $this->products->allWithCategoryNames(),
        ]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->products->find($id);

        if ($product === null) {
            http_response_code(404);
            echo View::render('products/not-found');
            return;
        }

        echo View::render('products/show', ['product' => $product]);
    }

    public function createForm(): void
    {
        echo View::render('products/form', [
            'product' => null,
            'categories' => $this->categories->all(),
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            echo View::render('products/form', [
                'product' => $_POST,
                'categories' => $this->categories->all(),
                'errors' => $errors,
            ]);
            return;
        }

        $this->products->create(
            trim($_POST['name']),
            (float) $_POST['price'],
            (int) $_POST['quantity'],
            $_POST['expiry_date'] !== '' ? $_POST['expiry_date'] : null,
            $_POST['category_id'] !== '' ? (int) $_POST['category_id'] : null,
        );

        header('Location: /products');
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->products->find($id);

        if ($product === null) {
            http_response_code(404);
            echo View::render('products/not-found');
            return;
        }

        echo View::render('products/form', [
            'product' => $product,
            'categories' => $this->categories->all(),
            'errors' => [],
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            echo View::render('products/form', [
                'product' => $_POST,
                'categories' => $this->categories->all(),
                'errors' => $errors,
            ]);
            return;
        }

        $this->products->update(
            $id,
            trim($_POST['name']),
            (float) $_POST['price'],
            (int) $_POST['quantity'],
            $_POST['expiry_date'] !== '' ? $_POST['expiry_date'] : null,
            $_POST['category_id'] !== '' ? (int) $_POST['category_id'] : null,
        );

        header('Location: /products');
    }

    public function destroy(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->products->delete($id);

        header('Location: /products');
    }

    private function validate(array $input): array
    {
        $errors = [];
        $name = trim($input['name'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Name is required.';
        }

        try {
            new Product(
                $name !== '' ? $name : 'placeholder',
                (float) ($input['price'] ?? 0),
                (int) ($input['quantity'] ?? 0),
            );
        } catch (InvalidPriceException $e) {
            $errors['price'] = $e->getMessage();
        } catch (InvalidQuantityException $e) {
            $errors['quantity'] = $e->getMessage();
        }

        return $errors;
    }
}
