<?php

namespace App\Http\Controllers;

use App\Models\Cage;
use Illuminate\Http\Request;

class CageController extends Controller
{
    // просмотр всех клеток (главная страница)
    public function index()
    {
        $cages = Cage::withCount('animals')->with('animals')->get();
        $totalAnimals = \App\Models\Animal::count();
        return view('cages.index', compact('cages', 'totalAnimals'));
    }

    public function create()
    {
        return view('cages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        Cage::create($data);

        return redirect()->route('cages.index')->with('success', 'Клетка создана');
    }

    public function show(Cage $cage)
    {
        $cage->load('animals');
        return view('cages.show', compact('cage'));
    }

    public function edit(Cage $cage)
    {
        return view('cages.edit', compact('cage'));
    }

    public function update(Request $request, Cage $cage)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        $currentAnimals = $cage->animals()->count();
        if ($data['capacity'] < $currentAnimals) {
            return back()->withErrors(['capacity' => "Новая вместимость не может быть меньше текущего количества животных ($currentAnimals)"]);
        }

        $cage->update($data);
        return redirect()->route('cages.show', $cage)->with('success', 'Клетка обновлена');
    }

    public function destroy(Cage $cage)
    {
        $count = $cage->animals()->count();
        if ($count > 0) {
            return redirect()->route('cages.show', $cage)->withErrors(['delete' => 'Нельзя удалить клетку, пока в ней есть животные. Переселите их.']);
        }

        $cage->delete();
        return redirect()->route('cages.index')->with('success', 'Клетка удалена');
    }
}
