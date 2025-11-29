<?php

namespace App\Http\Controllers;

use App\Models\Contacts;
use Illuminate\Http\Request;

class ContactsController extends Controller
{
    // GET ALL CONTACTS
    public function index()
    {
        return response()->json(Contacts::all(), 200);
    }

    // CREATE CONTACT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'middle_name' => 'nullable',
            'last_name' => 'required',
            'email' => 'required|email|unique:contacts',
            'phone' => 'required'
        ]);

        $contact = Contacts::create($validated);

        return response()->json($contact, 201);
    }

    // GET SINGLE CONTACT
    public function show($id)
    {
        $contact = Contacts::find($id);

        if (!$contact) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($contact, 200);
    }

    // UPDATE CONTACT
    public function update(Request $request, $id)
    {
        $contact = Contacts::find($id);

        if (!$contact) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'first_name' => 'sometimes|required',
            'middle_name' => 'nullable',
            'last_name' => 'sometimes|required',
            'email' => 'sometimes|required|email|unique:contacts,email,' . $id,
            'phone' => 'sometimes|required'
        ]);

        $contact->update($validated);

        return response()->json($contact, 200);
    }

    // DELETE CONTACT
    public function destroy($id)
    {
        $contact = Contacts::find($id);

        if (!$contact) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $contact->delete();

        return response()->json(['message' => 'Deleted'], 200);
    }

    public function search(Request $request)
    {
        // Get query parameters
        $first_name  = $request->query('first_name');
        $middle_name = $request->query('middle_name');
        $last_name   = $request->query('last_name');
        $email       = $request->query('email');
        $phone       = $request->query('phone');

        // Build query dynamically
        $query = Contacts::query();

        if ($first_name)  $query->where('first_name', 'LIKE', "%$first_name%");
        if ($middle_name) $query->where('middle_name', 'LIKE', "%$middle_name%");
        if ($last_name)   $query->where('last_name', 'LIKE', "%$last_name%");
        if ($email)       $query->where('email', 'LIKE', "%$email%");
        if ($phone)       $query->where('phone', 'LIKE', "%$phone%");

        $contacts = $query->get();

        if ($contacts->isEmpty()) {
            return response()->json(['message' => 'No contacts found'], 404);
        }

        return response()->json($contacts, 200);
    }

}