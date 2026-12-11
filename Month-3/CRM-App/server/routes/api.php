<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\NoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post("/login", [AuthController::class, "login"]);

Route::middleware("auth:sanctum")->group(function () {
    Route::get("/logout", [AuthController::class, "logout"])->name("user.logout");

    // Client APIs
    Route::get("/client/{id}", [ClientController::class, "getOneClient"])->name("api.client");

    Route::get("/clients", [ClientController::class, "getAllClients"])->name("api.clients");
    Route::get("/clients/filter", [ClientController::class, "getFilteredClients"])->name("api.clients.filter");

    Route::post("/client/add", [ClientController::class, "addNewClient"])->name("api.client.add");
    Route::get("/client/delete/{id}", [ClientController::class, "deleteClient"])->name("api.client.delete");


    // Note APIs
    Route::get("/notes", [NoteController::class, "getNotes"])->name("api.notes");
    Route::get("/notes/filter", [NoteController::class, "getFilteredNotes"])->name("api.notes.filter");

    Route::post("/note/add", [NoteController::class, "addNewNote"])->name("api.note.add");
    Route::get("/note/delete/{id}", [NoteController::class, "deleteNote"])->name("api.note.delete");
});
