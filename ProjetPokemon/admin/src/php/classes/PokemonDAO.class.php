<?php
class PokemonDAO {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        try {
            $sql = "SELECT id, nom, prix, quantite, image FROM pokemon ORDER BY nom ASC";
            $stmt = $this->db->query($sql);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $pokemons = [];
            foreach ($rows as $row) {
                $pokemons[] = new Pokemon(
                    $row['id'] ?? null,
                    $row['nom'] ?? null,
                    $row['prix'] ?? null,
                    $row['quantite'] ?? null,
                    $row['image'] ?? null
                );
            }
            return $pokemons;

        } catch (PDOException $e) {
            error_log('Erreur dans getAll() : ' . $e->getMessage());
            return [];
        }
    }
}
?>
