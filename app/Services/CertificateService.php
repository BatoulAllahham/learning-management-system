<?php

namespace App\Services;

use App\Http\Resources\CertificateResource;
use App\Models\CompletedCourse;
use App\Models\Course;
use App\Models\User;
use Cloudinary\Cloudinary;
use Spatie\Browsershot\Browsershot;
class CertificateService
{

    public function certificates()
    {
        $certificates = auth()->user()->certificates()->get();

        if ($certificates->isEmpty()) {
            return [
                'data' => null,
                'message' => 'No certificates to display',
                'status' => 200
            ];
        }

        return [
            'data' => CertificateResource::collection($certificates),
            'message' => 'Get certificates successfully',
            'status' => 200
        ];
    }


    public function generateCertificate($request,$courseId)
    {
        $course = Course::find($courseId)->first();

        if(!$course){
            return false;
        }


        $html = view('certificate', [
            'student_name' => auth()->user()->username,
            'course_name' => $course->title,
            'date' => now()->format('F d, Y'),
            'teacher_name'   => $course->teacher->username,
            'verification_url' => $request->getSchemeAndHttpHost().'/api/certificate/verify/' . $courseId . '/' . auth()->user()->id,
        ])->render();

        $imageBinary = Browsershot::html($html)
            ->windowSize(1200, 800)
            ->setScreenshotType('png')
            ->screenshot();

        $tmpPath = tempnam(sys_get_temp_dir(), 'cert_') . '.png';
        file_put_contents($tmpPath, $imageBinary);

        $cloudinary = new Cloudinary();



        $uploaded = $cloudinary->uploadApi()->upload($tmpPath, [
            'folder' => 'Learning_Management_System/certificates',
            'resource_type' => 'image',
        ]);

        unlink($tmpPath);

        return $uploaded['secure_url'] ?? null;

    }

    public function verifyCertificate($request,$courseId,$userId)
    {
        $user = User::find($userId);
        if(!$user){
            return response('Not found', 404);
        }
        $course = Course::find($courseId);
        if(!$course){
            return response('Not found', 404);
        }

        $completed = CompletedCourse::where('user_id', 11)->where('course_id', 415)->first();

        if(!$completed){
            return response('Not found', 404);
        }

        return view('certificate', [
            'student_name' => $user->username,
            'course_name' => $course->title,
            'date' => $completed->created_at->format('Y-m-d'),
            'teacher_name'   => $course->teacher->username,
            'verification_url' =>$request->getSchemeAndHttpHost().'/api/certificate/verify/' . $courseId . '/' . $userId,
        ]);
    }
}
