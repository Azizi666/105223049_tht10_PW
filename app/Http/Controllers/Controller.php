<?php

namespace App\Http\Controllers;

use App\Models\Restoran;
use Illuminate\Http\Request;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}

class RestoranController extends Controller
{
    // GET /api/restorans
    public function index()
    {
        $restorans = Restoran::all();

        return response()->json([
            'success' => true,
            'data' => $restorans
        ]);
    }

    // GET /api/restorans/{id}
    public function show($id)
    {
        $restoran = Restoran::with('menus')->find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $restoran
        ]);
    }

    // POST /api/restorans
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'alamat' => 'required|string',
            'no_telp' => 'required|string'
        ]);

        $restoran = Restoran::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil ditambahkan',
            'data' => $restoran
        ], 201);
    }

    // PUT /api/restorans/{id}
    public function update(Request $request, $id)
    {
        $restoran = Restoran::find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'email' => 'sometimes|email',
            'alamat' => 'sometimes|string',
            'no_telp' => 'sometimes|string'
        ]);

        $restoran->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil diupdate',
            'data' => $restoran
        ]);
    }

    // DELETE /api/restorans/{id}
    public function destroy($id)
    {
        $restoran = Restoran::find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        $restoran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil dihapus'
        ]);
    }
}
