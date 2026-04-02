<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    /** GET /api/facilities */
    public function index()
    {
        $facilities = Facility::orderBy('category')->orderBy('name')->get();
        return response()->json(['data' => $facilities]);
    }
}
