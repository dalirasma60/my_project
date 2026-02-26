<?php

namespace App\Http\Controllers\Api\TeachingRecord;

use App\Http\Controllers\Controller;
use App\Models\TeachingRecord\TeachingRecord;
use App\Http\Requests\TeachingRecord\TeachingRecordRequest;
use App\Http\Resources\TeachingRecord\TeachingRecordResource;
use App\Models\PersonalResume\PersonalResume;
use Illuminate\Support\Facades\Response;
use App\Services\FileService;

class TeachingRecordController extends Controller
{
    protected $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    public function index(PersonalResume $personalResume)
    {
        $teachingRecords = TeachingRecord::select([
                'id', 
                'course_name', 
                'start_date', 
                'end_date', 
                'duration_hours', 
                'teaching_level_id', 
                'executor_type_id', 
                'executor_name', 
                'county_id'
            ])
            ->with(['personalResume', 'executorType']) 
            ->get();
            
        return TeachingRecordResource::collection($teachingRecords);
    }

    public function store(TeachingRecordRequest $request, PersonalResume $personalResume)
    {
        $input = $request->all();
        $input['personal_resume_id'] = $personalResume->id;

        $teachingRecord = TeachingRecord::create($input);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $teachingRecord);
        }
        
        return Response::json([
            'status' => true
        ]);
    }

    public function show(PersonalResume $personalResume, TeachingRecord $teachingRecord)
    {
        return new TeachingRecordResource($teachingRecord->load(['personalResume', 'executorType']));
    }

    public function update(TeachingRecordRequest $request, PersonalResume $personalResume, TeachingRecord $teachingRecord)
    {
        $teachingRecord->update($request->all());

        if ($request->hasFile('file')) {
            if ($teachingRecord->file) {
                $this->fileService->deleteFile($teachingRecord->file);
            }
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $teachingRecord);
        }
        
        return Response::json([
            'status' => true
        ]);
    }

    public function destroy(PersonalResume $personalResume, TeachingRecord $teachingRecord)
    {
        $teachingRecord->delete();
        
        return Response::json([
            'status' => true
        ]);
    }
}
