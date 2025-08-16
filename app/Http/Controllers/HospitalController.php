<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodSample;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    public function addBloodSample()
    {
        $bloodSamples = BloodSample::all();
        return view('hospital.add_blood_sample', compact('bloodSamples'));
    }

    public function storeBloodSample(Request $request)
    {
        $request->validate([
            'blood_type' => 'required|string',
            'quantity' => 'required|integer',
        ]);

        $hospital = Auth::user()->hospital;

        $bloodSample = BloodSample::where('hospital_id', $hospital->id)
            ->where('blood_type', $request->blood_type)
            ->first();

        if ($bloodSample) {
            $bloodSample->quantity += $request->quantity;
            $bloodSample->save();
        } else {
            $bloodSample = new BloodSample();
            $bloodSample->hospital_id = $hospital->id;
            $bloodSample->blood_type = $request->blood_type;
            $bloodSample->quantity = $request->quantity;
            $bloodSample->save();
        }

        return redirect()->route('hospital.blood_samples')->with('msg', 'Blood sample added');
    }

    public function viewBloodSamples()
    {
        $hospital = Auth::user()->hospital;
        $bloodSamples = $hospital->bloodSamples;

        return view('hospital.blood_samples', compact('bloodSamples'));
    }

    public function deleteBloodSample($id)
    {
        $user = Auth::user()->hospital;

        $bloodRequest = BloodSample::where('id', $id)
            ->where('hospital_id', $user->id)
            ->first();

        if (!$bloodRequest) {
            return redirect()->back()->withErrors(['msg' => 'Request not found or you do not have permission to delete this sample.']);
        }

        $bloodRequest->delete();

        return redirect()->back()->with('msg', 'Blood sample deleted successfully.');
    }

    public function viewRequests()
    {
        $hospital = Auth::user()->hospital;
        $requests = $hospital->bloodSamples()->with('requests')->get();

        return view('hospital.view_requests', compact('requests'));
    }

    public function handleRequest(Request $request, $requestId)
    {
        $action = $request->input('action');

        if ($action == 'confirm') {
            //Todo: confirm the request
            return back()->with('msg', 'Blood Request confirmed');
        } elseif ($action == 'delete') {
            \App\Models\Request::destroy($requestId);
            return back()->with('msg', 'Blood Request deleted');
        }

        return back()->with('msg', 'Invalid action');
    }
}

