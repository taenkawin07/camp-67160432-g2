<?php

namespace App\Http\Controllers;

use App\Models\Pokedex;
use Illuminate\Http\Request;

class PokedexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ดึงข้อมูลทั้งหมดเรียงตาม id ล่าสุด
        $pokemons = Pokedex::orderBy('id', 'desc')->get();
        
        // สำหรับ API response
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pokemons
            ]);
        }
        
        // สำหรับเว็บ view
        return view('pokedex.index', compact('pokemons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pokedex.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate ข้อมูล
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'height' => 'required|integer|min:1',
            'weight' => 'required|integer|min:1',
            'hp' => 'required|numeric|min:0',
            'attack' => 'required|numeric|min:0',
            'defense' => 'required|numeric|min:0',
            'image_url' => 'required|url|max:500'
        ]);

        // สร้างข้อมูลใหม่
        $pokemon = Pokedex::create($validated);

        // สำหรับ API response
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pokemon created successfully',
                'data' => $pokemon
            ], 201);
        }

        // สำหรับเว็บ view
        return redirect()->route('pokedex.index')
            ->with('success', 'Pokemon created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pokedex $pokedex)
    {
        // สำหรับ API response
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pokedex
            ]);
        }

        // สำหรับเว็บ view
        return view('pokedex.show', compact('pokedex'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pokedex $pokedex)
    {
        return view('pokedex.edit', compact('pokedex'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pokedex $pokedex)
    {
        // Validate ข้อมูล
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'height' => 'required|integer|min:1',
            'weight' => 'required|integer|min:1',
            'hp' => 'required|numeric|min:0',
            'attack' => 'required|numeric|min:0',
            'defense' => 'required|numeric|min:0',
            'image_url' => 'required|url|max:500'
        ]);

        // อัปเดตข้อมูล
        $pokedex->update($validated);

        // สำหรับ API response
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pokemon updated successfully',
                'data' => $pokedex
            ]);
        }

        // สำหรับเว็บ view
        return redirect()->route('pokedex.index')
            ->with('success', 'Pokemon updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pokedex $pokedex)
    {
        // ลบข้อมูล
        $pokedex->delete();

        // สำหรับ API response
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pokemon deleted successfully'
            ]);
        }

        // สำหรับเว็บ view
        return redirect()->route('pokedex.index')
            ->with('success', 'Pokemon deleted successfully');
    }
}