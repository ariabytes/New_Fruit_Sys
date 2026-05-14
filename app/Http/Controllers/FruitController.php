<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class FruitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $fruits = Fruit::query()
            // Filter by Category
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            // Filter by Category
            ->when($request->availability, function ($query, $availability) {
                $query->where('availability', $availability);
            })
            ->get();

        return view('fruits.index', compact('fruits'));
    }

    // Export to PDF using barryvdh
    public function export2PDF(Request $request)
    {
        $fruits = Fruit::query()
            // Filter by Category
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            // Filter by Category
            ->when($request->availability, function ($query, $availability) {
                $query->where('availability', $availability);
            })
            ->get();

        $pdf = Pdf::loadView('fruits.pdf', compact('fruits'));

        return $pdf->download('fruits.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fruits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fruit_name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'price' => 'required|string|max:100',
            'stock' => 'required|numeric|min:0',
            // 'availability' => 'required|string|max:100',
            'description' => 'required|string|max:255'
        ]);

        Fruit::create([
            'fruit_name' => $request->fruit_name,
            'category' => $request->category,
            'price' => $request->price,
            'stock' => $request->stock,
            // 'availability'=>$request->availability,
            'description' => $request->description
        ]);

        return redirect()->route('fruits.index')->with('success', 'Fruit is added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fruit $fruit)
    {
        return view('fruits.edit', compact('fruit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fruit $fruit)
    {
        $request->validate([
            'fruit_name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'price' => 'required|string|max:100',
            'stock' => 'required|numeric|min:0',
            // 'availability' => 'required|string|max:100',
            'description' => 'required|string|max:255'
        ]);

        $fruit->update([
            'fruit_name' => $request->fruit_name,
            'category' => $request->category,
            'price' => $request->price,
            'stock' => $request->stock,
            // 'availability'=>$request->availability,
            'description' => $request->description
        ]);

        return redirect()->route('fruits.index')->with('success', 'Fruit is updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fruit $fruit)
    {
        $fruit->delete();
        return redirect()->route('fruits.index')->with('success', 'Fruit is deleted successfully!');
    }
}
