<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Moneda;

use Log;

class MonedaController  extends BaseController
{

    public function index()
    {
        $this->responder(404, "respuesta de prueba");
    }
}
