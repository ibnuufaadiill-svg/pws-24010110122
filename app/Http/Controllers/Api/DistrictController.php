<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    public function byCity(City $city)
    {
        return DistrictResource::collection($city->districts()->orderBy('code')->paginate(10));
    }

    public function store(DistrictRequest $request)
    {
        return (new DistrictResource(District::create($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $district = District::onlyTrashed()->find($id);

        if (! $district) {
            return response()->json([
                'message' => 'Data not found.',
            ], 404);
        }

        $city = City::withTrashed()->find($district->city_id);

        if (! $city || $city->trashed()) {
            return response()->json([
                'message' => 'City is deleted.',
            ], 409);
        }

        $district->restore();

        return new DistrictResource($district->fresh());
    }
}