<?php

namespace App\Http\Controllers;

use App\Models\perkiraan;
use Illuminate\Http\Request;

class PerkiraanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Perkiraan::all();
        return view('perkiraan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(perkiraan $perkiraan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(perkiraan $perkiraan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, perkiraan $perkiraan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(perkiraan $perkiraan)
    {
        //
    }
}
