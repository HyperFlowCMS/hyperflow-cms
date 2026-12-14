<?php
if (!defined('HyperFlow')) {
    echo ('Выявлена попытка взлома!');
    exit();
}

// Определяем тип действия
$type = 'list'; // По умолчанию - список
if (!empty($pg->segment[2])) {
    switch ($pg->segment[2]) {
        case 'add':
            $type = 'add';
            break;
        case 'edit':
            $type = 'edit';
            break;
    }
}
?>

<h3 class="text-center py-2">Галерея</h3>
<div class="btn-group mb-2 text-uppercase">
    <a class="btn btn-warning m-1" href="/<?= $adm; ?>/gallery">Список</a>
    <a class="btn btn-success m-1" href="/<?= $adm; ?>/gallery/add">Добавить</a>
</div>

<?php
try {
    // Удаление фотографии
    if (isset($_POST["delete"])) {
        $id = intval($_POST["delete"]);
        $stmt = $pdo->prepare("DELETE FROM db_gallery WHERE id = :id");
        $stmt->execute(['id' => $id]);

        // Пересчитываем ID
        $pdo->exec("SET @row_number = 0;");
        $pdo->exec("UPDATE db_gallery SET id = @row_number := @row_number + 1;");
        $maxIdStmt = $pdo->query("SELECT MAX(id) FROM db_gallery");
        $maxId = $maxIdStmt->fetchColumn();
        $pdo->exec("ALTER TABLE db_gallery AUTO_INCREMENT = " . ($maxId + 1));

        header('Refresh:2');
        echo "<div class='alert alert-success text-center'>Фотография успешно удалена!</div>";
    }

    // Добавление фотографии
    if ($type === 'add') {
        if (isset($_POST['add'])) {
            $title = htmlspecialchars($_POST['title']);
            $image = htmlspecialchars($_POST['image']);
            $date = time();

            $stmt = $pdo->prepare("INSERT INTO db_gallery (title, image, date) VALUES (:title, :image, :date)");
            $stmt->execute([
                'title' => $title,
                'image' => $image,
                'date' => $date
            ]);

            header('Refresh:2');
            echo "<div class='alert alert-success text-center'>Фотография " . htmlspecialchars($title) . " успешно добавлена!</div>";
        }
?>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow">
                    <h5 class="card-header">Добавление фотографии</h5>
                    <form action="" method="post" class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Название</label>
                            <input type="text" name="title" id="title" placeholder="Название фотографии" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Путь к изображению</label>
                            <input type="text" name="image" id="image" placeholder="Например: /images/gallery/example.jpg" class="form-control" required />
                        </div>
                        <button class="btn btn-success" name="add" type="submit">ДОБАВИТЬ</button>
                    </form>
                </div>
            </div>
        </div>
        <?php
    } elseif ($type === 'edit') {
        if (isset($pg->segment[2])) {
            $id = intval($pg->params[0] ?? 0);
            $stmt = $pdo->prepare("SELECT * FROM db_gallery WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);

            if ($stmt->rowCount() != 1) {
                echo '<div class="alert alert-danger">Фотография с таким ID не найдена</div>';
                return;
            }

            $photo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (isset($_POST['edit'])) {
                $title = htmlspecialchars($_POST['title']);
                $image = htmlspecialchars($_POST['image']);

                $stmt = $pdo->prepare("UPDATE db_gallery SET title = :title, image = :image WHERE id = :id");
                $stmt->execute([
                    'title' => $title,
                    'image' => $image,
                    'id' => $id
                ]);

                header("Refresh: 3");
                echo '<div class="alert alert-success">Фотография отредактирована</div>';
            }
        ?>
            <div class="row">
                <div class="col-md-6">
                    <form action="" method="post">
                        <div class="card mb-3 shadow">
                            <h5 class="card-header"><b>№ <?= htmlspecialchars($photo['id']); ?></b></h5>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Название</label>
                                    <input type="text" name="title" id="title" class="form-control" placeholder="Название фотографии" value="<?= htmlspecialchars($photo['title']); ?>" required />
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Путь к изображению</label>
                                    <input type="text" name="image" id="image" class="form-control" placeholder="Например: /images/gallery/example.jpg" value="<?= htmlspecialchars($photo['image']); ?>" required />
                                </div>
                            </div>
                        </div>
                        <input type="submit" class="btn btn-success" name="edit" value="Сохранить" />
                    </form>
                </div>
                <div class="col-md-6 text-center">
                    <img src="<?= htmlspecialchars($photo['image']); ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($photo['title']); ?>" style="max-height: 300px;">
                </div>
            </div>
        <?php
            return;
        }
    }

    // Список фотографий
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM db_gallery WHERE id > 0");
    $stmt->execute();
    $rows = $stmt->fetchColumn();

    if ($rows == 0) {
        echo '<table class="table table-sm table-bordered text-center shadow"><tbody><tr><td colspan="5"><div class="alert alert-danger">Фотографий нет</div></td></tr></tbody></table>';
    } else {
        ?>
        <table class="table table-sm table-bordered text-center shadow">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Название</th>
                    <th>Изображение</th>
                    <th>Дата</th>
                    <th colspan="2">Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM db_gallery ORDER BY date DESC LIMIT 50");
                $gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($gallery as $item) {
                ?>
                    <tr>
                        <td><?= $item['id']; ?></td>
                        <td><?= htmlspecialchars($item['title']); ?></td>
                        <td><img src="<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['title']); ?>" style="max-height: 50px;"></td>
                        <td><?= date("d.m.Y", $item['date']); ?></td>
                        <td><a title="Редактировать" class="btn btn-warning btn-sm p-3" href="/<?= $adm; ?>/gallery/edit/<?= $item['id']; ?>"><i class="fa fa-pencil fa-lg"></i></a></td>
                        <td>
                            <form action="" method="post" class="m-0 p-0">
                                <input type="hidden" name="delete" value="<?= $item['id']; ?>" />
                                <button title="Удалить" class="btn btn-danger btn-sm p-3" type="submit"><i class="fa fa-times fa-lg"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
<?php
    }
} catch (PDOException $e) {
    echo '<div class="alert alert-danger text-center">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>