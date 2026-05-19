<?php

require_once __DIR__ . '/../Table/CategoryTable.php';

class CategoryController
{
    private $table;

    public function __construct(PDO $pdo)
    {
        $this->table = new CategoryTable($pdo);
    }

    private function render(string $view, array $params = [])
    {
        extract($params);

        ob_start();
        require "../views/$view.php";
        $content = ob_get_clean();

        require "../views/layouts/default.php";
    }

    public function create()
    {
        $this->render('categories/create');
    }

    public function store()
    {
        $name = trim($_POST['name'] ?? '');

        $errors = [];

        if ($name === '') {
            $errors['name'] = "Le nom est obligatoire";
        }

        if (!empty($errors)) {
            $this->render('categories/create', [
                'errors' => $errors,
                'old' => $_POST
            ]);
            return;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $this->table->create([
            'name' => $name,
            'slug' => $slug
        ]);

        header('Location: /admin/category/create?success=1');
        exit();
    }
}