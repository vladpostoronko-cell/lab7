<?php if (!defined('LAB7_RENDER')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Скидки на авиабилеты — AirShop</title>
  <style>
    /* Стили внутри, так как почтовые клиенты не всегда подгружают внешние css */
    body { margin: 0; padding: 0; background-color: #f0f4f8; font-family: Arial, sans-serif; }
  </style>
<?php themeStyles(); ?>
</head>
<body class="lab7-legacy">
<?php menu(); ?>
  <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f0f4f8; padding: 20px 0;">
    <tr>
      <td align="center">
        
        <!-- Контейнер письма (600px) -->
        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden;">
          
          <!-- Шапка -->
          <tr>
            <td align="center" style="background-color: #16213e; padding: 25px 20px;">
              <a href="#" style="color: #ffffff; font-size: 24px; font-weight: bold; text-decoration: none;">✈ AirShop</a>
            </td>
          </tr>
          
          <!-- Баннер -->
          <tr>
            <td>
              <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=600&q=80" alt="Самолет" style="display: block; width: 100%; height: auto;" />
            </td>
          </tr>
          
          <!-- Текст -->
          <tr>
            <td style="padding: 30px 25px; color: #1a1a2e;">
              <h2 style="margin: 0 0 15px; font-size: 22px;">Летайте дешевле!</h2>
              <p style="margin: 0 0 15px; font-size: 16px; line-height: 1.5;">Только до конца месяца — скидки до 30% на авиабилеты по России и за рубеж.</p>
              <p style="margin: 0 0 25px; font-size: 16px; line-height: 1.5;">Успейте забронировать по выгодной цене.</p>
              
              <!-- Кнопка -->
              <table border="0" cellspacing="0" cellpadding="0" style="margin: 0 auto;">
                <tr>
                  <td align="center" style="background-color: #ffd700; border-radius: 6px;">
                    <a href="b.php?page=index" style="display: inline-block; padding: 14px 35px; color: #1a1a2e; font-size: 16px; font-weight: bold; text-decoration: none;">Найти билеты</a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          
          <!-- Подвал -->
          <tr>
            <td align="center" style="background-color: #f8f9fa; padding: 20px; color: #888888; font-size: 12px;">
              <p style="margin: 0 0 8px;">© 2026 AirShop. Все права защищены.</p>
              <p style="margin: 0;">Вы получили это письмо, потому что подписались на рассылку.</p>
              <p style="margin: 8px 0 0;"><a href="#" style="color: #16213e;">Отписаться</a></p>
            </td>
          </tr>
          
        </table>
        
      </td>
    </tr>
  </table>
</body>
</html>