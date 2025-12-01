<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>PHP</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .block { background: #f4f4f4; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ddd; }
        h3 { margin-top: 0; color: #333; }
        pre { background: #fff; padding: 10px; border: 1px solid #ccc; }
    </style>
</head>
<body>

<h1>Лабораторна робота №4</h1>
<h2>Обробка масивів</h2>

<div class="block">
    <h3>Вхідні дані</h3>
    <?php
    $array1 = [1, 5, 2, 5, 3, 8, 1];
    $array2 = [3, 4, 4, 6, 1, 9, 3];
    
    echo "<b>Масив 1:</b> " . implode(", ", $array1) . "<br>";
    echo "<b>Масив 2:</b> " . implode(", ", $array2) . "<br>";
    ?>
</div>

<div class="block">
    <h3>1. Видалення дублікатів з кожного масиву</h3>
    <?php
    $arr1_unique = array_unique($array1);
    $arr2_unique = array_unique($array2);

    echo "Масив 1 (без повторів): " . implode(", ", $arr1_unique) . "<br>";
    echo "Масив 2 (без повторів): " . implode(", ", $arr2_unique) . "<br>";
    ?>
</div>

<div class="block">
    <h3>2. Кількість дублюючих елементів двох масивів</h3>
    <?php
    $intersection = array_intersect($arr1_unique, $arr2_unique);
    $count_duplicates = count($intersection);

    echo "Спільні елементи: " . implode(", ", $intersection) . "<br>";
    echo "<b>Кількість спільних елементів: $count_duplicates</b>";
    ?>
</div>

<div class="block">
    <h3>3. Злиття масивів та видалення дублікатів</h3>
    <?php
    $merged = array_merge($array1, $array2);
    $merged_unique = array_unique($merged);
    $final_array = array_values($merged_unique);

    echo "Об'єднаний унікальний масив:<br>";
    echo "<pre>";
    print_r($final_array);
    echo "</pre>";
    ?>
</div>

<div class="block">
    <h3>4. Реверс масиву</h3>
    <?php
    $reversed_array = [];

    foreach ($final_array as $element) {
        array_unshift($reversed_array, $element);
    }

    echo "Інвертований масив:<br>";
    echo "<pre>";
    print_r($reversed_array);
    echo "</pre>";
    ?>
</div>

</body>
</html>