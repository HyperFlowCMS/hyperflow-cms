<?php
if (!defined('HyperFlow')) {
  echo ('Выявлена попытка взлома!');
  exit();
}
# Пользователь вышел
if (!empty($pg->segment[1]) && $pg->segment[1] === 'exit') {
  session_destroy();
  header('Location: /admin');
  return;
}
try {
  // Запрос конфигурации
  $stmt = $pdo->prepare("SELECT * FROM db_conf WHERE id = :id LIMIT 1");
  $stmt->execute(['id' => 1]);
  $cnf = $stmt->fetch(PDO::FETCH_ASSOC);

  // Подсчёт категорий
  $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM db_prices");
  $stmt->execute();
  $prices = $stmt->fetchColumn();

  // Подсчёт заказов
  $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM db_orders");
  $stmt->execute();
  $orders = $stmt->fetchColumn();

  // Подсчёт фотографий
  $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM db_gallery");
  $stmt->execute();
  $gallery = $stmt->fetchColumn();

  # Пользователь вышел
  if (!empty($pg->segment[1]) && $pg->segment[1] === 'exit') {
    session_destroy();
    header('Location: /admin');
    return;
  }
} catch (PDOException $e) {
  echo '<div class="alert alert-danger text-center">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
  exit();
}
?>

<h3 class="text-center py-2">Статистика</h3>

<div class="row text-center text-uppercasem justify-content-center pt-2">
  <div class="col-lg-3 col-md-6 p-1">
    <div class="text-center bg-warning radius py-2 m-1 shadow">
      <i class="fas fa-wallet fa-2x"></i>
      <span class="h2 px-2"> <?= $prices; ?> <small>шт.</small></span>
      <h5>Прайсов</h5>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 p-1">
    <div class="text-center bg-warning py-2 m-1 shadow">
      <i class="fas fa-money-bill-alt fa-2x"></i>
      <span class="h2 px-2"> <?= $orders; ?> <small>шт.</small></span>
      <h5>Заказов</h5>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 p-1">
    <div class="text-center bg-warning py-2 m-1 shadow">
      <i class="fas fa-image fa-2x"></i>
      <span class="h2 px-2"> <?= $gallery; ?> <small>шт.</small></span>
      <h5>Фотографий</h5>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 p-1">
    <div class="text-center bg-warning py-2 m-1 shadow">
      <i class="fas fa-calendar-alt fa-2x"></i>
      <span class="h2 px-2"> <?= intval((time() - $cnf['start']) / 86400); ?> <small>дн.</small></span>
      <h5>Работаем</h5>
    </div>
  </div>
</div>