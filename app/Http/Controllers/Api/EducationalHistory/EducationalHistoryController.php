<?php

namespace App\Http\Controllers\Api\EducationalHistory;

use App\Http\Controllers\Controller;
use App\Models\EducationHistory\EducationHistory;
use App\Http\Requests\EducationHistory\EducationHistoryRequest;
use App\Http\Resources\EducationHistory\EducationHistoryResource;
use App\Models\PersonalResume\PersonalResume;
use Illuminate\Support\Facades\Response;
use App\Services\FileService;

class EducationHistoryController extends Controller
{
    protected $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    public function index(PersonalResume $personalResume)
    {
        $educationHistories = EducationHistory::where('personal_resume_id', $personalResume->id)
            ->select([
                'id',
                'education_level_id',
                'personal_resume_id',
                'study_group_id',
                'field_of_study_id',
                'university_type_id'
            ])
            ->with(['educationLevel'])
            ->get();

        return EducationHistoryResource::collection($educationHistories);
    }


    public function store(EducationHistoryRequest $request, PersonalResume $personalResume)
    {
        $input = $request->all();
        $input['personal_resume_id'] = $personalResume->id;

        $educationHistory = EducationHistory::create($input);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $educationHistory);
        }

        return Response::json([
            'status' => true
        ]);
    }

    public function show(PersonalResume $personalResume, EducationHistory $educationHistory)
    {
        return new EducationHistoryResource($educationHistory->load(['personalResume', 'educationLevel']));
    }

    public function update(EducationHistoryRequest $request, PersonalResume $personalResume, EducationHistory $educationHistory)
    {
        $educationHistory->update($request->all());

        if ($request->hasFile('file')) {
            if ($educationHistory->file) {
                $this->fileService->deleteFile($educationHistory->file);
            }
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $educationHistory);
        }

        return Response::json([
            'status' => true
        ]);
    }

    public function destroy(PersonalResume $personalResume, EducationHistory $educationHistory)
    {
        $educationHistory->delete();

        return Response::json([
            'status' => true
        ]);
    }
}
