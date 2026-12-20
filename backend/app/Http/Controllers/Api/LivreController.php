<?php

namespace App\Http\Controllers\Api;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\PutLivreRequest;
use App\Http\Requests\PatchLivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
{
    return LivreResource::collection(Livre::all());
}

public function show($id)
{
    $livre = Livre::findOrFail($id);

    return new LivreResource($livre);
}

public function store(StoreLivreRequest $request)
{
    $livre = Livre::create($request->validated());

    return (new LivreResource($livre))
        ->response()
        ->setStatusCode(201);
}

public function replace(PutLivreRequest $request, $id)
{
    $livre = Livre::findOrFail($id);
    $livre->update($request->validated());

    return new LivreResource($livre);
}

public function partialUpdate(PatchLivreRequest $request, $id)
{
    $livre = Livre::findOrFail($id);
    $livre->update($request->validated());

    return new LivreResource($livre);
}
public function destroy($id)
{
    $livre = Livre::findOrFail($id);
    $livre->delete();

    return response()->noContent();
}
}
