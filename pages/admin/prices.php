<?php if (!defined('HyperFlow')) {
    echo ('Выявлена попытка взлома!');
    exit();
}

$type = 3;
if (!empty($pg->segment[2]) && $pg->segment[2] === 'add') {
    $type = 1;
}
if (!empty($pg->segment[2]) && $pg->segment[2] === 'edit') {
    $type = 2;
}
?>

<h3 class="text-center py-2">Прайс лист</h3>
<div class="btn-group mb-2 text-uppercase">
    <a class="btn btn-warning m-1" href="/<?= $adm; ?>/prices">Список</a>
    <a class="btn btn-success m-1" href="/<?= $adm; ?>/prices/add">Добавить</a>
</div>

<?php
try {
    if (isset($_POST["delete"])) {
        $id = intval($_POST["delete"]);

        $stmt = $pdo->prepare("DELETE FROM db_prices WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $pdo->exec("SET @row_number = 0;");
        $pdo->exec("UPDATE db_prices SET id = @row_number := @row_number + 1;");

        $maxIdStmt = $pdo->query("SELECT MAX(`id`) FROM `db_prices`");
        $maxId = $maxIdStmt->fetchColumn();
        $pdo->exec("ALTER TABLE `db_prices` AUTO_INCREMENT = " . ($maxId + 1));

        header('Refresh:2');
        echo "<div class='alert alert-success text-center'>Вы успешно удалили прайс с сайта!</div>";
    }

    if ($type == 1) {
        if (isset($_POST['add'])) {
            $title = htmlspecialchars($_POST['title']);
            $price = intval($_POST['price']);
            $description = htmlspecialchars($_POST['description']);
            $icon = htmlspecialchars($_POST['icon']);

            $stmt = $pdo->prepare("INSERT INTO db_prices (title, price, description, icon) VALUES (:title, :price, :description, :icon)");
            $stmt->execute([
                'title' => $title,
                'price' => $price,
                'description' => $description,
                'icon' => $icon
            ]);

            header('Refresh:2');
            echo "<div class='alert alert-success text-center'>Вы успешно добавили " . htmlspecialchars($title) . " на сайт!</div>";
        }
?>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow">
                    <h5 class="card-header bg-color">Добавление Прайса</h5>
                    <form action="" method="post" class="card-body" enctype="multipart/form-data">
                        <input type="text" name="title" placeholder="Название" class="form-control mb-2" required />
                        <input type="number" name="price" placeholder="Цена" class="form-control mb-2" required />
                        <input type="text" name="icon" placeholder="Код иконки" class="form-control mb-2" required />
                        <textarea type="text" rows="9" name="description" placeholder="Описание" class="form-control mb-2" required></textarea>
                        <button class="btn btn-success" name="add" type="submit">ДОБАВИТЬ</button>
                    </form>
                </div>
            </div>
        </div>
        <?php
    } elseif ($type == 2) {
        if (isset($pg->segment[2])) {
            $idr = intval($pg->params[0] ?? 0); // Исправлено: используем $pg->params[0]
            if ($idr <= 0) {
                echo '<div class="alert alert-danger">Некорректный ID прайса</div>';
                return;
            }

            $stmt = $pdo->prepare("SELECT * FROM db_prices WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $idr]);

            if ($stmt->rowCount() != 1) {
                echo '<div class="alert alert-danger">Категории с таким ID не найдено</div>';
                return;
            }

            $pers = $stmt->fetch(PDO::FETCH_ASSOC);

            if (isset($_POST['title'])) {
                $title = htmlspecialchars($_POST['title']);
                $title = (strlen($title) > 0) ? $title : 'Без заголовка';
                $price = htmlspecialchars($_POST['price']);
                $description = htmlspecialchars($_POST['description']);
                $icon = htmlspecialchars($_POST['icon']);

                $stmt = $pdo->prepare("UPDATE db_prices SET title = :title, price = :price, description = :description, icon = :icon WHERE id = :id");
                $stmt->execute([
                    'title' => $title,
                    'price' => $price,
                    'description' => $description,
                    'icon' => $icon,
                    'id' => $idr
                ]);

                header("Refresh: 3");
                echo '<div class="alert alert-success">Прайс отредактирован</div>';
            }
        ?>
            <div class="row">
                <div class="col-md-6">
                    <form action="" method="post">
                        <div class="card mb-3 shadow">
                            <h5 class="card-header bg-color"><b>№ <?= htmlspecialchars($pers['id']); ?></b></h5>
                            <div class="card-body">
                                <b>Название прайса:</b>
                                <input type="text" name="title" class="form-control mb-2" placeholder="Например: Обучение" value="<?= htmlspecialchars($pers['title']); ?>" />
                                <b>Цена:</b>
                                <input type="number" name="price" class="form-control mb-2" placeholder="Например: 400" value="<?= htmlspecialchars($pers['price']); ?>" />
                                <b>Иконка:</b>
                                <input type="text" name="icon" class="form-control mb-2" placeholder="Например: fas fa-running" value="<?= htmlspecialchars($pers['icon']); ?>" />
                                <b>Описание:</b>
                                <textarea type="text" rows="8" name="description" class="form-control mb-2" placeholder="Например: Что это и с чего его едят"><?= htmlspecialchars($pers['description']); ?></textarea>
                            </div>
                        </div>
                        <input type="submit" class="btn btn-lg btn-success" value="Сохранить" />
                    </form>
                </div>
                <div class="col-md-6 text-center">
                    <div class="<?= htmlspecialchars($pers['icon']); ?> fa-4x"></div>
                </div>
            </div>
        <?php
            return;
        }
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `db_prices` WHERE `id` > 0");
    $stmt->execute();
    $rows = $stmt->fetchColumn();

    if ($rows == 0) {
        echo '<table class="table table-sm table-bordered text-center"><tbody><tr><td colspan="7"><div class="alert alert-danger">Категорий нет</div></td></tr></tbody></table>';
    } else {
        ?>
        <table class="table table-sm table-bordered text-center shadow">
            <thead>
                <tr>
                    <th>№</th>
                    <th width="200px">Название</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Иконка</th>
                    <th colspan="2">Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM `db_prices` ORDER BY `id` DESC LIMIT 50");
                $stmt->execute();
                $shop = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($shop as $item) {
                ?>
                    <tr>
                        <td><?= $item['id']; ?></td>
                        <td><?= htmlspecialchars($item['title']); ?></td>
                        <td><?= htmlspecialchars(mb_strimwidth($item['description'], 0, 170, '...')); ?></td>
                        <td><?= htmlspecialchars($item['price']); ?></td>
                        <td><i class="<?= htmlspecialchars($item['icon']); ?> fa-2x"></i></td>
                        <td><a title="Редактировать" class="btn btn-warning btn-sm p-3" href="/<?= $adm; ?>/prices/edit/<?= $item['id']; ?>"><i class="fa fa-pencil fa-lg"></i></a></td>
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