<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddPdfRequest;
use App\Http\Requests\DeleteLessonPdfRequest;
use App\Http\Requests\ListLessonPdfsRequest;
use App\Http\Requests\UpdateLessonPdfRequest;
use App\Http\Resources\LessonPdfResource;
use App\Models\Lesson;
use App\Models\LessonPdf;
use App\Responses\ApiResponse;

class LessonPdfController extends Controller
{
    use ApiResponse;


    public function index(ListLessonPdfsRequest $listLessonPdfsRequest)
    {
        $lessonId = $listLessonPdfsRequest->validated('lesson_id');
        $lesson = Lesson::query()->find($lessonId);
        $lessonPdfs = LessonPdf::query()
            ->where('lesson_id', $lesson->id)
            ->with('lesson')
            ->latest()
            ->get();
        return $this->apiResponse(
            LessonPdfResource::collection($lessonPdfs),
            'Lesson PDFs retrieved successfully.',
            200
        );

    }

    public function store(AddPdfRequest $addPdfRequest)
    {
        $validatedData = $addPdfRequest->validated();
        $lessonPdf = LessonPdf::create($validatedData);
        $lessonPdf->load('lesson');
        return $this->apiResponse(
            $lessonPdf,
            'Lesson PDF added successfully.',
            201
        );
    }

    public function update(UpdateLessonPdfRequest $updateLessonPdfRequest)
    {
        $lessonPdfId = $updateLessonPdfRequest->validated('lesson_pdf_id');
        $lessonPdf = LessonPdf::query()->find($lessonPdfId);
        if (!$lessonPdf)
            return $this->apiResponse(null, 'Lesson PDF not found.', 404);
        $validatedData = $updateLessonPdfRequest->except('lesson_pdf_id');
        $lessonPdf->update($validatedData);
        $lessonPdf->load('lesson');
        return $this->apiResponse(
            $lessonPdf,
            'Lesson PDF updated successfully.',
            200
        );
    }


    public function destroy(DeleteLessonPdfRequest $deleteLessonPdfRequest)
    {
        $lessonPdfId = $deleteLessonPdfRequest->validated('lesson_pdf_id');
        $lessonPdf = LessonPdf::query()->find($lessonPdfId);
        if (!$lessonPdf)
            return $this->apiResponse(null, 'Lesson PDF not found.', 404);
        $lessonPdf->delete();
        return $this->apiResponse(null, 'Lesson PDF deleted successfully.', 200);

    }


}
