<?php
require 'configapi.php';

$movie = null;

// ==================================================================
// Функция: GET-запрос через file_get_contents
// file_get_contents - получить файл из сети интернет (Например: json)
// ==================================================================
function ISIP_http_get(string $url): string {
    $option = stream_context_create([ 'http' => ['timeout' => 10,'ignore_errors' => true]]);
    return @file_get_contents($url, false, $option);
}

if(isset($_GET['id'])) {
    $movie_id = $_GET['id'];
    // echo $movie_id;
    $url = "https://www.omdbapi.com/?apikey={$api_key}&i={$movie_id}&plot=full";
    // echo $url;
    $data = json_decode(ISIP_http_get($url), true);
    echo "<pre>".print_r($data, 1)."</pre>";
    if ($data) {
        $movie = $data;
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
    <title>Фильм</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <a href="index.php">Вернуться к поиску</a>
    
    <div class="detail-hero">
        <div class="detail-poster">
            <img src="<?php echo $movie['Poster'] ?>" alt="">
        </div>
        <!-- Заглушка появляется в случае того если у фильма нету постера -->
        <?php if ($movie['Poster'] == 'N/A'): ?>
            <img src="poster-zag.png" alt="" width="300px">
        <?php else:?>
            <img src="<?php echo $el['Poster']?>" alt="">
        <?php endif;?>

        <div class="detail-hero-info">
            <div class="detail-hero-title"><?php echo $movie['Title']?></div>
            <div class="detail-hero-meta">
                <?php echo $movie['Year']?> | <?php echo $movie['Runtime']?> | <?php echo $movie['Genre']?> 
            </div>
            <div class="detail-hero-plot"><?php echo $movie['Plot']?></div>
            <div class="detail-hero-rating"><?php echo $movie['imdbRating']?></div>
        </div>
    </div>
    <div class="detail-table">
        <table border="1" cellspacing="0">
            <tr>
                <th align="left">Режиссер</th>
                <td><?php echo $movie['Director']?></td>
            </tr>
            <tr>
                <th align="left">Актеры</th>
                <td><?php echo $movie['Actors']?></td>
            </tr>
            <tr>
                <th align="left">Страна</th>
                <td><?php echo $movie['Country']?></td>
            </tr>
            <tr>
                <th align="left">Язык</th>
                <td><?php echo $movie['Language']?></td>
            </tr>
            <tr>
                <th align="left">Награды</th>
                <td><?php echo $movie['Awards']?></td>
            </tr>
            <!-- Новый поля инфы о фильме -->
            <tr>
                <th align="left">Выпущенный в прокат </th>
                <td><?php echo $movie['Released']?></td>
            </tr>
            <tr>
                <th align="left">Бюджет</th>
                <td><?php echo $movie['imdbVotes']?></td>
            </tr>
            <tr>
                <th align="left">Касса после выпуска</th>
                <td><?php echo $movie['BoxOffice']?></td>
            </tr>
            <tr>
                <th align="left">Веб-сайт</th>
                <td><?php echo $movie['Website']?></td>
            </tr>
        </table>
    </div>
</body>
</html>