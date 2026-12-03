<?php

namespace Tests\Unit;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProspectoController;
use App\Http\Controllers\SolicitudesController;
use PHPUnit\Framework\TestCase;

class CrmNexxusUnitTest extends TestCase
{
    public function test_controladores_principales_del_crm_existen(): void
    {
        $this->assertTrue(class_exists(AuthController::class));
        $this->assertTrue(class_exists(ProspectoController::class));
        $this->assertTrue(class_exists(SolicitudesController::class));
    }

    public function test_validacion_de_correo_para_prospectos(): void
    {
        $correoValido = 'prospecto@utchetumal.edu.mx';
        $correoInvalido = 'correo-sin-arroba';

        $this->assertNotFalse(filter_var($correoValido, FILTER_VALIDATE_EMAIL));
        $this->assertFalse(filter_var($correoInvalido, FILTER_VALIDATE_EMAIL));
    }

    public function test_entorno_de_pruebas_aislado_en_memoria(): void
    {
        $this->assertEquals('testing', getenv('APP_ENV'));
        $this->assertEquals('sqlite', getenv('DB_CONNECTION'));
        $this->assertEquals(':memory:', getenv('DB_DATABASE'));
    }
}