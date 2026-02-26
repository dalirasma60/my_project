<?php

namespace App\Http\Controllers\Api\EducationalRecord;

use App\Http\Controllers\Controller;
use App\Models\EducationalRecord\EducationalRecord;
use App\Http\Requests\EducationalRecord\EducationalRecordRequest;
use App\Http\Resources\EducationalRecord\EducationalRecordResource;
use App\Models\PersonalResume\PersonalResume;
use Illuminate\Support\Facades\Response;
use App\Services\FileService;  

class EducationalRecordController extends Controller
{
    protected $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    public function index(PersonalResume $personalResume)
    {
        $educationalRecords = EducationalRecord::select([
                'id', 
                'course_name', 
                'start_date', 
                'end_date', 
                'duration_hours', 
                'executor_type_id', 
                'executor_name', 
                'county_id', 
                'personal_resume_id'
            ])
            ->with(['personalResume', 'executorType', 'county']) 
            ->get();
            
        return EducationalRecordResource::collection($educationalRecords);
    }

    public function store(EducationalRecordRequest $request, PersonalResume $personalResume)
    {
        $input = $request->all();
        $input['personal_resume_id'] = $personalResume->id;

        $educationalRecord = EducationalRecord::create($input);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $educationalRecord);
        }
        
        return Response::json([
            'status' => true
        ]);
    }

    public function show(PersonalResume $personalResume, EducationalRecord $educationalRecord)
    {
        return new EducationalRecordResource($educationalRecord->load(['personalResume', 'executorType', 'county']));
    }

    public function update(EducationalRecordRequest $request, PersonalResume $personalResume, EducationalRecord $educationalRecord)
    {
        $educationalRecord->update($request->all());

        if ($request->hasFile('file')) {
            if ($educationalRecord->file) {
                $this->fileService->deleteFile($educationalRecord->file);
            }
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $educationalRecord);
        }
        
        return Response::json([
            'status' => true
        ]);
    }

    public function destroy(PersonalResume $personalResume, EducationalRecord $educationalRecord)
    {
        $educationalRecord->delete();
        
        return Response::json([
            'status' => true
        ]);
    }
}
