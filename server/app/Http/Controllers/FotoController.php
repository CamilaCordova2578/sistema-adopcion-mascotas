<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FotoController extends Controller
{
    /**
     * Subir una foto de prueba
     */
    public function subirFoto(Request $request)
    {
        // Validar solo la foto
        $validator = Validator::make($request->all(), [
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'test_text' => 'sometimes|string' // Campo de texto opcional para probar
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Procesar la imagen
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                
                // Guardar en storage
                $path = $file->store('test-fotos', 'public');
                $url = Storage::url($path);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto subida exitosamente',
                    'data' => [
                        'nombre_original' => $file->getClientOriginalName(),
                        'tipo' => $file->getMimeType(),
                        'tamaño' => $file->getSize(),
                        'path' => $path,
                        'url' => $url,
                        'test_text' => $request->test_text // Devolver el texto de prueba
                    ]
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'No se recibió ningún archivo'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir la foto: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar foto de prueba
     */
    public function eliminarFoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'path' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Path requerido'
            ], 422);
        }

        try {
            $deleted = Storage::disk('public')->delete($request->path);
            
            return response()->json([
                'success' => $deleted,
                'message' => $deleted ? 'Foto eliminada' : 'No se pudo eliminar la foto'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ], 500);
        }
    }
}