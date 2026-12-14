<?php
if (!defined('HyperFlow')) {
  echo ('Выявлена попытка взлома!');
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $login = trim($_POST["admlogin"] ?? '');
  $password = trim($_POST["admpass"] ?? '');

  // Проверяем длину введенных данных
  if (strlen($login) > 50 || strlen($password) > 50) {
    $error = "Слишком длинный логин или пароль!";
  } else {
    $isPassValid = password_get_info($config->adm_pass)['algo'] !== null
      ? password_verify($password, $config->adm_pass)
      : ($password === $config->adm_pass);

    if (strtolower($login) === strtolower($config->adm_name) && $isPassValid) {
      $_SESSION["admin"] = true;
      header("Location: /" . htmlspecialchars($adm) . "/");
      exit();
    } else {
      $error = "Неверный логин или пароль!";
    }
  }
}
?>

<div class="col-12 d-flex justify-content-center align-items-center min-vh-100 p-3">
  <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
    <div class="text-center mb-4">
      <div class="fs-4 fw-bold mb-1">
        <i class="fa-solid fa-bolt hf-brand-pink me-1"></i>
        <span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span>
      </div>
      <div class="small text-body-secondary">Вход в панель управления</div>
    </div>

    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger rounded-3 text-center py-2 small"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="" method="post">
      <div class="mb-3">
        <label for="admlogin" class="form-label small fw-semibold">Логин</label>
        <input type="text" id="admlogin" placeholder="admin" class="form-control rounded-3" name="admlogin" required maxlength="50" />
      </div>
      <div class="mb-4">
        <label for="admpass" class="form-label small fw-semibold">Пароль</label>
        <input type="password" id="admpass" placeholder="••••" class="form-control rounded-3" name="admpass" required maxlength="50" />
      </div>
      <button type="submit" class="btn btn-hf w-100 rounded-pill fw-semibold mb-3">
        <i class="fa-solid fa-right-to-bracket me-1"></i> Войти
      </button>
      <div class="text-center">
        <a href="/" class="small text-decoration-none text-body-secondary">
          <i class="fa-solid fa-arrow-left me-1"></i> Вернуться на сайт
        </a>
      </div>
    </form>
  </div>
</div>
