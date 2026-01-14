<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {
        return response()->json(Publisher::all());
    }

    public function books($id) {
        return response()->json([
            'publisher_id' => $id,
            'message' => 'Books are provided by Books Service'
        ]);
    }
    public function show($id)
    {
        return response()->json(
            Publisher::findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name' => 'required|string',
            'country' => 'nullable|string',
            'website' => 'nullable|string',
            'founded_year' => 'nullable|integer'
        ]);

        return response()->json(
            Publisher::create($data),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $publisher = Publisher::findOrFail($id);

        $publisher->update($request->all());

        return response()->json($publisher);
    }

    public function destroy($id)
    {
        Publisher::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
