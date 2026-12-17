<?php

namespace App\Http\Controllers;

use App\Support\Calculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculatorController
{
    public function index(): View
    {
        return view('calculator');
    }

    public function sum(string $x, string $y, Calculator $calculator): View
    {
        $result = $calculator->add((float) $x, (float) $y);

        return view('sum', compact('x', 'y', 'result'));
    }

    public function calculate(Request $request, Calculator $calculator): View|RedirectResponse
    {
        $validated = $request->validate([
            'first_number' => ['required', 'numeric'],
            'second_number' => ['required', 'numeric'],
        ]);

        $firstNumber = (float) $validated['first_number'];
        $secondNumber = (float) $validated['second_number'];
        $result = $calculator->add($firstNumber, $secondNumber);

        return view('calculator', [
            'firstNumber' => $firstNumber,
            'secondNumber' => $secondNumber,
            'result' => $result,
        ]);
    }
}
