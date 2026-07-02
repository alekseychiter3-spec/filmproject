<?php 
// Подключения API-ключа
require 'configapi.php';


$movies = [];
$error = null;
$query = '';


// ==================================================================
// Функция: GET-запрос через file_get_contents
// file_get_contents - получить файл из сети интернет (Например: json)
// ==================================================================
function ISIP_http_get(string $url): string {
    $option = stream_context_create([ 'http' => ['timeout' => 10,'ignore_errors' => true]]);
    return @file_get_contents($url, false, $option);
}


//ПОиск
if(isset($_GET['q'])) {
    $query = $_GET['q'];
    $url = "https://www.omdbapi.com/?apikey={$api_key}&s=".urlencode($query);
    $data = json_decode(ISIP_http_get($url), true);
    // echo "<pre>".print_r($data, 1)."</pre>";
    if ($data) {
        $movies = $data['Search'];
    } else {
        $error = "Ошибка! НЕт ответа от сервера :((";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фильмы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Фильмы</h1>
    <!-- Шапка -->
    <div class="header">
        <div class="logo">ИСИП Поиск</div>
        <form action="index.php" method="GET">
            <input type="text" placeholder="Название фильма..." required name="q">
            <button type="submit">Искать</button>
        </form>
    </div>

    <!-- <?php 
        echo "<pre>".print_r($movies, 1)."</pre>";
    ?> -->

    <div class="result-title">Результаты поиска</div>
    <div class="result-list">
        <?php foreach($movies as $el): ?>
            <a class="result-card" href="film.php?id=<?php echo $el['imdbID']?>">
                <!-- Заглушка появляется в случае того если у фильма нету постера -->
                <?php if ($el['Poster'] == 'N/A'): ?>
                    <img src="poster-zag.png" alt="" width="300px">
                <?php else:?>
                    <img src="<?php echo $el['Poster']?>" alt="">
                <?php endif;?>

                <div class="result-body">
                    <div class="result-name"><?php echo $el['Title']?></div>
                    <div class="result-year"><?php echo $el['Year']?></div>
                    <div class="result-type"><?php echo $el['Type']?></div>
                </div>
            </a>
        <?php endforeach;?> 
    </div>
</body>
</html>