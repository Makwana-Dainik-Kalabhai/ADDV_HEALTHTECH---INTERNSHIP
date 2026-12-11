<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteReqeust;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    public function addNewNote(NoteReqeust $req)
    {
        $validated = $req->validated();

        $newNote = Note::create([
            "client_id" => $validated["client_id"],
            "user_id" => $req->user()->id,
            "title" => $validated["title"],
            "description" => $validated["description"],
            "type" => $validated["type"]
        ]);

        if ($newNote->save()) {
            return response()->json([
                "message" => "New note added succesfully"
            ], 201);
        } else {
            return response()->json([
                "message" => "Something went wrong"
            ], 500);
        }
    }



    public function getLimitesNotes()
    {
        $notes = Note::userNotes()->limit(5)->get();

        return response()->json($notes, 200);
    }

    public function getNotes(Request $req)
    {
        $notes = Note::userNotes();

        $notes = $notes->when($req->query("limit"), function ($query) use ($req) {
            return $query->limit($req->query("limit"));
        });

        $notes = $notes->when($req->query("paginate"), function ($query) use ($req) {
            return $query->paginate($req->query("paginate"));
        });

        if (!$req->query("paginate")) $notes = $notes->get();

        return response()->json($notes, 200);
    }


    public function getFilteredNotes(Request $req)
    {
        $search = $req->query("search");
        $client_id = $req->query("client_id");
        $type = $req->query("type");
        
        $notes = Note::where("user_id", Auth::id())->with("client");

        $notes = $notes->when($search, function ($searchQuery) use ($search) {
            $searchQuery->where(function ($query) use ($search) {
                $query->where("title", "LIKE", "%$search%")
                    ->orWhere("description", "LIKE", "%$search%");
            });
        });

        $notes = $notes->when($client_id, function ($query) use ($client_id) {
            return $query->where("client_id", $client_id);
        });

        $notes = $notes->when($type, function ($query) use ($type) {
            $query->where("type", $type);
        });
        $notes = $notes->paginate(5);

        if ($notes) return response()->json($notes, 200);
        else return response()->json(["message" => "Not Found"], 404);
    }


    public function deleteNote($id)
    {
        $note = Note::find($id);

        Gate::authorize("delete", $note);

        if ($note->deleteOrFail()) {
            return response()->json([
                "message" => "Note deleted successfully"
            ], 200);
        } else {
            return response()->json([
                "message" => "Note does not found"
            ], 404);
        }
    }
}
