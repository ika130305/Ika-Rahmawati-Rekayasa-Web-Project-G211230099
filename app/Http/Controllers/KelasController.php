<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    
    public function showAll()
    {
        return response()->json(Kelas::all());
    }

    public function showOne($id)
    {
        return response()->json(Kelas::find($id));
    }

    public function create(Request $request)
    {
        $kelas = Kelas::create($request->all());
        return response()->json($kelas, 201);
    }

    public function update($id, Request $request)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());

        return response()->json($kelas, 200);
    }

    public function delete($id)
    {
        Kelas::findOrFail($id)->delete();
        return response('Deleted Successfully', 200);
    }
}
