<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estimate;

class EstimateController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'main-service' => 'required|string|max:255',
            'sub-service'  => 'required|string|max:255',
            'your-name'    => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
        ]);

        Estimate::create([
            'main_service' => $request->input('main-service'),
            'sub_service'  => $request->input('sub-service'),
            'name'         => $request->input('your-name'),
            'phone'        => $request->input('phone'),
        ]);

        return back()->with('success', 'Your request has been submitted! We will contact you soon.');
    }

    
    public function index()
    {
        $estimates = Estimate::latest()->paginate(10);
        return view('admin.estimates.index', compact('estimates'));
    }

    
    public function destroy(Estimate $estimate)
    {
        $estimate->delete();
        return back()->with('success', 'Estimate deleted successfully!');
    }
}
