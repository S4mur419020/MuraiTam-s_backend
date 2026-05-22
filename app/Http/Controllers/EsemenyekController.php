<?php

namespace App\Http\Controllers;

use App\Models\esemenyek;
use App\Http\Requests\StoreesemenyekRequest;
use App\Http\Requests\UpdateesemenyekRequest;

class EsemenyekController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Esemenyek::all();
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
    public function store(StoreesemenyekRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(esemenyek $esemenyek)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(esemenyek $esemenyek)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateesemenyekRequest $request, $id)
    {
        $esemenyek=esemenyek::find($id);
        $esemenyek->kategoria_id=$request->kategoria_id;
        $esemenyek->esemeny_nev=$request->esemeny_nev;
        $esemenyek->leiras=$request->leiras;
        $esemenyek->datum=$request->datum;
        $esemenyek->ar=$request->ar;
        $esemenyek->resztvevok=$request->resztvevok;
        $esemenyek->save();
        return response()->json(['message'=>'Sikeres frissítés'],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $esemenyek=esemenyek::find($id);
        if($esemenyek){
            $esemenyek->delete();
            return response()->json(['message'=> 'Sikeres törlés'],200);
        }
        return response()->json(['message'=> 'Elem nem található'],404);
        
    }
}
