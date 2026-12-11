<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\StiriRepository;
use App\Request;
use App\Response;
use DateTime;

final class StiriController
{
    private StiriRepository $repo;

    public function __construct()
    {
        $this->repo = new StiriRepository();
    }

    /** GET /api/stiri?categorie=tech&q=telefon&limit=10&offset=0 */
    public function index(): void
    {
        $categorie = isset($_GET['categorie']) && is_string($_GET['categorie']) ? $_GET['categorie'] : null;
        $q         = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : null;
        $limit     = max(1, min(100, (int) ($_GET['limit'] ?? 50)));
        $offset    = max(0, (int) ($_GET['offset'] ?? 0));

        if ($categorie !== null && !in_array($categorie, $this->repo->slugs(), true)) {
            Response::error('Categorie necunoscută', 422, [
                'categorie' => 'Valori permise: ' . implode(', ', $this->repo->slugs()),
            ]);
        }

        Response::json($this->repo->all($categorie, $q, $limit, $offset));
    }

    /** GET /api/stiri/top — cele mai citite 5 știri */
    public function top(): void
    {
        Response::json($this->repo->top(5));
    }

    /** GET /api/stiri/{id} */
    public function show(string $id): void
    {
        Response::json($this->findOr404($id));
    }

    /** POST /api/stiri */
    public function store(): void
    {
        [$clean, $errors] = $this->validate(Request::json());
        if ($errors !== []) {
            Response::error('Date invalide', 422, $errors);
        }

        $id = $this->repo->create($clean);
        header('Location: ' . rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') . '/' . $id);
        Response::json($this->repo->find($id), 201);
    }

    /** PUT /api/stiri/{id} — înlocuiește complet știrea */
    public function update(string $id): void
    {
        $stire = $this->findOr404($id);

        [$clean, $errors] = $this->validate(Request::json());
        if ($errors !== []) {
            Response::error('Date invalide', 422, $errors);
        }

        $this->repo->update($stire['id'], $clean);
        Response::json($this->repo->find($stire['id']));
    }

    /** DELETE /api/stiri/{id} */
    public function destroy(string $id): void
    {
        $stire = $this->findOr404($id);
        $this->repo->delete($stire['id']);

        http_response_code(204);
        exit;
    }

    // ---------- ajutătoare ----------

    private function findOr404(string $id): array
    {
        if (!ctype_digit($id)) {
            Response::error('Id invalid: trebuie să fie un număr întreg', 400);
        }
        $stire = $this->repo->find((int) $id);
        if ($stire === null) {
            Response::error('Știrea nu a fost găsită', 404);
        }
        return $stire;
    }

    private static function text(array $d, string $key): string
    {
        $value = $d[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    /** @return array{0: array<string,mixed>, 1: array<string,string>} [date curățate, erori] */
    private function validate(array $d): array
    {
        $errors = [];

        $titlu   = self::text($d, 'titlu');
        $rezumat = self::text($d, 'rezumat');
        $categ   = self::text($d, 'categorie');
        $autor   = self::text($d, 'autor');
        $data    = self::text($d, 'data');

        $len = static fn(string $s): int => mb_strlen($s);

        if ($len($titlu) < 3 || $len($titlu) > 200) {
            $errors['titlu'] = 'Titlul trebuie să aibă între 3 și 200 de caractere';
        }
        if ($len($rezumat) < 10 || $len($rezumat) > 1000) {
            $errors['rezumat'] = 'Rezumatul trebuie să aibă între 10 și 1000 de caractere';
        }
        if (!in_array($categ, $this->repo->slugs(), true)) {
            $errors['categorie'] = 'Valori permise: ' . implode(', ', $this->repo->slugs());
        }
        if ($len($autor) < 2 || $len($autor) > 100) {
            $errors['autor'] = 'Autorul trebuie să aibă între 2 și 100 de caractere';
        }

        if ($data === '') {
            $data = date('Y-m-d');
        } else {
            $dt = preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $data)
                ? DateTime::createFromFormat('Y-m-d', $data) : false;
            if ($dt === false || $dt->format('Y-m-d') !== $data) {
                $errors['data'] = 'Data trebuie să fie în formatul AAAA-LL-ZZ';
            }
        }

        $minute = $d['minuteCitire'] ?? null;
        if (is_string($minute) && ctype_digit($minute)) {
            $minute = (int) $minute;
        }
        if (!is_int($minute) || $minute < 1 || $minute > 120) {
            $errors['minuteCitire'] = 'minuteCitire trebuie să fie un număr întreg între 1 și 120';
            $minute = 0;
        }

        return [[
            'titlu'        => $titlu,
            'rezumat'      => $rezumat,
            'categorie'    => $categ,
            'autor'        => $autor,
            'data'         => $data,
            'minuteCitire' => $minute,
        ], $errors];
    }
}
