<?php

namespace App\Services;

use App\Http\Resources\CourseDetailsResource;
use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Jobs\NotificationJob;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\SearchHistory;
use App\Models\Tag;
use App\Models\User;
use function PHPUnit\Framework\isEmpty;

class CourseService
{
    private $notificationService;

    public function __construct(NotificationService $notificationService) {
        $this->notificationService = $notificationService;
    }

    public function getCourses($request){
        $teacherId = $request->input('teacher_id');
        $categoryId = $request->input('category_id');
        $orderByRating = $request->input('order_by_rating');
        $orderBySubscribers = $request->input('order_by_subscribers');
        $orderByPrice = $request->input('order_by_price');
        $onlyFree = $request->boolean('only_free');
        $onlyCompleted = $request->boolean('only_completed');
        $approvalStatus = $request->input('approval_status');
        $search_key = $request->input('search_key');
        $orderByOldest = $request->input('order_by_oldest');

       if($search_key) $searchFilter = data_get($this->searchCourse($request), 'search_filter', collect());

        if ($search_key && $searchFilter->pluck('id')->isEmpty()) {
            return [
                'data' => null,
                'message' => 'Nothing to show.',
                'status' => 200
            ];
        }
        if($search_key) $courses = Course::query()->whereIn('id',$this->searchCourse($request)['search_filter']->pluck('id'));
        else $courses = Course::query()->withCount('ratings') ;

        $result = $courses
            ->when($teacherId, fn($q) => $q->ofTeacher($teacherId))
            ->when($categoryId, fn($q) => $q->ofCategory($categoryId))
            ->when($orderByRating, function ($q) use ($orderByRating) {
                $q->orderBy('ratings_count', $orderByRating)
                ->orderBy('ratings_avg_rating', $orderByRating);
            })
            ->when($orderBySubscribers, fn($q) => $q->orderBy('subscriptions_count', $orderBySubscribers))
            ->when($orderByPrice, fn($q) => $q->orderByPrice($orderByPrice))
            ->when(!$orderByRating && !$orderBySubscribers && !$orderByPrice && !$orderByOldest, fn($q) => $q->latest())
            ->when($onlyFree, fn($q) => $q->free())
            ->when($onlyCompleted, fn($q) => $q->where('is_completed', true))
            ->when(auth()->user()->role !== 'student', function ($q) use ($approvalStatus) {
                if ($approvalStatus) {
                    $q->where('approval_status', $approvalStatus);
                }
            })
            ->when(auth()->user()->role == 'student', fn($q) => $q->where('approval_status','approved'))
            ->when( auth()->user()->role == 'teacher' , fn($q) => $q->where('teacher_id',auth()->user()->id))
            ->when(true, function($q) {
                $user = auth()->user();
                if($user->role !== 'admin') {
                    $q->where(function($q2) use ($user) {
                        $q2->whereNull('deleted_at')
                        ->orWhereHas('subscriptions', function($q3) use ($user) {
                            $q3->where('student_id', $user->id);
                        });
                    });
                }
            })
            ->with(['lessons','subscriptions','teacher','category'])
            ->withCount('subscriptions')
            ->withAvg('ratings', 'rating')
            ->paginate(20);

        $startPage = max(1, $result->currentPage() - 2);
        $endPage = min($result->lastPage(), $startPage + 4);
        $startPage = max(1, $endPage - 4);

        $pageLinks = [];
        for($i = $startPage; $i <= $endPage; $i++){
            $pageLinks[] = [
                'page' => $i,
                'url' => $result->url($i)
            ];
        }


        if($result->isEmpty()){
            return [
                'data' => null,
                'message' => 'Nothing to show.',
                'status' => 200
            ];
        }

        return [
            'data' => [
                'pagination' => [
                    'current_page' => $result->currentPage(),
                    'prev_page'=> $result->previousPageUrl(),
                    'next_page'=> $result->nextPageUrl(),
                    'pages' => $pageLinks,
                ],
                'courses' => CourseResource::collection($result),
            ],
            'message' => 'get courses successfully',
            'status' => 200
        ];
    }

    public function getCourseDetails($courseId)
    {
        $course = Course::with(['teacher', 'category', 'tags','subscriptions'])->find($courseId);

        if(!$course || (auth()->user()->role == 'student' && $course->approval_status != 'approved')){
            return [
              'data' => null,
              'message' => 'course not found',
              'status' => 404
            ];
        }
        return [
          'data' => new CourseDetailsResource($course),
          'message' => 'get course details successfully',
          'status' => 200
        ];
    }


