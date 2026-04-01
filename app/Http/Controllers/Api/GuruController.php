<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Method Safe (Bisa diakses tanpa login)
    public function index() {
        return response()->json(['status' => true, 'data' => Guru::all()]);
    }

    public function show($id) {
        $guru = Guru::find($id);
        return $guru ? response()->json(['status' => true, 'data' => $guru]) : response()->json(['status' => false, 'message' => 'Not Found'], 404);
    }

    // Method Non-Safe (Harus pakai Token JWT)
    public function store(Request $request) {
        $guru = Guru::create($request->all());
        return response()->json(['status' => true, 'message' => 'Guru Created', 'data' => $guru]);
    }

    public function update(Request $request, $id) {
        $guru = Guru::find($id);
        if($guru) {
            $guru->update($request->all());
            return response()->json(['status' => true, 'message' => 'Guru Updated']);
        }
    }

    public function destroy($id) {
        Guru::destroy($id);
        return response()->json(['status' => true, 'message' => 'Guru Deleted']);
    }
}