<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ClientController extends Controller
{
    //
    public function getOneClient($id)
    {
        $client = Client::with(["contacts", "notes"])->find($id);

        if ($client) return response()->json($client, 200);
        else return response()->json(["message" => "Not Found"], 404);
    }

    public function getAllClients(Request $req)
    {
        $clients = Client::userClients();

        $clients = $clients->when($req->query("limit"), function ($query) use ($req) {
            return $query->limit($req->query("limit"));
        });

        $clients = $clients->when($req->query("paginate"), function ($query) use ($req) {
            return $query->paginate($req->query("paginate"));
        });

        if(!$req->query("paginate")) $clients = $clients->get();

        if ($clients) return response()->json($clients, 200);
        else return response()->json(["message" => "Not Found"], 404);
    }

    public function getFilteredClients(Request $req)
    {
        $search = $req->query("search");
        $sort = explode(",", $req->query("sort"));

        $clients = Client::where("user_id", Auth::id())
            ->where(function ($query) use ($search) {
                $query->withWhereHas(
                    "contact",
                    function ($q) use ($search) {
                        $q->where("name", "LIKE", "%$search%")
                            ->orWhere("email", "LIKE", "%$search%")
                            ->orWhere("phone", "LIKE", "%$search%")
                            ->orWhere("designation", "LIKE", "%$search%");
                    }
                )->orWhere("company_name", "LIKE", "%$search%");
            });

        $clients = $clients->orderBy($sort[0], $sort[1])->paginate(5);

        if ($clients) return response()->json($clients, 200);
        else return response()->json(["message" => "Not Found"], 404);
    }

    public function addNewClient(ClientRequest $req)
    {
        $validated = $req->validated();

        $client_id = Client::create([
            "user_id" => $req->user()->id,
            "company_name" => $validated["company_name"],
            "email" => $validated["company_email"],
            "phone" => $req->company_phone,
            "website" => $req->website,
            "address" => $req->address
        ]);

        $contact = Contact::create([
            "client_id" => $client_id->id,
            "name" => $validated["name"],
            "email" => $validated["email"],
            "phone" => $req->phone,
            "designation" => $req->designation
        ]);

        if ($client_id->save() && $contact->save()) {
            return response()->json([
                "message" => "Client added successfully"
            ], 201);
        }
    }


    public function deleteClient($id)
    {
        $client = Client::find($id);

        Gate::authorize("delete", $client);

        if ($client->deleteOrFail()) {
            return response()->json([
                "message" => "Client deleted successfully"
            ], 200);
        } else {
            return response()->json([
                "message" => "Client not found"
            ], 404);
        }
    }
}
