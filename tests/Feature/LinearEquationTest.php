<?php

namespace Tests\Feature;

use Tests\TestCase;

class LinearEquationTest extends TestCase
{
    /** @test */
    public function arithmetic_operations_return_expected_results()
    {
        $response = $this->post('/ptbn1', [
            'a' => 3,
            'b' => 5,
            'action' => 'calculate',
            'operation' => 'add',
        ]);

        $response->assertStatus(200);
        $response->assertSeeText('Kết quả: 3 + 5 = 8.00');
        // the add radio should remain checked in the returned HTML
        $response->assertSee('id="op_add" value="add" checked', false);

        // subtract
        $response = $this->post('/ptbn1', [
            'a' => 10,
            'b' => 4,
            'action' => 'calculate',
            'operation' => 'subtract',
        ]);
        $response->assertSeeText('Kết quả: 10 - 4 = 6.00');
        $response->assertSee('id="op_subtract" value="subtract" checked', false);
    }

    /** @test */
    public function validation_requires_numeric_inputs()
    {
        $response = $this->post('/ptbn1', [
            'a' => 'foo',
            'b' => 'bar',
            'action' => 'solve',
        ]);

        $response->assertSessionHasErrors(['a', 'b']);
    }

    /** @test */
    public function calculate_requires_an_operation()
    {
        $response = $this->post('/ptbn1', [
            'a' => 1,
            'b' => 2,
            'action' => 'calculate',
        ]);

        $response->assertSessionHasErrors(['operation']);
    }

    public function it_notes_when_both_coefficients_are_odd()
    {
        $response = $this->post('/ptbn1', [
            'a' => 3,
            'b' => 5,
            'action' => 'calculate',
            'operation' => 'add',
        ]);

        $response->assertSeeText('Kết quả: 3 + 5 = 8.00 (cả hai là số lẻ)');
    }

    /** @test */
    public function solve_outputs_formatted_solution()
    {
        $response = $this->post('/ptbn1', [
            'a' => 2,
            'b' => 1,
            'action' => 'solve',
        ]);

        // x = -1/2 = -0.50
        $response->assertSeeText('Nghiệm: x = -0.50');
    }

    /** @test */
    public function reset_button_is_present_on_form()
    {
        $response = $this->get('/ptbn1');
        // the HTML button used to clear the form is now a plain button that
        // navigates back to the GET endpoint; this guarantees the form fields
        // are emptied because the page reloads without old input values.
        $response->assertSee('type="button"');
        $response->assertSee('id="resetBtn"');
        $response->assertSee('onclick="window.location');
    }
}
