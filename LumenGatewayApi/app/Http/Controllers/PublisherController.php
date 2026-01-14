<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PublisherController extends Controller
{
    private string $baseUrl = 'http://localhost:8016';

    public function index()
    {
        return Http::get("{$this->baseUrl}/publishers")->json();
    }

    public function show($id)
    {
        return Http::get("{$this->baseUrl}/publishers/{$id}")->json();
    }

    public function store(Request $request)
    {
        return Http::post(
            "{$this->baseUrl}/publishers",
            $request->all()
        )->json();
    }

    public function update(Request $request, $id)
    {
        return Http::put(
            "{$this->baseUrl}/publishers/{$id}",
            $request->all()
        )->json();
    }

    public function destroy($id)
    {
        return Http::delete(
            "{$this->baseUrl}/publishers/{$id}"
        )->json();
    }

    public function books($id)
    {
        return Http::get(
            "{$this->baseUrl}/publishers/{$id}/books"
        )->json();
    }
}
