<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Cage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = Animal::with('cage')->paginate(12);
        return view('animals.index', compact('animals'));
    }

    // Изменённый метод create — теперь принимает query param cage_id
    public function create(Request $request)
    {
        $cageId = $request->query('cage_id'); // например: /animals/create?cage_id=1
        $cages = Cage::withCount('animals')->get();

        return view('animals.create', compact('cages', 'cageId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'species' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:255',
            'description' => 'nullable|string',
            'cage_id' => 'nullable|exists:cages,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        if (!empty($data['cage_id'])) {
            $cage = Cage::find($data['cage_id']);
            $occupied = $cage->animals()->count();
            if ($occupied >= $cage->capacity) {
                return back()->withErrors(['cage_id' => 'В выбранной клетке нет свободных мест'])->withInput();
            }
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('animals', 'public');
            $data['photo'] = $path;
        }

        Animal::create($data);
        return redirect()->route('cages.index')->with('success', 'Животное добавлено');
    }

    public function show(Animal $animal)
    {
        $animal->load('cage');
        return view('animals.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $cages = Cage::withCount('animals')->get();
        return view('animals.edit', compact('animal', 'cages'));
    }

    public function update(Request $request, Animal $animal)
    {
        $data = $request->validate([
            'species' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:255',
            'description' => 'nullable|string',
            'cage_id' => 'nullable|exists:cages,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        if (!empty($data['cage_id'])) {
            $cage = Cage::find($data['cage_id']);
            if ($animal->cage_id != $cage->id) {
                $occupied = $cage->animals()->count();
                if ($occupied >= $cage->capacity) {
                    return back()->withErrors(['cage_id' => 'В выбранной клетке нет свободных мест'])->withInput();
                }
            }
        }

        if ($request->hasFile('photo')) {
            if ($animal->photo) {
                Storage::disk('public')->delete($animal->photo);
            }
            $path = $request->file('photo')->store('animals', 'public');
            $data['photo'] = $path;
        }

        $animal->update($data);
        return redirect()->route('animals.show', $animal)->with('success', 'Информация о животном обновлена');
    }

    public function destroy(Animal $animal)
    {
        if ($animal->photo) {
            Storage::disk('public')->delete($animal->photo);
        }
        $animal->delete();
        return redirect()->route('cages.index')->with('success', 'Животное удалено');
    }
}