    public function createCourse($request)
    {
        $data = $request->except('tags');
        $data['teacher_id'] = auth()->id();
        $data['is_free'] = (is_null($request->price) || $request->price == 0) ? 1 : 0;

        $course = Course::create($data);

        if ($request->filled('tags')) {
            $tagIds = collect($request->tags)->map(function ($tagName) {
                return Tag::firstOrCreate(['tagName' => $tagName])->id;
            })->toArray();

            $course->tags()->sync($tagIds);
        }

        foreach ($request->lessons as $lesson) {
            $lesson['course_id'] = $course->id;
            Lesson::create($lesson);
        }

        $admin = User::query()->where('role','admin')->first();
        NotificationJob::dispatch(
            collect([$admin]),
            'course_review',
            'NEXORA Academy–Course review',
            $course->teacher->username." has added new course: $course->title.",
            $course->id
        );


        return [
            'data' =>[
                'course' => new CourseDetailsResource($course->fresh()),
                'lessons' => LessonResource::collection($course->lessons)
            ] ,
            'message' => ' course created successfully',
            'status' => 201
        ];
    }


    public function updateCourse($request, $course)
    {
        $teacher = auth()->user();
        if ($course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to update this course.',
                'status' => 403
            ];
        }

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
            'is_completed' => $request->is_completed ?? $course->is_completed,
            'image_url' => $request->image_url ?? $course->image_url ,
        ]);


        if ($request->filled('tags')) {
            $tagIds = collect($request->tags)->map(function ($tagName) {
                return Tag::firstOrCreate(['tagName' => $tagName])->id;
            });
            $course->tags()->sync($tagIds);
        }

        if($course->approval_status != 'approved'){
            $course->approval_status = 'pending';
            $course->save();

            $admin = User::query()->where('role','admin')->first();
            NotificationJob::dispatch(
                collect([$admin]),
                'course_review',
                'NEXORA Academy–Course review',
                $course->teacher->username." has added new course: $course->title.",
                $course->id
            );
        }


        return [
            'data' => new CourseDetailsResource($course->fresh()),
            'message' => 'Course updated successfully',
            'status' => 200
        ];
    }


    public function searchCourse($request)
    {
        $search = $request->search_key;

        if(auth()->user()->role == 'teacher'){
            $byTitle = auth()->user()->courses()->where('title', 'LIKE', "%{$search}%")->get();

            $byTag = auth()->user()->courses()->whereHas('tags', function ($query) use ($search) {
                $query->where('tagName', 'LIKE', "%{$search}%");
            })->whereNotIn('id', $byTitle->pluck('id')->filter())->get();

        }

        else{

            $byTitle = Course::where('title', 'LIKE', "%{$search}%")->get();

            $byTag = Course::whereHas('tags', function ($query) use ($search) {
                $query->where('tagName', 'LIKE', "%{$search}%")
                    ->where('approval_status','approved');
            })->whereNotIn('id', $byTitle->pluck('id')->filter())->get();

        }

        $courses = $byTitle->concat($byTag);

        if ($courses->isEmpty()) {
            return [
                'data' => null,
                'message' => 'No thing to show.',
                'status' => 200,
            ];
        }

        if(!$request->is('api/course/title/search') &&
            !auth()->user()->searchHistory()->where('search_key',$search)->exists()
        ){
            SearchHistory::create([
                'user_id' => auth()->user()->id,
                'search_key' => $search,
            ]);
        }

        return [
            'data' =>  CourseResource::collection($courses),
            'search_filter' => $courses,
            'message' => 'Search successfully',
            'status' => 200
        ];
    }




    public function reviewCourse($request,$courseId)
    {
        $course = Course::find($courseId);

        if(!$course){
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }

        if($course->approval_status != 'pending'){
            return [
                'data' => null,
                'message' => 'course has reviewed Already.',
                'status' => 409,
                'notification' => 'notification'
            ];
        }

        $course->approval_status = $request->approval_status;
        $course->rejection_notes = $request->approval_status == 'rejected' ?
        $request->rejection_notes : null;
        $course->save();

        $message = $request->approval_status == 'rejected' ?
            "Your course \"$course->title\" was reviewed and rejected. Please make the necessary changes and resubmit" :
            "Your course \"$course->title\" was reviewed and approved. It's now live on the platform.";

        NotificationJob::dispatch(
            collect([$course->teacher]),
            'course_review',
            'NEXORA Academy–Course review',
            $message,
            $course->id
        );

        if($request->approval_status == 'approved'){

            $students = $course->teacher->followers;

            NotificationJob::dispatch(
                $students,
                'new_course',
                'NEXORA Academy–New Course ',
                $course->teacher->username." has added new course: $course->title.",
                $course->id
            );

        }


        return [
            'data' => new CourseDetailsResource($course->fresh()),
            'message' => 'Course reviewed successfully',
            'status' => 200,
        ];
    }

    public function destroy($courseId)
    {
        $course = Course::query()->find($courseId);

        if (!$course) {
            return [
                'data' => null,
                'message' => 'Course not found',
                'status' => 404
            ];
        }
        Course::query()->where('id', $courseId)->update(['deleted_at'=>now()]);

        return [
            'data' => null,
            'message' => 'Course deleted successfully',
            'status' => 200
        ];
    }

}
