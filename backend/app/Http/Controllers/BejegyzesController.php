<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorebejegyzesRequest;
use App\Http\Requests\UpdatebejegyzesRequest;
use App\Models\bejegyzes;

class BejegyzesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bejegyzes=response()->json(bejegyzes::with("tevekenyseg")->get());
        return $bejegyzes;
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
    public function store(StorebejegyzesRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return bejegyzes::find($id);
    }

    public function postBejegyzes(Request $request){
        $bejegyzes = new bejegyzes();
        $bejegyzes->tevekenyseg_id = $request->tevekenyseg_id;
        $bejegyzes->osztaly_id = $request->osztaly_id;
        $bejegyzes->allapot = $request->allapot;
        $bejegyzes->save();

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(bejegyzes $bejegyzes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatebejegyzesRequest $request, bejegyzes $bejegyzes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(bejegyzes $bejegyzes)
    {
        //
    }
}
