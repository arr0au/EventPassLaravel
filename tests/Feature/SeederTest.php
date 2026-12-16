<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Alumne;
use App\Models\Escanejador;
use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_is_idempotent_and_populates_expected_records(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Administrador::where('Usuari', 'RROWRIS')->count());
        $this->assertSame(1, Escanejador::where('Nom', 'escanejador')->count());
        $this->assertSame(1, Escanejador::where('Nom', 'EscanejadorPorta')->count());
        $this->assertSame(29, Escanejador::count());
        $this->assertSame(0, Escanejador::whereNull('QR_Personal')->count());
        $this->assertSame(314, Alumne::count());
        $this->assertSame(38, Esdeveniment::count());
        $this->assertSame(265, Matriculacio::count());
        $this->assertSame(0, Esdeveniment::whereDoesntHave('matriculacions')->count());
    }

    public function test_seeded_admin_can_authenticate(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login.post'), [
            'identificador' => 'RROWRIS',
            'password' => '38891527Elephante',
        ]);

        $response->assertRedirect(route('admin.menu'));
        $this->assertSame('admin', session('rol'));
    }

    public function test_seeded_escanejador_can_authenticate(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login.post'), [
            'identificador' => 'escanejador',
            'password' => '1234',
        ]);

        $response->assertRedirect(route('escanejador.inici'));
        $this->assertSame('escanejador', session('rol'));
    }
}
