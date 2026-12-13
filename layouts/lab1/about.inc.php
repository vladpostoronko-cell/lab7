<?php if (!defined('LAB7_RENDER')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>О разработчике</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            header h1 {
                background-color: #222;      /* цвет прямоугольника */
                color: #ffcc00;                 /* цвет текста внутри */
                padding: 10px 20px;          /* внутренние отступы — задают высоту */
                width: 100%;
                display: flex;
                justify-content: center; 
                
            }
            nav {
                background-color: #484848;
                width: 100%;
                display: flex;
                position: sticky;
                top: 0;
                z-index: 1000;
                width: 100%;
                justify-content: center; 
            }
            a {
                color:#ffcc00;
                padding: 10px 20px;  
                width: 100%;
                display: flex;
                justify-content: center; 
                text-decoration: none;
            }
            .card_img img {
                background:#b1a175;
                border-radius: 12px;
                width: 200px;
                padding: 8px;
                border-radius: 12px;
            }
            #about{
                display: flex;
                gap: 20px; 
            }
            body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 16px;        /* базовый размер */
            font-weight: 400;       /* жирность: 400 = normal, 700 = bold */
            font-style: normal;     /* normal | italic */
            line-height: 1.6;       /* межстрочный интервал (без единиц — множитель) */
            }
            .skills {
                max-width: 700px;
                margin: 0 auto;
                padding: 40px;
            }

            .skills h2 {
                text-align: center;
                margin-bottom: 30px;
                color: #222;
            }

            .skill {
                margin-bottom: 20px;
            }
            footer p {
                display: flex;
                justify-content: center;
                margin-top: 20px;
                font-size: 12px;
            }

            /* Название и процент */
            .skill__head {
                display: flex;
                justify-content: space-between;
                margin-bottom: 6px;
                font-size: 0.95rem;
                color: #333;
                font-weight: 600;
            }

            .skill__percent {
                color: #0066cc;
            }

            /* Серая полоса */
            .skill__bar {
                height: 12px;
                background: #e5e7eb;
                border-radius: 6px;
                overflow: hidden;
            }

            /* Заполненная часть */
            .skill__fill {
                height: 100%;
                background: linear-gradient(90deg, #0066cc, #4f9dff);
                border-radius: 6px;
                transition: width 1.2s ease;
            }
        </style>
    <link rel="stylesheet" href="layouts/lab1/style_form.css">
    <?php themeStyles(); ?>
</head>
    <body class="lab7-legacy">
<?php menu(); ?>
        <header>
            <h1>О разработчике</h1>
        </header>
        <nav>
            <a href="a.php?page=main">Вернуться на главную</a>
            <a href="a.php?page=history">История города</a>
            <a href="a.php?page=Infrastructure">Инфраструктура города</a>
            <a href="a.php?page=cult">Культура и исскуство</a>
        </nav>
        <div class="card_img">
            <section id="about">
                <div class="public-profile-placeholder" aria-hidden="true" style="width:220px;min-height:220px;background:#ddd;border-radius:10px;flex-shrink:0;"></div>
                <div class="card_body">
                    <h3>Разработчик сайта</h3>
                    <p>Учебный проект по веб-разработке.</p>
                    <p>На этой странице представлены навыки и форма обратной связи.</p>
                </div>
            </section>
            <section class="skills">
                <h2>Уровень владения навыками</h2>

                <div class="skill">
                    <div class="skill__head">
                        <span class="skill__name">HTML</span>
                        <span class="skill__percent">50%</span>
                    </div>
                    <div class="skill__bar">
                        <div class="skill__fill" style="width: 50%"></div>
                    </div>
                </div>

                <div class="skill">
                    <div class="skill__head">
                        <span class="skill__name">CSS</span>
                        <span class="skill__percent">50%</span>
                    </div>
                    <div class="skill__bar">
                        <div class="skill__fill" style="width: 50%"></div>
                    </div>
                </div>

                <div class="skill">
                    <div class="skill__head">
                        <span class="skill__name">JavaScript</span>
                        <span class="skill__percent">60%</span>
                    </div>
                    <div class="skill__bar">
                        <div class="skill__fill" style="width: 60%"></div>
                    </div>
                </div>

                <div class="skill">
                    <div class="skill__head">
                        <span class="skill__name">Python</span>
                        <span class="skill__percent">75%</span>
                    </div>
                    <div class="skill__bar">
                        <div class="skill__fill" style="width: 75%"></div>
                    </div>
                </div>

                <div class="skill">
                    <div class="skill__head">
                        <span class="skill__name">Git</span>
                        <span class="skill__percent">60%</span>
                    </div>
                    <div class="skill__bar">
                        <div class="skill__fill" style="width: 60%"></div>
                    </div>
                </div>
            </section>
            <div class="feedback-wrapper">
                
        <form class="Communication" action="#" method="post">
            <h2>Обратная связь</h2>
            <div class="form-group">
                <label for="name">Имя</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Введите ваше имя"
                    required
                    minlength="2"
                    maxlength="50">
                <span class="error-message">Введите имя (от 2 до 50 символов)</span>
            </div>
            <div class="form-group">
                <label for="email">Почта</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Введите вашу почту"
                    required
                    minlength="8"
                    maxlength="50">
                <span class="error-message">Введите вашу почту (от 8 до 50 символов)</span>
            </div>
            <div class="form-group">
                <label for="message">Сообщение</label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Введите сообщение"
                    required
                    minlength="10"
                    maxlength="300"></textarea>
                <span class="error-message">Введите ваше сообщение (от 10 до 300 символов)</span>
            </div>
            <button type="submit" class="btn">Отправить</button>
        </form>
            </div>
            <!-- Подвал -->
                <footer>
                    <p>&copy; 2026 Город Артёмовск. Все права защищены.</p>
                </footer>  
            </div>
    </body>