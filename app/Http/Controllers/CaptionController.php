<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\RunPythonScript;
use App\Models\Caption;

class CaptionController extends Controller
{
     public function youtube(){
        return view('youtube');
    }

    public function getTranscript(Request $request)
    {
        $job = RunPythonScript::dispatch($request->videoId);

        return view('youtube', ['job' => $job]);
    }
    public function getcaption()
    {
        $caption=Caption::latest()->first();
        return response()->json($caption);
    }


}
