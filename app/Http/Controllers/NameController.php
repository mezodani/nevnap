<?php

namespace App\Http\Controllers;

use App\Models\Name;
use Illuminate\Http\Request;

class NameController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            "name_1" => "required|string|max:25",
            "name_2" => "required|string|max:25",
            "month" => "required|integer|max:12",
            "day" => "required|integer|max:31"
        ], [
            "required" => "The :attribute field is required",
            "string" => "The :attribute field must be a string",
            "integer" => "The :attribute field must be an integer",
            "max" => "The :attribute field can't be longer than :max"
        ], [
            "name_1" => "Name one",
            "name_2" => "Name two",
            "month" => "Month",
            "day" => "Day"
        ]);
        Name::create([
            "name_1" => $request->name_1,
            "name_2" => $request->name_2,
            "month" => $request->month,
            "day" => $request->day
        ]);
        return response()->json(["success" => true, "message" => "The names are added to the given day!"],201);
    }

    public function index() {
        $names = Name::all();
        return response()->json($names);
    }

    public function show(Name $name) {
        $foundname = Name::find($name);
        if(!$name) {
            return response()->json(["success" => false, "message" => "No name can be found with id: ".$name]);
        }
        return response()->json($foundname);
    }
}
