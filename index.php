<?php
date_default_timezone_set('Europe/Moscow');

$html_type = null;
if (isset($_GET['html_type']) && in_array($_GET['html_type'], ['TABLE', 'DIV'], true)) {
    $html_type = $_GET['html_type'];
}

$content = null;
if (isset($_GET['content'])) {
    $val = filter_var($_GET['content'], FILTER_VALIDATE_INT);
    if ($val !== false && $val >= 2 && $val <= 9) {
        $content = $val;
    }
}

function outNumAsLink($x)
{
    if ($x >= 2 && $x <= 9) {
        return '<a class="num-link" href="?content=' . $x . '">' . $x . '</a>';
    }
    return (string)$x;
}

function formatFormula($n, $i)
{
    return outNumAsLink($n) . ' x ' . outNumAsLink($i) . ' = ' . outNumAsLink($i * $n);
}

function outRow($n)
{
    for ($i = 2; $i <= 9; $i++) {
        echo '<div class="tt-line">' . formatFormula($n, $i) . '</div>';
    }
}

function outTableForm($content)
{
    $table_class = $content === null ? 'tt-table' : 'tt-table tt-table-single';
    echo '<div class="table-wrap"><table class="' . $table_class . '"><tbody>';
    if ($content === null) {
        for ($i = 2; $i <= 9; $i++) {
            echo '<tr>';
            for ($n = 2; $n <= 9; $n++) {
                echo '<td class="ttRow">' . formatFormula($n, $i) . '</td>';
            }
            echo '</tr>';
        }
    } else {
        for ($i = 2; $i <= 9; $i++) {
            echo '<tr><td class="ttSingleRow">' . formatFormula($content, $i) . '</td></tr>';
        }
    }
    echo '</tbody></table></div>';
}

function outDivForm($content)
{
    echo '<div class="tt-blocks">';
    if ($content === null) {
        for ($i = 2; $i <= 9; $i++) {
            echo '<div class="ttRow">';
            outRow($i);
            echo '</div>';
        }
    } else {
        echo '<div class="ttSingleRow">';
        outRow($content);
        echo '</div>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Лабораторная работа №11</title>
  <link rel="stylesheet" href="index.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Clarity+City:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
  <header class="header">
    <div class="logo-area">
      <h1>ELeventh lab</h1>
    </div>

    <nav id="main_menu" class="nav-list" aria-label="Главное меню">
      <?php
      $table_href = '?html_type=TABLE' . ($content !== null ? '&amp;content=' . $content : '');
      echo '<a href="' . $table_href . '"';
      if ($html_type === 'TABLE') {
          echo ' class="selected"';
      }
      echo '>Табличная верстка</a>';

      $div_href = '?html_type=DIV' . ($content !== null ? '&amp;content=' . $content : '');
      echo '<a href="' . $div_href . '"';
      if ($html_type === 'DIV') {
          echo ' class="selected"';
      }
      echo '>Блочная верстка</a>';
      ?>
    </nav>
  </header>

  <div class="page-body">
    <aside id="product_menu" class="sidebar" aria-label="Основное меню">
      <h2>Содержание</h2>
      <?php
      $all_href = $html_type !== null ? '?html_type=' . $html_type : 'index.php';
      echo '<a href="' . $all_href . '"';
      if ($content === null) {
          echo ' class="selected"';
      }
      echo '>Всё</a>';

      for ($i = 2; $i <= 9; $i++) {
          $item_href = '?content=' . $i . ($html_type !== null ? '&amp;html_type=' . $html_type : '');
          echo '<a href="' . $item_href . '"';
          if ($content === $i) {
              echo ' class="selected"';
          }
          echo '>' . $i . '</a>';
      }
      ?>
    </aside>

    <main class="main-content">
      <h2>
        <?php echo $content === null ? 'Вся таблица умножения' : 'Таблица умножения на ' . $content; ?>
      </h2>
      <?php
      if ($html_type === null || $html_type === 'TABLE') {
          outTableForm($content);
      } else {
          outDivForm($content);
      }
      ?>
    </main>
  </div>

  <footer class="footer" id="contacts">
    <div class="footer-meta">
      <?php
      if ($html_type === null || $html_type === 'TABLE') {
          $s = 'Табличная верстка. ';
      } else {
          $s = 'Блочная верстка. ';
      }

      if ($content === null) {
          $s .= 'Таблица умножения полностью. ';
      } else {
          $s .= 'Столбец таблицы умножения на ' . $content . '. ';
      }

      echo '<p>' . htmlspecialchars($s . date('d.m.Y H:i:s')) . '</p>';
      ?>
    </div>
    <div class="contacts">
      <p>Email: example@gmail.com | Phone: +7(999)999-99-99</p>
    </div>
    <div class="footer-content">
      <p>2026. My Website. All rights reserved</p>
    </div>
  </footer>
</body>

</html>
