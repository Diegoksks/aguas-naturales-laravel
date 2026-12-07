<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_opinion_is_counted_for_the_same_browser(): void
    {
        $this->get('/?lang=en')
            ->assertOk()
            ->assertSee('Why do you support the petition?')
            ->assertCookie('campaign_visitor');

        $browser = $this->withCookie('campaign_visitor', str_repeat('a', 48));
        $browser->post('/opinion?lang=en', ['opinion' => ' '])
            ->assertRedirect('/?lang=en')
            ->assertSessionHasErrors('opinion');
        $this->assertDatabaseCount('opinions', 0);

        $browser->post('/opinion?lang=en', ['opinion' => 'Protect the lake.'])->assertRedirect('/?lang=en');
        $browser->post('/opinion?lang=es', ['opinion' => 'Segundo envío'])->assertRedirect('/?lang=es');
        $browser->get('/?lang=en')->assertSee('Your opinion was recorded.')->assertViewHas('total', 1);
        $this->assertDatabaseHas('opinions', ['language' => 'en', 'body' => 'Protect the lake.']);
    }

    public function test_only_a_signed_in_user_can_open_the_panel(): void
    {
        $user = User::factory()->create();

        $this->get('/junta')->assertRedirect('/junta/acceso');
        $this->post('/junta/acceso', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
        $this->post('/junta/acceso', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/junta');
        $this->get('/junta')->assertOk()->assertSee('Últimas opiniones');
        $this->post('/junta/salir')->assertRedirect('/');
        $this->get('/junta')->assertRedirect('/junta/acceso');
    }
}
