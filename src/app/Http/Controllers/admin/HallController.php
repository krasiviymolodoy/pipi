<?php
// app/Http/Controllers/Admin/HallController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use Illuminate\Http\Request;

class HallController extends Controller
{
    public function index(Request $request)
    {
        $halls = Hall::withCount('sessions')->orderBy('name')->get();

        $editing = null;
        if ($request->query('edit')) {
            $editing = Hall::find($request->query('edit'));
        }

        return view('admin.halls', [
            'halls'   => $halls,
            'editing' => $editing,
        ]);
    }

    public function store(Request $request)
    {
        Hall::create($this->validateHall($request));

        return redirect()->route('admin.halls.index')->with('success', 'Зал создан.');
    }

    public function update(Request $request, Hall $hall)
    {
        $hall->update($this->validateHall($request));

        return redirect()->route('admin.halls.index')->with('success', 'Зал обновлён.');
    }

    public function destroy(Hall $hall)
    {
        if ($hall->sessions()->exists()) {
            return back()->withErrors(['hall' => 'Сначала удалите сеансы этого зала.']);
        }

        $hall->delete();

        return redirect()->route('admin.halls.index')->with('success', 'Зал удалён.');
    }

    private function validateHall(Request $request): array
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'rows' => ['required', 'integer', 'min:1', 'max:30'],
            'cols' => ['required', 'integer', 'min:1', 'max:40'],
        ], [
            'name.required' => 'Укажите название зала.',
            'rows.max'      => 'Максимум 30 рядов.',
            'cols.max'      => 'Максимум 40 мест в ряду.',
        ]);

        // Схема зала хранится в stat_chair — так исторически устроена таблица
        return [
            'name'       => $request->input('name'),
            'stat_chair' => [
                'rows' => (int) $request->input('rows'),
                'cols' => (int) $request->input('cols'),
            ],
        ];
    }
}