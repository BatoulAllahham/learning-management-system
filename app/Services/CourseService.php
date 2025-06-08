<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\Tag;
use function PHPUnit\Framework\isEmpty;

class CourseService
{
    public function getCourses($request){
        $teacherId = $request->input('teacher_id');
        $categoryId = $request->input('category_id');
        $orderByRating = $request->input('order_by_rating');
        $orderBySubscribers = $request->input('order_by_subscribers');
        $orderByPrice = $request->input('order_by_price');
        $onlyFree = $request->boolean('only_free');
        $onlyCompleted = $request->boolean('only_completed');

        $courses = Course::query()
            ->when($teacherId, fn($q) => $q->ofTeacher($teacherId))
            ->when($categoryId, fn($q) => $q->ofCategory($categoryId))
           // ->when($orderByRating, fn($q) => $q->orderByRating($orderByRating))
           ->when($orderByRating, fn($q) => $q->orderBy('ratings_avg_rating', $orderByRating))
           // ->when($orderBySubscribers, fn($q) => $q->orderBySubscribers($orderBySubscribers))
           ->when($orderBySubscribers, fn($q) => $q->orderBy('subscriptions_count', $orderBySubscribers))
            ->when($orderByPrice, fn($q) => $q->orderByPrice($orderByPrice))
            ->when(!$orderByRating && !$orderBySubscribers && !$orderByPrice, fn($q) => $q->latest())
            ->when($onlyFree, fn($q) => $q->free())
            ->when($onlyCompleted, fn($q) => $q->where('status', 'completed'))
            ->whereDoesntHave('subscriptions', fn($q) => $q->where('student_id', auth()->user()->id))
            ->with(['lessons','subscriptions','teacher'])
            ->withCount('subscriptions')
            ->withAvg('ratings', 'rating')
            ->get();

        if($courses->isEmpty()){
            return [
                'data' => null,
                'message' => 'Courses not found.',
                'status' => 200
            ];
        }

        return [
            'data' => CourseResource::collection($courses),
            'message' => 'get courses successfully',
            'status' => 200
        ];
    }

    public function getCourseDetails($courseId)
    {
        $course = Course::with(['teacher', 'category', 'tags','subscriptions'])->find($courseId);

        if(!$course){
            return [
              'data' => null,
              'message' => 'course not found',
              'status' => 404
            ];
        }
        return [
          'data' => new CourseResource($course),
          'message' => 'get course details successfully',
          'status' => 200
        ];
    }


    public function createCourse($request)
    {
        $data = $request->except('tags');
        $data['teacher_id'] = auth()->id();
        $data['is_free'] = (is_null($request->price) || $request->price == 0) ? 1 : 0;

            $path = $request->file('image_url')->store('courses/images', 'public');
            $data['image_url'] = 'public/storage/' . $path;


        $course = Course::create($data);

        if ($request->filled('tags')) {
            $tagIds = collect($request->tags)->map(function ($tagName) {
                return Tag::firstOrCreate(['tagName' => $tagName])->id;
            })->toArray();

            $course->tags()->sync($tagIds);
        }


        return [
            'data' => new CourseResource($course->fresh()),
            'message' => ' course created successfully',
            'status' => 201
        ];
    }


    public function updateCourse($request, $course)
    {
        if (!$request->hasAny([
            'title',  'category_id', 'requirements_to_start',
            'description' , 'price' , 'status' , 'image_url'
        ])) {
            return [
                'data' => null,
                'message' => 'No data provided for update.',
                'status' => 400
            ];
        }

        $course->update([
            'title' => $request->title ?? $course->title,
            'category_id' => $request->category_id ?? $course->category_id,
            'requirements_to_start' => $request->requirements_to_start ?? $course->requirements_to_start,
            'description' => $request->description ?? $course->description,
            'price' => $request->price ?? $course->price,
            'is_free' => isset($request->price) ? ($request->price == 0 ? 1 : 0) : $course->is_free,
            'status' => $request->status ?? $course->status,
            'image_url' => $request->image_url ?? $course->image_url ,
        ]);

        if ($request->hasFile('image_url')) {
            $path = $request->file('image_url')->store('courses/images', 'public');
            $course->update([
                'image_url' => 'public/storage/' . $path,
            ]);
        }

        if ($request->filled('tags')) {
            $tagIds = collect($request->tags)->map(function ($tagName) {
                return Tag::firstOrCreate(['tagName' => $tagName])->id;
            });
            $course->tags()->sync($tagIds);
        }

        return [
            'data' => new CourseResource($course->fresh()),
            'message' => 'Course updated successfully',
            'status' => 200
        ];
    }

    public function searchCourse($search)
    {
        $byTitle = Course::where('title', 'LIKE', "%{$search}%")->get();


        $byTag = Course::whereHas('tags', function ($query) use ($search) {
            $query->where('tagName', 'LIKE', "%{$search}%");
        })->whereNotIn('id', $byTitle->pluck('id')->filter())->get();

        $courses = $byTitle->concat($byTag);

        if ($courses->isEmpty()) {
            return [
                'data' => null,
                'message' => 'Not found .',
                'status' => 404,
            ];
        }

        return [
            'data' =>  CourseResource::collection($courses),
            'message' => 'Search successfully',
            'status' => 200
        ];
    }

}
