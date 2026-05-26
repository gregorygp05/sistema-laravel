<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// --- PRIMER TEST: GUARDAR EN BASE DE DATOS ---
test('un evento puede ser creado', function () {
    $this->withoutExceptionHandling();

    // 1. ARRANGEMENT
    $datosFormulario = [
        'name' => 'Conferencia de Tecnologia',
        'location' => 'Auditorio de la Universidad'
    ];

    // 2. ACT
    $respuesta = $this->post('/events', $datosFormulario);

    // 3. ASSERT
    $respuesta->assertStatus(302);
    
    $this->assertDatabaseHas('events', [
        'name' => 'Conferencia de Tecnologia'
    ]);
});

// --- SEGUNDO TEST: MOSTRAR EL FORMULARIO VISUAL ---
test('la pagina de creacion de eventos carga correctamente', function () {
    // 1. ACT: Simula entrar a la ruta con GET
    $respuesta = $this->get('/events/create');

    // 2. ASSERT: Asegura que la página cargue con éxito (200 OK)
    $respuesta->assertStatus(200);
});
test('los eventos guardados se muestran en la pagina de inicio', function () {
    // 1. ARRANGEMENT: Guardamos un evento de prueba en la base de datos simulada
    \App\Models\Event::create([
        'name' => 'Feria de Proyectos',
        'location' => 'Laboratorio de Computo'
    ]);

    // 2. ACT: Entramos a la página de inicio (/)
    $respuesta = $this->get('/');

    // 3. ASSERT: Verificamos que los datos del evento se pinten en la pantalla
    $respuesta->assertStatus(200);
    $respuesta->assertSee('Feria de Proyectos');
    $respuesta->assertSee('Laboratorio de Computo');
});
// --- CUARTO TEST: ACTUALIZAR UN EVENTO EXISTENTE ---
test('un evento puede ser actualizado', function () {
    $this->withoutExceptionHandling();

    // 1. ARRANGE: Creamos un evento base directamente en la base de datos
    $evento = \App\Models\Event::create([
        'name' => 'Evento a ser actualizado',
        'location' => 'Auditorio Antiguo'
    ]);

    // Los nuevos datos que queremos guardar
    $datosActualizados = [
        'name' => 'Evento Actualizado Exitosamente',
        'location' => 'Auditorio Nuevo'
    ];

    // 2. ACT: Enviamos una petición PUT a la ruta con el ID del evento [01:09:20]
    $respuesta = $this->put("/events/{$evento->id}", $datosActualizados);

    // 3. ASSERT: Verificamos que responda con éxito o redirección, y que los cambios estén en la BD [01:10:17]
    $respuesta->assertStatus(302); // Redirección tras actualizar con éxito
    
    $this->assertDatabaseHas('events', [
        'id' => $evento->id,
        'name' => 'Evento Actualizado Exitosamente',
        'location' => 'Auditorio Nuevo'
    ]);
});
// --- QUINTO TEST: ELIMINAR UN EVENTO EXISTENTE ---
test('un evento puede ser eliminado', function () {
    $this->withoutExceptionHandling();

    // 1. ARRANGE: Creamos el evento que queremos borrar [01:17:14]
    $evento = \App\Models\Event::create([
        'name' => 'Evento que será eliminado',
        'location' => 'Estadio Principal'
    ]);

    // 2. ACT: Enviamos una petición DELETE al endpoint con el ID del evento [01:17:33]
    $respuesta = $this->delete("/events/{$evento->id}");

    // 3. ASSERT: Verificamos el código 204 (Sin contenido) y que ya no exista en la BD [01:18:09]
    $respuesta->assertStatus(204);
    
    $this->assertDatabaseMissing('events', [
        'id' => $evento->id
    ]);
});