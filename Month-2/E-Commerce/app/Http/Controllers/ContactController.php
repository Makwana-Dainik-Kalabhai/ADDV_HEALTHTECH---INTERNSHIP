<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    //
    public function contact(Request $req)
    {
        $validate = Validator($req->all(), [
            "name" => "required",
            "email" => "required|email",
            "title" => "required",
            "message" => "required|min:10|max:500"
        ]);

        if ($validate->fails()) return redirect()->back()->withErrors($validate->errors());

        $contact = Contact::create([
            "name" => $req->name,
            "email" => $req->email,
            "title" => $req->title,
            "message" => $req->message
        ]);

        if ($contact->save()) {

            Mail::to($req->email)->send(
                new ContactMail($contact)
            );

            return back()->with(["success" => "Message sent successfully"]);
        } else {
            return back()->withErrors(["error" => "Internal server error"]);
        }
    }
}
