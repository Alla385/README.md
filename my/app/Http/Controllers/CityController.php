<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::all();
        return view('cities.index', compact('cities'));
    }

    public function create()
    {
        return view('cities.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        City::create($validatedData);

        return redirect('/cities'); 
    }

    public function show(City $city)
    {
        return view('cities.show', compact('city'));
    }

    public function edit(City $city)
    {
        return view('cities.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $city->update($validatedData);

        return redirect('/cities');
    }

    public function destroy(City $city)
    {
        $city->delete();
        return redirect('/cities');
    }
}