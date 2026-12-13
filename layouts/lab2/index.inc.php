<?php if (!defined('LAB7_RENDER')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- SEO -->
  <title>AirShop — Дешевые авиабилеты онлайн | Поиск и бронирование</title>
  <meta name="description" content="Купить авиабилеты по низким ценам. Поиск дешевых билетов на самолет по всему миру. Бронирование за 2 минуты.">
  <meta name="keywords" content="авиабилеты, дешевые билеты, самолет, бронирование">
  <meta name="robots" content="index, follow">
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
          <li><a href="b.php?page=index" class="active">Главная</a></li>
          <li><a href="b.php?page=catalog">Авиабилеты</a></li>
          <li><a href="b.php?page=booking">Бронирование</a></li>
          <li><a href="b.php?page=contacts">Контакты</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container">
        <h1>Найдите дешевые авиабилеты</h1>
        <p>Быстрый поиск и бронирование по всему миру</p>
      </div>
    </section>

    <section class="search-section">
      <div class="container">
        <form class="search-form" id="searchForm" novalidate>
          <div class="form-group">
            <label for="from">Откуда</label>
            <input type="text" id="from" placeholder="Москва" required minlength="2">
            <span class="error-msg" id="fromError"></span>
          </div>
          <div class="form-group">
            <label for="to">Куда</label>
            <input type="text" id="to" placeholder="Сочи" required minlength="2">
            <span class="error-msg" id="toError"></span>
          </div>
          <div class="form-group">
            <label for="date">Дата вылета</label>
            <input type="date" id="date" required>
            <span class="error-msg" id="dateError"></span>
          </div>
          <button type="submit" class="btn-primary">Найти билеты</button>
        </form>
      </div>
    </section>

    <section class="catalog-section">
      <div class="container">
        <h2>Популярные направления</h2>
        <div class="cards-grid">
          <article class="card">
            <div class="card-img-wrapper">
              <img src="layouts/lab2/sochi.jpg" alt="Сочи">
            </div>
            <div class="card-body">
              <h3>Москва → Сочи</h3>
              <p class="price">от 4 500 ₽</p>
              <a href="b.php?page=booking" class="btn-card">Выбрать</a>
            </div>
          </article>
          <article class="card">
            <div class="card-img-wrapper">
              <img src="layouts/lab2/dostoprimechatelnosti-sankt-peterburga.jpg" alt="Санкт-Петербург">
            </div>
            <div class="card-body">
              <h3>Москва → Санкт-Петербург</h3>
              <p class="price">от 2 800 ₽</p>
              <a href="b.php?page=booking" class="btn-card">Выбрать</a>
            </div>
          </article>
          <article class="card">
            <div class="card-img-wrapper">
              <img src="layouts/lab2/2022-09-30_084042.jpg" alt="Казань">
            </div>
            <div class="card-body">
              <h3>Москва → Казань</h3>
              <p class="price">от 3 200 ₽</p>
              <a href="b.php?page=booking" class="btn-card">Выбрать</a>
            </div>
          </article>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>© 2026 AirShop. Все права защищены.</p>
      <p><a href="b.php?page=email">Посмотреть пример Email-рассылки</a></p>
    </div>
  </footer>

  <script>
    // Валидация формы поиска
    document.getElementById('searchForm').addEventListener('submit', function(e) {
      e.preventDefault();
      let valid = true;
      
      const from = document.getElementById('from');
      const to = document.getElementById('to');
      const date = document.getElementById('date');
      
      // Очистка ошибок
      document.getElementById('fromError').textContent = '';
      document.getElementById('toError').textContent = '';
      document.getElementById('dateError').textContent = '';
      
      if (from.value.trim().length < 2) {
        document.getElementById('fromError').textContent = 'Укажите город (от 2 символов)';
        valid = false;
      }
      if (to.value.trim().length < 2) {
        document.getElementById('toError').textContent = 'Укажите город (от 2 символов)';
        valid = false;
      }
      if (!date.value) {
        document.getElementById('dateError').textContent = 'Выберите дату вылета';
        valid = false;
      }
      
      if (valid) {
        window.location.href = 'b.php?page=catalog'; // Имитация поиска
      }
    });
  </script>
</body>
</html>