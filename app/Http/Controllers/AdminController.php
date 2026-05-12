<?php

namespace App\Http\Controllers;

use App\Models\Calculator;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $calculators = Calculator::all();

        return view('admin', compact('calculators'));
    }

    public function store(Request $request)
    {
        Calculator::create([
            'name' => $request->name,
            'rate' => $request->rate,
        ]);

        return redirect('/admin');
    }

    public function update(Request $request, $id)
    {
        $calculator = Calculator::findOrFail($id);

        $calculator->update([
            'name' => $request->name,
            'rate' => $request->rate,
        ]);

        return redirect('/admin');
    }

    public function destroy($id)
    {
        $calculator = Calculator::findOrFail($id);

        $calculator->delete();

        return redirect('/admin');
    }
}