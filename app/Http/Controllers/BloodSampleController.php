<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodSample;
use App\Models\Request as BloodRequest;
use Illuminate\Support\Facades\Auth;

class BloodSampleController extends Controller
{

    public function index()
    {
        return view('home');
    }

    public function bloodSamples(Request $request)
    {
        if ($request->has('search')) {
            $bloodSamples = BloodSample::where('blood_type', 'like', '%' . $request->search . '%')->get();
            return view('blood_samples.index', compact('bloodSamples'));
        }
        $bloodSamples = BloodSample::with('hospital.user')->get();
        return view('blood_samples.index', compact('bloodSamples'));
    }

    public function requestSample($id, Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($user->user_type != 'receiver') {
            return back()->withErrors(['msg' => 'Only receivers can request blood samples']);
        }

        $bloodSample = BloodSample::where('id', $id)->first();

        if ($bloodSample->blood_type != $user->blood_group) {
            return back()->withErrors(['msg' => 'You can only request blood samples matching your blood group']);
        }

        $alreadyRequested = $user->requests()->where('blood_sample_id', $id)->first();
        if ($alreadyRequested) {
            return back()->withErrors(['msg' => 'You have already requested this blood sample']);
        }

        $bloodRequest = new BloodRequest();
        $bloodRequest->receiver_id = $user->id;
        $bloodRequest->blood_sample_id = $bloodSample->id;
        $bloodRequest->save();

        return back()->with('msg', 'Blood sample requested successfully');
    }

    public function sentRequests()
    {
        $user = Auth::user();
        $requests = $user->requests()->with('bloodSample.hospital.user')->get();
        // dd($requests);
        return view('blood_samples.sent_requests', compact('requests'));
    }

    public function cancelRequest($id)
    {
        $user = Auth::user();

        $bloodRequest = BloodRequest::where('id', $id)
            ->where('receiver_id', $user->id)
            ->first();

        if (!$bloodRequest) {
            return redirect()->back()->withErrors(['msg' => 'Request not found or you do not have permission to cancel this request.']);
        }

        $bloodRequest->delete();

        return redirect()->back()->with('msg', 'Blood sample request cancelled successfully.');
    }

}

