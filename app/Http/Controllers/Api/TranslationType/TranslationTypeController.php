<?php

namespace App\Http\Controllers\Api\TranslationType;

use App\Http\Controllers\Controller;
use App\Models\TranslationRecord\TranslationRecord;
use App\Http\Requests\TranslationType\TranslationTypeRequest;
use App\Http\Resources\TranslationType\TranslationTypeResource;
use App\Models\PersonalResume\PersonalResume;
use Illuminate\Support\Facades\Response;
use App\Services\FileService; 

class TranslationTypeController extends Controller
{
    protected $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    public function index(PersonalResume $personalResume)
    {
        $translationRecords = TranslationRecord::select([
                'id', 
                'personal_resume_id', 
                'book_or_article_name', 
                'translation_type_id', 
                'publication_year', 
                'publisher_name'
            ])
            ->with(['personalResume', 'translationType']) 
            ->get();
            
        return TranslationTypeResource::collection($translationRecords);
    }

    public function store(TranslationTypeRequest $request, PersonalResume $personalResume)
    {
        $input = $request->all();
        $input['personal_resume_id'] = $personalResume->id;
        
        $translationRecord = TranslationRecord::create($input);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $translationRecord);
        }
        
        return Response::json([
            'status' => true
        ]);
    }

    public function show(PersonalResume $personalResume, TranslationRecord $translationType)
    {
        return new TranslationTypeResource($translationType->load(['personalResume', 'translationType']));
    }

    public function update(TranslationTypeRequest $request, PersonalResume $personalResume, TranslationRecord $translationType)
    {
        $translationType->update($request->all());

        if ($request->hasFile('file')) {
            if ($translationType->file) {
                $this->fileService->deleteFile($translationType->file);
            }
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $translationType);
        }
        
        return Response::json([
            'status' => true
        ]);
    }

    public function destroy(PersonalResume $personalResume, TranslationRecord $translationType)
    {
        $translationType->delete();
        
        return Response::json([
            'status' => true
        ]);
    }
}
