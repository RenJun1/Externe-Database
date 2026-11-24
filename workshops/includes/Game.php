<?php
class Game
{
    public $titel;
    public $genre;
    public $prijs;

    public function voorstellen() {
        echo "Dit spel heet " . $this->titel;
    }

    public function geefKorting() {

    }
}