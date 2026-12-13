<?php if (!defined('LAB7_RENDER')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Контакты — AirShop</title>
  <meta name="description" content="Свяжитесь с нами. Поддержка 24/7, телефон, email и адрес офиса.">
  <link rel="stylesheet" href="layouts/lab2/style.css">
<?php themeStyles(); ?>
</head>
<body class="lab7-legacy">
<?php menu(); ?>

  <header class="site-header">
    <div class="container header-inner">
      <a href="b.php?page=index" class="logo">✈ AirShop</a>
      <nav>
        <ul class="nav-list">
          <li><a href="b.php?page=index">Главная</a></li>
          <li><a href="b.php?page=catalog">Авиабилеты</a></li>
          <li><a href="b.php?page=booking">Бронирование</a></li>
          <li><a href="b.php?page=contacts" class="active">Контакты</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="catalog-section">
      <div class="container">
        <h2>Наши контакты</h2>
        <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
          <p><strong>Телефон:</strong> +7 (000) 000-00-00</p>
          <p><strong>Email:</strong> support@example.com</p>
          <p><strong>Адрес:</strong> Пример адреса офиса</p>
          <p><strong>Режим работы:</strong> Круглосуточно</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>© 2026 AirShop. Все права защищены.</p>
    </div>
  </footer>
</body>
</html>