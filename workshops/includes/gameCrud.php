<?php
class gameCrud
{
    private function connect(): PDO
    {
        return new PDO("mysql:host=localhost;dbname=game_demo;charset=utf8mb4", "root", "");
    }
    public function readAll(): array
    {
        return $this->connect()->query("SELECT * FROM game ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
}