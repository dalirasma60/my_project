<?php

namespace App\Http\Controllers\Api\PersonalResume;

use App\Http\Controllers\Controller;
use App\Models\PersonalResume\PersonalResume;
use App\Http\Requests\PersonalResume\PersonalResumeRequest;
use App\Http\Resources\PersonalResume\PersonalResumeResource;
use Illuminate\Support\Facades\Response;

class PersonalResumeController extends Controller
{
    public function index()
    {
        $personalResumes = PersonalResume::all();
        
        return PersonalResumeResource::collection($personalResumes);
    }

    public function store(PersonalResumeRequest $request)
    {
        $input = $request->all();
        PersonalResume::create($input);
        
        return Response::json([
            'status' => true
        ]);
    }

    public function show($id)
    {
        $personalResume = PersonalResume::where('id', $id)
            ->with([
                'educationHistories',
                'educationalRecords',
                'teachingRecords',
                'translationRecords'
            ])
            ->firstOrFail();
            
        return new PersonalResumeResource($personalResume);
    }

    public function update(PersonalResumeRequest $request, $id)
    {
        $personalResume = PersonalResume::findOrFail($id);
        $personalResume->update($request->all());
        
        return Response::json([
            'status' => true
        ]);
    }

    public function destroy($id)
    {
        $personalResume = PersonalResume::findOrFail($id);
        $personalResume->delete();
        
        return Response::json([
            'status' => true
        ]);
    }
}