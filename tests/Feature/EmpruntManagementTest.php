<?php

namespace Tests\Feature;

use App\Models\Emprunt;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmpruntManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_emprunt_and_stock_decreases(): void
    {
        $user = User::factory()->create();
        $materiel = Materiel::factory()->create([
            'etat' => 'disponible',
            'quantite_disponible' => 3,
        ]);

        $response = $this->actingAs($user)->post('/emprunts', [
            'materiel_id' => $materiel->id,
            'date_prevue_retour' => now()->addDays(7)->toDateString(),
        ]);

        $response->assertRedirect('/emprunts');
        $this->assertDatabaseHas('emprunts', [
            'user_id' => $user->id,
            'materiel_id' => $materiel->id,
            'statut' => 'en_cours',
        ]);
        $this->assertEquals(2, $materiel->fresh()->quantite_disponible);
    }

    public function test_cannot_borrow_materiel_out_of_stock(): void
    {
        $user = User::factory()->create();
        $materiel = Materiel::factory()->create([
            'etat' => 'disponible',
            'quantite_disponible' => 0,
        ]);

        $response = $this->actingAs($user)->post('/emprunts', [
            'materiel_id' => $materiel->id,
            'date_prevue_retour' => now()->addDays(7)->toDateString(),
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('emprunts', ['materiel_id' => $materiel->id]);
    }

    public function test_cannot_borrow_materiel_in_maintenance(): void
    {
        $user = User::factory()->create();
        $materiel = Materiel::factory()->create([
            'etat' => 'maintenance',
            'quantite_disponible' => 5,
        ]);

        $response = $this->actingAs($user)->post('/emprunts', [
            'materiel_id' => $materiel->id,
            'date_prevue_retour' => now()->addDays(7)->toDateString(),
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('emprunts', ['materiel_id' => $materiel->id]);
    }

    public function test_user_can_return_materiel_and_stock_increases(): void
    {
        $user = User::factory()->create();
        $materiel = Materiel::factory()->create(['quantite_disponible' => 2]);
        $emprunt = Emprunt::factory()->enCours()->create([
            'user_id' => $user->id,
            'materiel_id' => $materiel->id,
        ]);

        $response = $this->actingAs($user)->patch("/emprunts/{$emprunt->id}/retour");

        $response->assertRedirect('/emprunts');
        $this->assertDatabaseHas('emprunts', [
            'id' => $emprunt->id,
            'statut' => 'retourne',
        ]);
        $this->assertEquals(3, $materiel->fresh()->quantite_disponible);
    }

    public function test_cannot_return_already_returned_emprunt(): void
    {
        $user = User::factory()->create();
        $materiel = Materiel::factory()->create(['quantite_disponible' => 2]);
        $emprunt = Emprunt::factory()->retourne()->create([
            'user_id' => $user->id,
            'materiel_id' => $materiel->id,
        ]);

        $response = $this->actingAs($user)->patch("/emprunts/{$emprunt->id}/retour");

        $response->assertSessionHas('error');
        // Le stock ne doit pas avoir bougé
        $this->assertEquals(2, $materiel->fresh()->quantite_disponible);
    }
}