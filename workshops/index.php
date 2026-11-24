<?php

require_once "include/Game.php";
require_once "include/dbfunctions.php";

$zeldaGame = new Game();

$zeldaGame->titel = "Tears of the Kingdom";
$zeldaGame->prijs = 60;
$zeldaGame->genre = "adventure";

$zeldaGame->voorstellen();

echo "<br>De prijs zonder korting is:" .
    $zeldaGame->prijs;

$zeldaGame->geefKorting();
echo "<br>De prijs met korting is:" .
    $zeldaGame->prijs;

$stmt = $pdo->query("SELECT game_id AS id, title, ge.name AS genrenaam FROM games as g LEFT JOIN genres as ge on g.genre_id = ge.genre_id;");

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo "<br>" . $row['game_id'] . " " . $row['title'] . " " . $row['genrenaam'];
}