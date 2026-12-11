<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database;
use PDO;

/**
 * Tot SQL-ul pentru știri se află aici.
 * Rezultatele au exact forma modelului Stire din Angular:
 * { id, titlu, rezumat, categorie, autor, data, minuteCitire, vizualizari }
 */
final class StiriRepository
{
    private const SELECT = 'SELECT s.id, s.titlu, s.rezumat,
            c.slug AS categorie, a.nume AS autor,
            s.data_publicare AS data, s.minute_citire AS minuteCitire, s.vizualizari
        FROM stiri s
        JOIN categorii c ON c.id = s.categorie_id
        JOIN autori a ON a.id = s.autor_id';

    private function db(): PDO
    {
        return Database::connection();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(?string $categorie, ?string $q, int $limit, int $offset): array
    {
        $where  = [];
        $params = [];

        if ($categorie !== null) {
            $where[]               = 'c.slug = :categorie';
            $params[':categorie']  = $categorie;
        }
        if ($q !== null && $q !== '') {
            $where[]     = 's.titlu LIKE :q';
            $params[':q'] = '%' . addcslashes($q, '%_\\') . '%';
        }

        $sql = self::SELECT
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY s.data_publicare DESC, s.id DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->db()->prepare($sql);
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'normalize'], $stmt->fetchAll());
    }

    /** @return array<int, array<string, mixed>> */
    public function top(int $n = 5): array
    {
        $stmt = $this->db()->prepare(
            self::SELECT . ' ORDER BY s.vizualizari DESC, s.id ASC LIMIT :n'
        );
        $stmt->bindValue(':n', $n, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'normalize'], $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db()->prepare(self::SELECT . ' WHERE s.id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        return $row === false ? null : $this->normalize($row);
    }

    /** @param array{titlu:string,rezumat:string,categorie:string,autor:string,data:string,minuteCitire:int} $d */
    public function create(array $d): int
    {
        $stmt = $this->db()->prepare(
            'INSERT INTO stiri (titlu, rezumat, categorie_id, autor_id, data_publicare, minute_citire)
             VALUES (:titlu, :rezumat, :categorie_id, :autor_id, :data, :minute)'
        );
        $stmt->execute([
            ':titlu'        => $d['titlu'],
            ':rezumat'      => $d['rezumat'],
            ':categorie_id' => $this->categorieId($d['categorie']),
            ':autor_id'     => $this->autorId($d['autor']),
            ':data'         => $d['data'],
            ':minute'       => $d['minuteCitire'],
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db()->prepare(
            'UPDATE stiri
                SET titlu = :titlu, rezumat = :rezumat, categorie_id = :categorie_id,
                    autor_id = :autor_id, data_publicare = :data, minute_citire = :minute
              WHERE id = :id'
        );
        $stmt->execute([
            ':titlu'        => $d['titlu'],
            ':rezumat'      => $d['rezumat'],
            ':categorie_id' => $this->categorieId($d['categorie']),
            ':autor_id'     => $this->autorId($d['autor']),
            ':data'         => $d['data'],
            ':minute'       => $d['minuteCitire'],
            ':id'           => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db()->prepare('DELETE FROM stiri WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    /** @return string[] */
    public function slugs(): array
    {
        return $this->db()->query('SELECT slug FROM categorii ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
    }

    private function categorieId(string $slug): int
    {
        $stmt = $this->db()->prepare('SELECT id FROM categorii WHERE slug = :slug');
        $stmt->execute([':slug' => $slug]);

        return (int) $stmt->fetchColumn();
    }

    /** Returnează id-ul autorului; îl creează dacă nu există. */
    private function autorId(string $nume): int
    {
        $stmt = $this->db()->prepare(
            'INSERT INTO autori (nume) VALUES (:nume)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
        );
        $stmt->execute([':nume' => $nume]);

        return (int) $this->db()->lastInsertId();
    }

    private function normalize(array $row): array
    {
        return [
            'id'           => (int) $row['id'],
            'titlu'        => $row['titlu'],
            'rezumat'      => $row['rezumat'],
            'categorie'    => $row['categorie'],
            'autor'        => $row['autor'],
            'data'         => $row['data'],
            'minuteCitire' => (int) $row['minuteCitire'],
            'vizualizari'  => (int) $row['vizualizari'],
        ];
    }
}
