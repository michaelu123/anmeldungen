<?php

namespace App\Http\Controllers;

use App\Models\TkKurs;
use Illuminate\Http\Request;

class TkKursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia(
            "TkKurs/Index",
            [
                "kurse" => TkKurs::all()
            ]
        );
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
    public function show(TkKurs $nummer)
    {
        return inertia(
            "TkKurs/Show",
            [
                // "kurs" => TkKurs::where("nummer", $tkKurs)
                "kurs" => $nummer
            ]
        );
    }
    // public function show(string $tkKurs)
    // {
    //     $kurs = TkKurs::where("nummer", $tkKurs)->first();
    //     return inertia(
    //         "TkKurs/Show",
    //         [
    //             "kurs" => $kurs
    //         ]
    //     );
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TkKurs $tkKurs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TkKurs $tkKurs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TkKurs $tkKurs)
    {
        //
    }
}
