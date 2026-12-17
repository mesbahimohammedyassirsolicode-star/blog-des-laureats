<?php

namespace Tests\Feature;

use Tests\TestCase;

class SumTest extends TestCase
{
    public function test_it_displays_the_sum_of_two_numbers(): void
    {
        $this->get('/somme/3/5')
            ->assertOk()
            ->assertSeeText('3 + 5 = 8');
    }

    public function test_calculator_form_only_shows_the_sum_operation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSeeText('Multiply')
            ->assertDontSeeText('Subtract')
            ->assertDontSee('name="operation"');
    }

    public function test_calculator_form_adds_two_numbers_without_an_operation_choice(): void
    {
        $this->withSession(['_token' => 'test-token'])
            ->withHeader('X-CSRF-TOKEN', 'test-token')
            ->post('/calculate', [
                'first_number' => 3,
                'second_number' => 5,
            ])
            ->assertOk()
            ->assertSeeText('3 + 5 = 8');
    }
}
