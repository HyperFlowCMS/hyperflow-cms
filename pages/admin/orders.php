<?php if (!defined('HyperFlow')) {
    echo ('Выявлена попытка взлома!');
    exit();
} ?>

<h3 class="text-center py-2">Заказы</h3>

<?php
// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    try {
        $order_id = intval($_POST['order_id']);
        $new_status = intval($_POST['new_status']);

        $stmt = $pdo->prepare("UPDATE db_orders SET status = :status WHERE id = :id");
        $stmt->execute([
            'status' => $new_status,
            'id' => $order_id
        ]);

        echo '<div class="alert alert-success text-center">Статус заказа успешно изменен!</div>';
        header('Refresh:2');
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger text-center">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}
?>

<table class="table table-sm table-bordered text-center shadow">
    <thead>
        <tr>
            <th>№</th>
            <th>Пакет</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Дата заказа</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM db_orders ORDER BY order_date DESC LIMIT 50");
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($orders)) {
                echo '<tr><td colspan="7"><div class="alert alert-info">Заказов нет</div></td></tr>';
            } else {
                foreach ($orders as $order) {
        ?>
                    <tr>
                        <td><?= $order['id']; ?></td>
                        <td><?= htmlspecialchars($order['package_title']); ?></td>
                        <td><?= htmlspecialchars($order['name']); ?></td>
                        <td><?= htmlspecialchars($order['email']); ?></td>
                        <td><?= date("d.m.Y в H:i", $order['order_date']); ?></td>
                        <td>
                            <?= $order['status'] == 0
                                ? '<span class="badge bg-warning">Новый</span>'
                                : '<span class="badge bg-success">Обработан</span>'; ?>
                        </td>
                        <td>
                            <form action="" method="POST" class="m-0 p-0 d-inline">
                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                <input type="hidden" name="new_status" value="<?= $order['status'] == 0 ? 1 : 0; ?>">
                                <button type="submit" name="change_status" class="btn btn-sm <?= $order['status'] == 0 ? 'btn-success' : 'btn-warning'; ?>">
                                    <?= $order['status'] == 0 ? 'Обработать' : 'Вернуть в новые'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
        <?php
                }
            }
        } catch (PDOException $e) {
            echo '<tr><td colspan="7"><div class="alert alert-danger">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div></td></tr>';
        }
        ?>
    </tbody>
</table>