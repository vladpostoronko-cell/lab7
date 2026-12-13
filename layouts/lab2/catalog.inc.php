<?php if (!defined('LAB7_RENDER')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Каталог авиабилетов — AirShop</title>
  <meta name="description" content="Список доступных авиабилетов по лучшим ценам. Выберите направление и забронируйте.">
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
          <li><a href="b.php?page=catalog" class="active">Авиабилеты</a></li>
          <li><a href="b.php?page=booking">Бронирование</a></li>
          <li><a href="b.php?page=contacts">Контакты</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="catalog-section">
      <div class="container">
        <h2>Доступные рейсы</h2>
        <div class="cards-grid">
          <article class="card">
            <div class="card-img-wrapper">
              <img src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?auto=format&fit=crop&w=400&q=80" alt="Самолет">
            </div>
            <div class="card-body">
              <h3>Москва → Сочи</h3>
              <p>Вылет: 15 июня, 10:30</p>
              <p class="price">4 500 ₽</p>
              <a href="b.php?page=booking" class="btn-card">Забронировать</a>
            </div>
          </article>
          <article class="card">
            <div class="card-img-wrapper">
              <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=400&q=80" alt="Самолет">
            </div>
            <div class="card-body">
              <h3>Москва → Санкт-Петербург</h3>
              <p>Вылет: 16 июня, 14:15</p>
              <p class="price">2 800 ₽</p>
              <a href="b.php?page=booking" class="btn-card">Забронировать</a>
            </div>
          </article>
          <article class="card">
            <div class="card-img-wrapper">
              <img src="https://images.unsplash.com/photo-1517479149777-5f3b1511d5ad?auto=format&fit=crop&w=400&q=80" alt="Самолет">
            </div>
            <div class="card-body">
              <h3>Москва → Казань</h3>
              <p>Вылет: 17 июня, 08:00</p>
              <p class="price">3 200 ₽</p>
              <a href="b.php?page=booking" class="btn-card">Забронировать</a>
            </div>
          </article>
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