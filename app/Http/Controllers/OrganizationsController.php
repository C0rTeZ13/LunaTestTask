<?php

namespace App\Http\Controllers;

use App\Actions\SearchOrganizationsInRegionAction;
use App\Http\Queries\OrganizationsQuery;
use App\Http\Requests\SearchOrganizationsInRegionRequest;
use App\Http\Resources\OrganizationResource;
use App\Http\Support\Pagination\PageBuilderFactory;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Routing\Controller;

class OrganizationsController extends Controller
{
    public function search(PageBuilderFactory $builder, OrganizationsQuery $query): Responsable
    {
        return OrganizationResource::collectPage(
            $builder->fromQuery($query)->build()
        );
    }

    public function searchInRegion(SearchOrganizationsInRegionRequest $request, SearchOrganizationsInRegionAction $action): Responsable
    {
        return OrganizationResource::collection($action->execute($request->validated()));
    }

    public function get(int $id, OrganizationsQuery $query): Responsable
    {
        $organization = $query
            ->with(['building', 'phones', 'activities'])
            ->findOrFail($id);

        return OrganizationResource::make($organization);
    }
}
