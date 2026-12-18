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
        $this->assertSame(1, Administrador::where('Usuari', 'profeschupiguaisJS26')->count());
        $this->assertEqualsCanonicalizing(
            ['RROWRIS', 'Iker Cebrián Álvarez', 'Àlex Jiménez Sánchez'],
            Escanejador::pluck('Nom')->all(),
        );
        $this->assertSame(0, Escanejador::whereNull('QR_Personal')->count());
        $this->assertSame(357, Alumne::count());
        $this->assertSame(61, Esdeveniment::count());
        $this->assertSame(682, Matriculacio::count());
        $this->assertSame(0, Esdeveniment::whereDoesntHave('matriculacions')->count());

        $entrada = Esdeveniment::where('Nom', 'Entrada')->first();
        $this->assertNotNull($entrada);
        $this->assertSame(357, $entrada->matriculacions()->count());
        $this->assertSame(0, $entrada->matriculacions()->whereNotIn('Tipus_Persona', ['alumne', 'convidat'])->count());
    }

    public function test_seeded_admin_can_authenticate_and_rrowris_can_switch_to_escanejador_and_back(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login.post'), [
            'identificador' => 'RROWRIS',
            'password' => '38891527Elephante',
        ]);

        $response->assertRedirect(route('admin.menu'));
        $this->assertSame('admin', session('rol'));

        $switch = $this->post(route('admin.canviar_a_escanejador'));
        $switch->assertRedirect(route('escanejador.inici'));
        $this->assertSame('escanejador', session('rol'));
        $this->assertTrue((bool) session('es_rrowris'));

        $back = $this->post(route('escanejador.tornar_admin'));
        $back->assertRedirect(route('admin.menu'));
        $this->assertSame('admin', session('rol'));
        $this->assertNull(session('es_rrowris'));
    }

    public function test_seeded_profeschupiguais_logs_in_as_escanejador_by_default_and_can_switch_to_admin_and_back(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login.post'), [
            'identificador' => 'profeschupiguaisJS26',
            'password' => 'eventAssistenciaCONTROL',
        ]);

        $response->assertRedirect(route('escanejador.inici'));
        $this->assertSame('escanejador', session('rol'));
        $this->assertTrue((bool) session('pot_tornar_admin'));
        $this->assertFalse((bool) session('es_rrowris'));

        $this->get(route('escanejador.inici'))
            ->assertOk()
            ->assertSee('Passar a administració');

        $toAdmin = $this->post(route('escanejador.tornar_admin'));
        $toAdmin->assertRedirect(route('admin.menu'));
        $this->assertSame('admin', session('rol'));
        $this->assertNull(session('pot_tornar_admin'));

        $this->get(route('admin.menu'))
            ->assertOk()
            ->assertSee('Passar a escanejador');

        $backToScanner = $this->post(route('admin.canviar_a_escanejador'));
        $backToScanner->assertRedirect(route('escanejador.inici'));
        $this->assertSame('escanejador', session('rol'));
        $this->assertTrue((bool) session('pot_tornar_admin'));
    }
}
