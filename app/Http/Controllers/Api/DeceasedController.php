<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deceased;
use Illuminate\Http\Request;

class DeceasedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deceased = Deceased::all();
        return response()->json($deceased);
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
    public function show(string $deceased)
    {
        $deceased_data = Deceased::find($deceased);
        return ($deceased_data);
    }

        /**
     * Display by Cedula
     */
    public function porCedula(string $cedula)
    {
        $deceased_data = Deceased::where('cedulaFallece', "=", $cedula)->first();
        if ($deceased_data) {
            $data = ["existe" => "SI", "fechaFallece" => $deceased_data['fechaFallece']];
        }
        else {
            $data = ["existe" => "NO", "fechaFallece" => ""];
        }
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
