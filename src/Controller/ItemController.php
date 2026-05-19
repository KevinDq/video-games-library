<?php

require_once '../src/Table/ItemTable.php';
require_once '../src/Table/CategoryTable.php';

class ItemController
{
    private $table;

    public function __construct(PDO $pdo)
    {
        $this->table = new ItemTable($pdo);
    }

    public function index()
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $sort = $_GET['sort'] ?? 'title';
        $direction = $_GET['direction'] ?? 'asc';

        $items = $this->table->findPaginated($limit, $offset, $sort, $direction);
        $total = $this->table->count();

        $pages = (int) ceil($total / $limit);

        $this->render('items/index', [
            'items' => $items,
            'currentPage' => $page,
            'pages' => $pages,
            'sort' => $sort,
            'direction' => $direction
        ]);
    }

    public function show($slug)
    {
        $rows = $this->table->findWithCategories($slug);

        if (!$rows) {
            http_response_code(404);
            echo "Jeu introuvable";
            return;
        }

        // première ligne = infos du jeu
        $item = $rows[0];

        // récupérer les catégories
        $categories = array_filter(array_column($rows, 'category_name'));

        $this->render('items/show', [
            'item' => $item,
            'categories' => $categories
        ]);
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
        $categories = (new CategoryTable($this->table->getPdo()))->findAll();

        $this->render('items/create', [
            'categories' => $categories
        ]);
    }

    public function store()
    {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categoryIds = $_POST['categories'] ?? [];

        $errors = [];

        if ($title === '') {
            $errors['title'] = "Le titre est obligatoire";
        }

        if (strlen($title) < 3) {
            $errors['title'] = "Minimum 3 caractères";
        }

        // Si erreurs → on renvoie au formulaire
        if (!empty($errors)) {
            $this->render('items/create', [
                'errors' => $errors,
                'old' => $_POST
            ]);
            return;
        }

        $imageName = null;

        if (!empty($_FILES['image']['name'])) {

            $tmpName = $_FILES['image']['tmp_name'];
            $originalName = $_FILES['image']['name'];

            $extension = pathinfo($originalName, PATHINFO_EXTENSION);

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array(strtolower($extension), $allowed)) {
                die('Format invalide');
            }

            $imageName = uniqid() . '.' . $extension;

            if (!move_uploaded_file(
                $tmpName,
                __DIR__ . '/../../public/uploads/' . $imageName
            )) {
                die('Erreur upload');
            }
        }

        

        // slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $this->table->create([
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'image' => $imageName
        ]);

        $itemId = $this->table->getPdo()->lastInsertId();

        foreach ($categoryIds as $categoryId) {
            $stmt = $this->table->getPdo()->prepare(
                "INSERT INTO item_category (item_id, category_id) VALUES (?, ?)"
            );
            $stmt->execute([$itemId, $categoryId]);
        }

        header('Location: /jeux');
        exit();
    }

    public function edit($id)
    {
        $item = $this->table->find($id);

        if (!$item) {
            http_response_code(404);
            echo "Jeu introuvable";
            return;
        }

        $pdo = $this->table->getPdo();

        $categories = (new CategoryTable($pdo))->findAll();
        $selectedCategories = $this->table->findCategoryIds($id);

        $this->render('items/edit', [
            'item' => $item,
            'categories' => $categories,
            'selectedCategories' => $selectedCategories
        ]);
    }

    public function update($id)
    {
        $item = $this->table->find($id);
        $categoryIds = $_POST['categories'] ?? [];

        if (!$item) {
            http_response_code(404);
            echo "Jeu introuvable";
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $errors = [];

        if ($title === '') {
            $errors['title'] = "Le titre est obligatoire";
        }

        if (strlen($title) < 3) {
            $errors['title'] = "Minimum 3 caractères";
        }

        if (!empty($errors)) {
            $this->render('items/edit', [
                'errors' => $errors,
                'item' => $item,
                'old' => $_POST
            ]);
            return;
        }

        $imageName = $item['image']; // garder ancienne image par défaut

        if (!empty($_FILES['image']['name'])) {

            $tmpName = $_FILES['image']['tmp_name'];
            $originalName = $_FILES['image']['name'];

            $extension = pathinfo($originalName, PATHINFO_EXTENSION);

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array(strtolower($extension), $allowed)) {
                die('Format invalide');
            }

            $newImageName = uniqid() . '.' . $extension;

            if (!move_uploaded_file(
                $tmpName,
                __DIR__ . '/../../public/uploads/' . $imageName
            )) {
                die('Erreur upload');
            }

            // supprimer ancienne image
            if (!empty($item['image'])) {
                @unlink(__DIR__ . '/../../public/uploads/' . $item['image']);
            }

            $imageName = $newImageName;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $this->table->update($id, [
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'image' => $imageName
        ]);

        $pdo = $this->table->getPdo();

        // supprimer anciennes relations
        $stmt = $pdo->prepare("DELETE FROM item_category WHERE item_id = ?");
        $stmt->execute([$id]);

        // insérer nouvelles
        foreach ($categoryIds as $categoryId) {
            $stmt = $pdo->prepare(
                "INSERT INTO item_category (item_id, category_id) VALUES (?, ?)"
            );
            $stmt->execute([$id, $categoryId]);
        }

        header('Location: /jeux');
        exit();
    }
    

    public function delete($id)
    {
        $item = $this->table->find($id);

        if (!$item) {
            http_response_code(404);
            echo "Jeu introuvable";
            return;
        }

        if (!empty($item['image'])) {
            @unlink(__DIR__ . '/../../public/uploads/' . $item['image']);
        }

        $this->table->delete($id);

        header('Location: /jeux?success=deleted');
        exit();
    }
}