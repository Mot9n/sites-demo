<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Размеры и уход';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / Размеры и уход</nav>
    <h1>Размеры и уход</h1>
    <p>Всё, что нужно знать, чтобы вещь сидела и жила долго.</p>
  </div>
</div>
<section>
  <div class="wrap">
    <div class="acc">
      <details open>
        <summary>Таблица размеров</summary>
        <div class="inner">
          <table>
            <thead><tr><th>Размер</th><th>Грудь, см</th><th>Талия, см</th><th>Бёдра, см</th></tr></thead>
            <tbody>
              <tr><td>S</td><td>88–92</td><td>68–72</td><td>92–96</td></tr>
              <tr><td>M</td><td>92–96</td><td>72–76</td><td>96–100</td></tr>
              <tr><td>L</td><td>96–100</td><td>76–81</td><td>100–105</td></tr>
              <tr><td>XL</td><td>100–106</td><td>81–87</td><td>105–111</td></tr>
            </tbody>
          </table>
          <p>Между размерами берите меньший: лён и хлопок дают усадку 2–3% после первой стирки и разносятся по фигуре.</p>
        </div>
      </details>
      <details>
        <summary>Уход за льном и хлопком</summary>
        <div class="inner">
          <p>Стирка при 30°, отжим 600, сушка в расправленном виде в тени. Гладить слегка влажной. Не использовать хлор и кондиционер — они убивают волокно.</p>
        </div>
      </details>
      <details id="return">
        <summary>Обмен и возврат</summary>
        <div class="inner">
          <p>14 дней на обмен без объяснений, если бирки целы. Обратную доставку оплачиваем сами — присылаем курьера.</p>
        </div>
      </details>
      <details>
        <summary>Доставка</summary>
        <div class="inner">
          <p>СПб — курьером 400 ₽, на следующий день. Россия — СДЭК 2–5 дней, от 350 ₽. Самовывоз из шоурума бесплатно, Пн–Сб с 12 до 20.</p>
        </div>
      </details>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
