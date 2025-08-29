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
use Illuminate\Support\Facades\Http;
use Spatie\PdfToImage\Exceptions\PdfDoesNotExist;
use Spatie\PdfToImage\Pdf;
use Illuminate\Support\Facades\Storage;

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


    /**
     * @throws PdfDoesNotExist
     */
    public function store(AddPdfRequest $addPdfRequest)
    {
        $validatedData = $addPdfRequest->validated();
        $pdfUrl = $validatedData['pdf_url'];
        $pdfFileName = uniqid() . '.' . pathinfo($pdfUrl, PATHINFO_EXTENSION);
        $imageFileName = pathinfo($pdfFileName, PATHINFO_FILENAME) . '.jpg';
        $pdfContents = file_get_contents($pdfUrl);
        if ($pdfContents === false || empty($pdfContents)) {
            return $this->apiResponse(null, 'Could not download the PDF or PDF is empty.', 400);
        }
        $pdfPath = 'pdfs/' . $pdfFileName;
        Storage::disk('public')->put($pdfPath, $pdfContents);

        $pdf = new Pdf(Storage::disk('public')->path($pdfPath));
        $pagesCount = $pdf->getNumberOfPages();
        $imagePath = 'images/' . $imageFileName;
        Storage::disk('public')->makeDirectory('images');
        $pdf->saveImage(Storage::disk('public')->path($imagePath));
        $validatedData['pdf_url'] = Storage::disk('public')->url($pdfPath);

        $validatedData['image_pdf_url'] = Storage::disk('public')->url($imagePath);
        $validatedData['pdf_pages'] = $pagesCount;

        $lessonPdf = LessonPdf::create($validatedData);

        return $this->apiResponse($lessonPdf, 'Lesson PDF added successfully.', 201);
    }



    public function update(UpdateLessonPdfRequest $updateLessonPdfRequest)
    {
        $validatedData = $updateLessonPdfRequest->validated();
        $lessonPdfId = $validatedData['lesson_pdf_id'];
        $lessonPdf = LessonPdf::query()->find($lessonPdfId);

        if (!$lessonPdf) {
            return $this->apiResponse(null, 'Lesson PDF not found.', 404);
        }

        if ($updateLessonPdfRequest->has('pdf_url')) {
            $oldPdfPath = str_replace(Storage::disk('public')->url('/'), '', $lessonPdf->pdf_url);
            $oldImagePath = str_replace(Storage::disk('public')->url('/'), '', $lessonPdf->image_pdf_url);

            Storage::disk('public')->delete([$oldPdfPath, $oldImagePath]);
            $newPdfUrl = $validatedData['pdf_url'];
            $pdfContents = file_get_contents($newPdfUrl);
            if ($pdfContents === false) {
                return $this->apiResponse(null, 'Could not download the new PDF.', 400);
            }
            $pdfFileName = uniqid() . '.' . pathinfo($newPdfUrl, PATHINFO_EXTENSION);
            $imageFileName = pathinfo($pdfFileName, PATHINFO_FILENAME) . '.jpg';
            $pdfPath = 'pdfs/' . $pdfFileName;
            Storage::disk('public')->put($pdfPath, $pdfContents);
            $pdf = new Pdf(Storage::disk('public')->path($pdfPath));
            $pagesCount = $pdf->getNumberOfPages();
            $imagePath = 'images/' . $imageFileName;
            $pdf->saveImage(Storage::disk('public')->path($imagePath));
            $validatedData['pdf_url'] = Storage::disk('public')->url($pdfPath);
            $validatedData['image_pdf_url'] = Storage::disk('public')->url($imagePath);
            $validatedData['pdf_pages'] = $pagesCount;
        }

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
