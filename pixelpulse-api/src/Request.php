<?php
declare(strict_types=1);

namespace App;

final class Request
{
    /** Citește corpul cererii ca JSON; răspunde 400 dacă nu este un obiect JSON valid. */
    public static function json(): array
    {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw === false ? '' : $raw);

        if (!is_object($data)) {
            Response::error('Corpul cererii trebuie să fie un obiect JSON valid', 400);
        }
        return (array) $data;
    }
}
