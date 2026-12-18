<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Alumne;
use App\Models\Escanejador;
use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EventPassNewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): Administrador
    {
        $admin = Administrador::create([
            'Usuari' => 'admin_test',
            'Contrasenya' => Hash::make('secret123'),
        ]);

        $this->withSession([
            'rol' => 'admin',
            'usuari_id' => $admin->id,
            'usuari_nom' => $admin->Usuari,
            'admin_id' => $admin->id,
        ]);

        return $admin;
    }

    public function test_afegir_button_enrolls_and_validates_while_matricular_only_enrolls(): void
    {
        $this->actingAsAdmin();
        Escanejador::create(['Nom' => 'RROWRIS', 'Contrasenya' => Hash::make('secret')]);

        $acte = Esdeveniment::create([
            'Nom' => 'Acte Test',
            'Descripcio' => 'Descripció',
            'Ubicacio' => 'Aula 1',
            'Data' => '2026-12-18',
            'Hora_Inici' => '15:00:00',
            'Hora_Finalitzacio' => '17:00:00',
            'Puntuacio' => 1,
            'Estat' => true,
        ]);

        $alumneAfegit = Alumne::create([
            'DNI_NIE' => '11111111A',
            'Nom' => 'Anna',
            'Cognom' => 'Soler',
            'Correu' => 'anna@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'DAW 2G1',
        ]);

        $alumneMatriculat = Alumne::create([
            'DNI_NIE' => '22222222B',
            'Nom' => 'Biel',
            'Cognom' => 'Martí',
            'Correu' => 'biel@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'DAW 2G1',
        ]);

        $this->post(route('admin.consultar_assistents.store'), [
            'esdeveniment_id' => $acte->id,
            'persona_id' => $alumneAfegit->DNI_NIE,
            'accio' => 'afegir',
        ])->assertRedirect();

        $this->assertDatabaseHas('matriculacio', [
            'persona_id' => $alumneAfegit->DNI_NIE,
            'esdeveniment_id' => $acte->id,
            'Validacio_correcta' => true,
            'Retard' => false,
        ]);
        $this->assertSame(1, $alumneAfegit->fresh()->Puntuacio);

        $this->post(route('admin.consultar_assistents.store'), [
            'esdeveniment_id' => $acte->id,
            'persona_id' => $alumneMatriculat->DNI_NIE,
            'accio' => 'matricular',
        ])->assertRedirect();

        $this->assertDatabaseHas('matriculacio', [
            'persona_id' => $alumneMatriculat->DNI_NIE,
            'esdeveniment_id' => $acte->id,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);
        $this->assertSame(0, $alumneMatriculat->fresh()->Puntuacio);
    }

    public function test_admin_can_validate_attendance_after_event_finished_and_rejects_duplicate(): void
    {
        $this->actingAsAdmin();
        $escanejador = Escanejador::create(['Nom' => 'RROWRIS', 'Contrasenya' => Hash::make('secret')]);

        $acteAcabat = Esdeveniment::create([
            'Nom' => 'Acte Acabat',
            'Descripcio' => 'Descripció',
            'Ubicacio' => 'Gimnàs',
            'Data' => '2026-12-10',
            'Hora_Inici' => '09:00:00',
            'Hora_Finalitzacio' => '11:00:00',
            'Puntuacio' => 1,
            'Estat' => false,
        ]);

        $alumne = Alumne::create([
            'DNI_NIE' => '33333333C',
            'Nom' => 'Clara',
            'Cognom' => 'Roca',
            'Correu' => 'clara@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'SMX 2G3',
        ]);

        $matriculacio = Matriculacio::create([
            'persona_id' => $alumne->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $acteAcabat->id,
            'escanejador_id' => $escanejador->id,
            'Punt_de_control' => 'Inscripció',
            'Data' => $acteAcabat->Data,
            'Hora' => null,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);

        $this->post(route('admin.consultar_assistents.validar', $matriculacio), [
            'retard' => '1',
        ])->assertRedirect(route('admin.consultar_assistents', [
            'esdeveniment_id' => $acteAcabat->id,
            'persona_id' => $alumne->DNI_NIE,
        ]));

        $this->assertDatabaseHas('matriculacio', [
            'id' => $matriculacio->id,
            'Validacio_correcta' => true,
            'Retard' => true,
        ]);
        $this->assertSame(1, $alumne->fresh()->Puntuacio);

        $this->post(route('admin.consultar_assistents.validar', $matriculacio), [
            'retard' => '0',
        ])->assertSessionHasErrors('validacio');

        $this->assertSame(1, $alumne->fresh()->Puntuacio);
    }

    public function test_alumne_qr_lookup_redirects_to_student_profile_and_rejects_privileged_or_unknown_qr(): void
    {
        $this->actingAsAdmin();
        $escanejador = Escanejador::create(['Nom' => 'RROWRIS', 'Contrasenya' => Hash::make('secret')]);

        $alumne = Alumne::create([
            'DNI_NIE' => '44444444D',
            'Nom' => 'David',
            'Cognom' => 'Vila',
            'Correu' => 'david@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 2,
            'GrupClasse' => 'ASX 2G1',
        ]);

        $this->post(route('admin.alumne.cercar_qr'), ['codi_qr' => $alumne->QR_Personal])
            ->assertRedirect(route('alumne.show', $alumne));

        $this->post(route('admin.alumne.cercar_qr'), ['codi_qr' => $alumne->DNI_NIE])
            ->assertRedirect(route('alumne.show', $alumne));

        $this->get(route('alumne.show', $alumne))
            ->assertOk()
            ->assertSee('David Vila')
            ->assertSee('44444444D')
            ->assertSee('ASX 2G1');

        $this->post(route('admin.alumne.cercar_qr'), ['codi_qr' => $escanejador->QR_Personal])
            ->assertRedirect(route('alumne.index'))
            ->assertSessionHasErrors('codi_qr');

        $this->post(route('admin.alumne.cercar_qr'), ['codi_qr' => 'NO_EXISTEIX'])
            ->assertRedirect(route('alumne.index'))
            ->assertSessionHasErrors('codi_qr');
    }

    public function test_rrowris_retard_scan_marks_retard_while_regular_escanejador_cannot(): void
    {
        $rrowris = Escanejador::create(['Nom' => 'RROWRIS', 'Contrasenya' => Hash::make('secret')]);
        $altre = Escanejador::create(['Nom' => 'Control Porta', 'Contrasenya' => Hash::make('secret')]);

        $acte = Esdeveniment::create([
            'Nom' => 'Acte Actiu',
            'Descripcio' => 'Descripció',
            'Ubicacio' => 'Tecno',
            'Data' => '2026-12-18',
            'Hora_Inici' => '15:00:00',
            'Hora_Finalitzacio' => '18:00:00',
            'Puntuacio' => 1,
            'Estat' => true,
        ]);

        $alumne1 = Alumne::create([
            'DNI_NIE' => '55555555E',
            'Nom' => 'Eva',
            'Cognom' => 'Puig',
            'Correu' => 'eva@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'AFI 2A',
        ]);

        $alumne2 = Alumne::create([
            'DNI_NIE' => '66666666F',
            'Nom' => 'Ferran',
            'Cognom' => 'Pons',
            'Correu' => 'ferran@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'AFI 2A',
        ]);

        $m1 = Matriculacio::create([
            'persona_id' => $alumne1->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $acte->id,
            'escanejador_id' => $rrowris->id,
            'Punt_de_control' => 'Inscripció',
            'Data' => $acte->Data,
            'Hora' => null,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);

        $m2 = Matriculacio::create([
            'persona_id' => $alumne2->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $acte->id,
            'escanejador_id' => $rrowris->id,
            'Punt_de_control' => 'Inscripció',
            'Data' => $acte->Data,
            'Hora' => null,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);

        $this->withSession([
            'rol' => 'escanejador',
            'usuari_id' => $rrowris->id,
            'usuari_nom' => 'RROWRIS',
            'es_rrowris' => true,
        ])->post(route('escanejador.validar'), [
            'esdeveniment_id' => $acte->id,
            'codi_qr' => $alumne1->QR_Personal,
            'retard' => '1',
        ])->assertRedirect(route('escanejador.inici', ['esdeveniment_id' => $acte->id]));

        $this->assertDatabaseHas('matriculacio', [
            'id' => $m1->id,
            'Validacio_correcta' => true,
            'Retard' => true,
        ]);

        $this->withSession([
            'rol' => 'escanejador',
            'usuari_id' => $altre->id,
            'usuari_nom' => $altre->Nom,
            'es_rrowris' => false,
        ])->post(route('escanejador.validar'), [
            'esdeveniment_id' => $acte->id,
            'codi_qr' => $alumne2->QR_Personal,
            'retard' => '1',
        ])->assertRedirect(route('escanejador.inici', ['esdeveniment_id' => $acte->id]));

        $this->assertDatabaseHas('matriculacio', [
            'id' => $m2->id,
            'Validacio_correcta' => true,
            'Retard' => false,
        ]);
    }

    public function test_csv_export_includes_retard_and_supports_class_and_total_exports(): void
    {
        $this->actingAsAdmin();
        $escanejador = Escanejador::create(['Nom' => 'RROWRIS', 'Contrasenya' => Hash::make('secret')]);

        $acte = Esdeveniment::create([
            'Nom' => 'Jornada Final',
            'Descripcio' => 'Descripció',
            'Ubicacio' => 'Gimnàs',
            'Data' => '2026-12-18',
            'Hora_Inici' => '15:00:00',
            'Hora_Finalitzacio' => '18:00:00',
            'Puntuacio' => 1,
            'Estat' => false,
        ]);

        $alumneA = Alumne::create([
            'DNI_NIE' => '77777777G',
            'Nom' => 'Gemma',
            'Cognom' => 'Prat',
            'Correu' => 'gemma@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 1,
            'GrupClasse' => 'DAW 2G1',
        ]);

        $alumneB = Alumne::create([
            'DNI_NIE' => '88888888H',
            'Nom' => 'Hug',
            'Cognom' => 'Serra',
            'Correu' => 'hug@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'ACM 2A',
        ]);

        Matriculacio::create([
            'persona_id' => $alumneA->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $acte->id,
            'escanejador_id' => $escanejador->id,
            'Punt_de_control' => 'RROWRIS',
            'Data' => '2026-12-18',
            'Hora' => '15:25:00',
            'Validacio_correcta' => true,
            'Retard' => true,
        ]);

        $totalResponse = $this->get(route('admin.exportar.assistencia'));
        $totalResponse->assertOk();
        $totalCsv = $totalResponse->streamedContent();
        $this->assertStringContainsString('Estat_Assistencia;Retard;', $totalCsv);
        $this->assertStringContainsString('"Presentat (Retard)";Sí;', $totalCsv);
        $this->assertStringContainsString('77777777G', $totalCsv);
        $this->assertStringContainsString('88888888H', $totalCsv);

        $classeResponse = $this->get(route('admin.exportar.assistencia', ['classe' => 'DAW 2G1']));
        $classeResponse->assertOk();
        $classeCsv = $classeResponse->streamedContent();
        $this->assertStringContainsString('77777777G', $classeCsv);
        $this->assertStringNotContainsString('88888888H', $classeCsv);
    }

    public function test_regular_escanejador_and_regular_admin_cannot_use_dual_mode_switch(): void
    {
        $escanejador = Escanejador::create(['Nom' => 'Control Porta', 'Contrasenya' => Hash::make('secret')]);

        $this->withSession([
            'rol' => 'escanejador',
            'usuari_id' => $escanejador->id,
            'usuari_nom' => $escanejador->Nom,
        ]);

        $this->get(route('escanejador.inici'))
            ->assertOk()
            ->assertSee('cercador-actes')
            ->assertDontSee('Passar a administració');

        $this->post(route('escanejador.tornar_admin'))->assertForbidden();

        $regularAdmin = $this->actingAsAdmin();
        $this->get(route('admin.menu'))
            ->assertOk()
            ->assertDontSee('Passar a escanejador');

        $this->post(route('admin.canviar_a_escanejador'))->assertForbidden();
        $this->assertSame($regularAdmin->id, session('admin_id'));
    }

    public function test_rrowris_owner_cannot_be_modified_or_deleted(): void
    {
        $rrowris = Administrador::create([
            'Usuari' => 'RROWRIS',
            'Contrasenya' => Hash::make('38891527Elephante'),
        ]);

        $otherAdmin = Administrador::create([
            'Usuari' => 'altre_admin',
            'Contrasenya' => Hash::make('secret123'),
        ]);

        $this->withSession([
            'rol' => 'admin',
            'usuari_id' => $rrowris->id,
            'usuari_nom' => 'RROWRIS',
            'admin_id' => $rrowris->id,
        ]);

        $this->get(route('admin.configuracio'))
            ->assertOk()
            ->assertSee('Propietari')
            ->assertDontSee('Canviar la contrasenya');

        $this->put(route('admin.configuracio.contrasenya'), [
            'administrador_id' => $rrowris->id,
            'contrasenya_actual' => '38891527Elephante',
            'nova_contrasenya' => 'newpass123',
            'nova_contrasenya_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('administrador_id');

        $this->put(route('administrador.update', $rrowris), ['Usuari' => 'Hacked'])
            ->assertForbidden();

        $this->delete(route('administrador.destroy', $rrowris))
            ->assertForbidden();

        $this->assertFalse($rrowris->update(['Usuari' => 'Canviat']));
        $this->assertFalse((bool) $rrowris->delete());

        $this->withSession([
            'rol' => 'admin',
            'usuari_id' => $otherAdmin->id,
            'usuari_nom' => $otherAdmin->Usuari,
            'admin_id' => $otherAdmin->id,
        ]);

        $this->get(route('admin.configuracio', ['admin_id' => $rrowris->id]))
            ->assertOk()
            ->assertSee('altre_admin');
        $this->assertSame($otherAdmin->id, session('admin_id'));

        $freshRrowris = Administrador::find($rrowris->id);
        $this->assertNotNull($freshRrowris);
        $this->assertSame('RROWRIS', $freshRrowris->Usuari);
        $this->assertTrue(Hash::check('38891527Elephante', $freshRrowris->Contrasenya));
    }

    public function test_quick_student_validation_prioritizes_activity_over_entrada_and_shared_account_can_validate_multiple_events(): void
    {
        $profe = Escanejador::create(['Nom' => 'profeschupiguaisJS26', 'Contrasenya' => Hash::make('secret')]);

        $entrada = Esdeveniment::create([
            'Nom' => 'Entrada',
            'Descripcio' => 'Entrada general',
            'Ubicacio' => 'Entrada',
            'Data' => '2026-12-18',
            'Hora_Inici' => '15:00:00',
            'Hora_Finalitzacio' => '18:00:00',
            'Puntuacio' => 1,
            'Estat' => true,
        ]);

        $def1 = Esdeveniment::create([
            'Nom' => 'DEF 1 (A17)',
            'Descripcio' => 'DEF 1 (A17)',
            'Ubicacio' => 'A17',
            'Data' => '2026-12-18',
            'Hora_Inici' => '15:00:00',
            'Hora_Finalitzacio' => '18:00:00',
            'Puntuacio' => 1,
            'Estat' => true,
        ]);

        $alumne = Alumne::create([
            'DNI_NIE' => '39482903E',
            'Nom' => 'Luay',
            'Cognom' => 'Mokhchan Leharrak',
            'Correu' => 'luay@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 0,
            'GrupClasse' => 'SMX 2G3',
        ]);

        $mEntrada = Matriculacio::create([
            'persona_id' => $alumne->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $entrada->id,
            'escanejador_id' => $profe->id,
            'Punt_de_control' => 'Inscripció',
            'Data' => '2026-12-18',
            'Hora' => null,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);

        $mDef = Matriculacio::create([
            'persona_id' => $alumne->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $def1->id,
            'escanejador_id' => $profe->id,
            'Punt_de_control' => 'Inscripció',
            'Data' => '2026-12-18',
            'Hora' => null,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);

        $this->withSession([
            'rol' => 'escanejador',
            'usuari_id' => $profe->id,
            'usuari_nom' => 'profeschupiguaisJS26',
            'pot_tornar_admin' => true,
            'es_rrowris' => false,
        ]);

        $this->followingRedirects()
            ->post(route('escanejador.buscar_alumne'), ['codi_qr' => $alumne->QR_Personal])
            ->assertOk()
            ->assertSee('Validar accés a')
            ->assertSee('Luay Mokhchan Leharrak')
            ->assertSeeInOrder(['DEF 1 (A17)', 'Entrada']);

        $this->post(route('escanejador.validar'), [
            'codi_qr' => $alumne->QR_Personal,
            'esdeveniment_id' => $def1->id,
            'tornar_inici' => '1',
        ])->assertRedirect(route('escanejador.inici'));

        $this->assertDatabaseHas('matriculacio', [
            'id' => $mDef->id,
            'Validacio_correcta' => true,
        ]);
        $this->assertSame(1, $alumne->fresh()->Puntuacio);

        // Shared account can still validate the same student for Entrada, but not duplicate DEF 1
        $this->post(route('escanejador.validar'), [
            'codi_qr' => $alumne->QR_Personal,
            'esdeveniment_id' => $entrada->id,
            'tornar_inici' => '1',
        ])->assertRedirect(route('escanejador.inici'));

        $this->assertDatabaseHas('matriculacio', [
            'id' => $mEntrada->id,
            'Validacio_correcta' => true,
        ]);
        $this->assertSame(2, $alumne->fresh()->Puntuacio);

        $this->post(route('escanejador.validar'), [
            'codi_qr' => $alumne->QR_Personal,
            'esdeveniment_id' => $def1->id,
            'tornar_inici' => '1',
        ])->assertSessionHas('resultat_qr.titol', 'Ja validat');

        $this->assertSame(2, $alumne->fresh()->Puntuacio);
    }

    public function test_admin_can_search_and_modify_student_score(): void
    {
        $this->actingAsAdmin();

        $alumne = Alumne::create([
            'DNI_NIE' => '99998888Z',
            'Nom' => 'Nora',
            'Cognom' => 'Soler',
            'Correu' => 'nora@example.com',
            'Contrasenya' => Hash::make('pass'),
            'Invitacions_Disponibles' => 4,
            'Puntuacio' => 3,
            'GrupClasse' => 'DAW 2G1',
        ]);

        $this->get(route('admin.menu'))
            ->assertOk()
            ->assertSee('Modificar puntuació');

        $this->get(route('admin.modificar_puntuacio'))
            ->assertOk()
            ->assertSee('cercador-puntuacio')
            ->assertSee('Nora Soler');

        $this->put(route('admin.modificar_puntuacio.update', $alumne), [
            'Puntuacio' => 12,
        ])->assertRedirect(route('admin.modificar_puntuacio'));

        $this->assertSame(12, $alumne->fresh()->Puntuacio);

        $this->put(route('admin.modificar_puntuacio.update', $alumne), [
            'Puntuacio' => -5,
        ])->assertSessionHasErrors('Puntuacio');

        $this->assertSame(12, $alumne->fresh()->Puntuacio);
    }
}
