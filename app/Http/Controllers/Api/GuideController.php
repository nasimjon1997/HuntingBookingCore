<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GuideResource;
use App\Models\Guide;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index(Request $request)
    {
        $query = Guide::active();

        if ($request->has('min_experience')) {
            $query->minExperience($request->min_experience);
        }

        $guides = $query->get();

        return GuideResource::collection($guides);
    }
}