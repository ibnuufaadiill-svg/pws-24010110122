<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    public function byProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }

    public function store(CityRequest $request)
    {
        return (new CityResource(City::create($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $city = City::onlyTrashed()->find($id);

        if (! $city) {
            return response()->json([
                'message' => 'Data not found.',
            ], 404);
        }

        $province = Province::withTrashed()->find($city->province_id);

        if (! $province || $province->trashed()) {
            return response()->json([
                'message' => 'Province is deleted.',
            ], 409);
        }

        $city->restore();

        return new CityResource($city->fresh());
    }
}