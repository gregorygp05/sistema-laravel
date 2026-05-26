<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Event; // <-- Asegúrate de que esta línea esté aquí arriba

// 1. Ruta de inicio por defecto (Modificada en el Paso 2)
Route::get('/', function () {
    $eventos = Event::all(); 
    return view('welcome', compact('eventos'));
});

// 2. RUTA GET: Mostrar el formulario
Route::get('/events/create', function () {
    return view('events.create');
});

// 3. RUTA POST: Procesar el formulario y guardar en la BD
Route::post('/events', function (Request $request) {
    Event::create([
        'name' => $request->input('name'),
        'location' => $request->input('location'),
    ]);

    return redirect('/');
});
// 4. RUTA PUT: Recibe el ID del evento y los datos modificados para actualizarlos [01:13:19]
Route::put('/events/{id}', function (Request $request, $id) {
    // Buscamos el evento por su ID en la BD
    $evento = Event::findOrFail($id);
    
    // Actualizamos sus datos masivamente [01:14:12]
    $evento->update([
        'name' => $request->input('name'),
        'location' => $request->input('location'),
    ]);

    return redirect('/');
});
// 5. RUTA DELETE: Encuentra el evento por ID, lo elimina y retorna "204 No Content" [01:21:00]
Route::delete('/events/{id}', function ($id) {
    $evento = Event::findOrFail($id);
    $evento->delete();

    // Retornamos una respuesta vacía con el código de estado 204 [01:21:53]
    return response()->noContent(); 
});