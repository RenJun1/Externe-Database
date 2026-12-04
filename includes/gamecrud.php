<?php
class GameCrud
{
    private function connect(): PDO
    {
        return new PDO('mysql:host=localhost;dbname=game_demo;charset=utf8mb4', 'root', '');
    }

    public function create(array $game): void
    {
        $pdo = $this->connect();
        $sql = 'INSERT INTO games (api_id, titel, goedkoopste_prijs, afbeelding)
                VALUES (:api_id, :titel, :prijs, :afbeelding)
                ON DUPLICATE KEY UPDATE titel = VALUES(titel),
                goedkoopste_prijs = VALUES(goedkoopste_prijs), afbeelding = VALUES(afbeelding)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'api_id' => $game['gameID'],
            'titel' => $game['external'],
            'prijs' => $game['cheapest'],
            'afbeelding' => $game['thumb']
        ]);
    }

    public function readAll(): array
    {
        return $this->connect()->query('SELECT * FROM games ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(int $id, string $titel): void
    {
        $stmt = $this->connect()->prepare('UPDATE games SET titel = ? WHERE id = ?');
        $stmt->execute([$titel, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connect()->prepare('DELETE FROM games WHERE id = ?');
        $stmt->execute([$id]);
    }
}


