<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoretevekenysegRequest;
use App\Http\Requests\UpdatetevekenysegRequest;
use App\Models\tevekenyseg;

class TevekenysegController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return tevekenyseg::all();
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
    public function store(StoretevekenysegRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(tevekenyseg $tevekenyseg)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tevekenyseg $tevekenyseg)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetevekenysegRequest $request, tevekenyseg $tevekenyseg)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tevekenyseg $tevekenyseg)
    {
        //
    }
}
