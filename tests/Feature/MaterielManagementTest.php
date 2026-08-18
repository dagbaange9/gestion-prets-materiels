<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterielManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_materiel(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post('/materiels', [
            'category_id' => $category->id,
            'nom' => 'Ordinateur portable',
            'description' => 'Un laptop',
            'numero_serie' => 'SN-TEST-001',
            'quantite_disponible' => 5,
            'etat' => 'disponible',
        ]);

        $response->assertRedirect('/materiels');
        $this->assertDatabaseHas('materiels', ['numero_serie' => 'SN-TEST-001']);
    }

    public function test_employe_cannot_create_materiel(): void
    {
        $employe = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($employe)->post('/materiels', [
            'category_id' => $category->id,
            'nom' => 'Ordinateur portable',
            'numero_serie' => 'SN-TEST-002',
            'quantite_disponible' => 5,
            'etat' => 'disponible',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('materiels', ['numero_serie' => 'SN-TEST-002']);
    }

    public function test_admin_can_update_materiel(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $materiel = Materiel::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($admin)->put("/materiels/{$materiel->id}", [
            'category_id' => $category->id,
            'nom' => 'Nom modifié',
            'numero_serie' => $materiel->numero_serie,
            'quantite_disponible' => 10,
            'etat' => 'maintenance',
        ]);

        $response->assertRedirect('/materiels');
        $this->assertDatabaseHas('materiels', [
            'id' => $materiel->id,
            'nom' => 'Nom modifié',
            'etat' => 'maintenance',
        ]);
    }

    public function test_admin_can_delete_materiel_without_active_loan(): void
    {
        $admin = User::factory()->admin()->create();
        $materiel = Materiel::factory()->create();

        $response = $this->actingAs($admin)->delete("/materiels/{$materiel->id}");

        $response->assertRedirect('/materiels');
        $this->assertDatabaseMissing('materiels', ['id' => $materiel->id]);
    }
}