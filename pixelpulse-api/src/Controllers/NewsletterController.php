<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Request;
use App\Response;

final class NewsletterController
{
    /** POST /api/newsletter   corp: { "email": "adresa@exemplu.ro" } */
    public function subscribe(): void
    {
        $body  = Request::json();
        $email = isset($body['email']) && is_string($body['email']) ? strtolower(trim($body['email'])) : '';

        if ($email === '' || strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            Response::error('Date invalide', 422, ['email' => 'Introdu o adresă de e-mail validă']);
        }

        $insert = Database::connection()->prepare('INSERT INTO abonati (email) VALUES (:email)');
        try {
            $insert->execute([':email' => $email]);
        } catch (\PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }
            Response::error('Adresa este deja abonată', 409);
        }

        Response::json(['mesaj' => 'Te-ai abonat cu succes', 'email' => $email], 201);
    }
}
