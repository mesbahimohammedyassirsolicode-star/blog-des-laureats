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
}
