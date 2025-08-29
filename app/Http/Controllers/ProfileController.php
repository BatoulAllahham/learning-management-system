<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetUserProfile;
use App\Http\Requests\Profile\CreateProfileRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\OuterProfileResource;
use App\Http\Resources\ProfilesResource;
use App\Http\Resources\UserResource;
use App\Models\Profile;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Throwable;


class ProfileController extends Controller
{
    use ApiResponse;

//    public function createProfile(CreateProfileRequest $createProfileRequest): JsonResponse
//    {
//        $data = [];
//        try {
//            /** @var User $user */
//            $user = auth()->user();
//
//            $validatedData = $createProfileRequest->validated();
//            $validatedData['user_id'] = $user->id;
//
//            $profile = Profile:: create($validatedData);
//            return $this->apiResponse($data, 'created successfully', 201);
//
//        } catch (Throwable $throwable) {
//            return $this->apiResponse(null, $throwable->getMessage(), 500);
//
//        }
//
//    }

    public function updateProfile(UpdateProfileRequest $updateProfileRequest): JsonResponse
    {
        try {
            /** @var User $user */
            $user = auth()->user();
            $profile = $user->profile;
            $user->update($updateProfileRequest->validated());
            $profile->update($updateProfileRequest->validated());
            return $this->apiResponse(
                new ProfilesResource($profile),
                'Updated profile successfully',
                200
            );
        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);
        }

    }

    public function searchProfile(Request $request): JsonResponse
    {

        $input = $request->input('input_data');

        $profiles = Profile::query()
            ->where(function (Builder $query) use ($input) {
                $query->where('bio', 'LIKE', "%{$input}%")
                    ->orWhereHas('user', function (Builder $q) use ($input) {
                        $q->where('username', 'LIKE', "%{$input}%");
                    });
            })
            ->whereHas('user', function (Builder $q) {
                $q->where('role', '!=', 'admin');
            })
            ->with('user')
            ->get();

        return response()->json([
            'profiles' => OuterProfileResource::collection($profiles)
        ]);

    }


    public function getUserProfile(GetUserProfile $request): JsonResponse
    {
        $userId = $request->validated('user_id');
        /** @var User|null $user */
        $user = User::with(['profile', 'categories'])
            ->withCount(['posts', 'courses'])
            ->find($userId);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        /** @var Profile|null $profile */
        $profile = $user->profile()->with('user.categories')->first();
        if (!$profile) {
            return response()->json(['message' => 'Profile not found for this user'], 404);
        }
        return $this->apiResponse(
            ['profile' => new ProfilesResource($profile)],
            'User profile retrieved successfully.',
            200
        );
    }

    public function getMyProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        $profile = $user->profile()->with('user.categories')->first();

        if (!$profile) {
            return response()->json(['message' => 'Profile not found for this user'], 404);
        }
        return $this->apiResponse(
            ['profile' => new ProfilesResource($profile)],
            'User profile retrieved successfully.',
            200
        );
    }



    public function profiles(Request $request)
    {
        $subscribersCourseId =$request->input('subscribers_course_id');
        $ratingsCourseId = $request->input('ratings_course_id');
        $viewsLessonId = $request->input('views_lesson_id');
        $likesLessonId = $request->input('likes_lesson_id');
        $likesPostId = $request->input('likes_post_id');
        $likesCommentId = $request->input('likes_comment_id');
        $teachers = $request->input('teachers');
        $students = $request->input('students');
        $studentsCompletedCourseId = $request->input('students_completed_course_id');
        $orderBy = $request->input('order_by');
        $onlyBanned = $request->input('only_banned');


        $users = User::query()
            ->when($subscribersCourseId, function ($query) use ($subscribersCourseId) {
                $query->whereHas('subscriptions', fn($query) => $query->where('course_id', $subscribersCourseId));
            })
            ->when($ratingsCourseId, function ($query) use ($ratingsCourseId) {
                $query->whereHas('ratings', fn($query) => $query->where('course_id', $ratingsCourseId))
                    ->with(['ratings','ratingCourses']);
            })
            ->when($viewsLessonId, function ($query) use ($viewsLessonId) {
                $query->whereHas('viewLesson', fn($query) => $query->where('lesson_id', $viewsLessonId));
            })
            ->when($studentsCompletedCourseId, function ($query) use ($studentsCompletedCourseId) {
                $query->whereHas('completedCourses', fn($query) => $query->where('course_id', $studentsCompletedCourseId));
            })
            ->when($likesLessonId, function ($query) use ($likesLessonId) {
                $query->whereHas('likes', fn($query) => $query->where('likeable_type','App\Models\Lesson')
                    ->where('likeable_id',$likesLessonId));
            })
            ->when($likesPostId, function ($query) use ($likesPostId) {
                $query->whereHas('likes', fn($query) => $query->where('likeable_type','App\Models\Post')
                    ->where('likeable_id',$likesPostId));
            })
            ->when($likesCommentId, function ($query) use ($likesCommentId) {
                $query->whereHas('likes', fn($query) => $query->where('likeable_type','App\Models\Comment')
                    ->where('likeable_id',$likesCommentId));
            })
            ->when($teachers, fn($q) => $q->where('role', 'teacher'))
            ->when($students, fn($q) => $q->where('role', 'student'))
            ->when($orderBy, fn($q) => $q->orderBy('created_at', $orderBy))
            ->when($onlyBanned == 1 && auth()->user()->role=='admin', fn($q) => $q->whereNotNull('isBanned'))
            ->when($onlyBanned == 0 && auth()->user()->role=='admin', fn($q) => $q->whereNull('isBanned'))
            ->when(auth()->user()->role!='admin', fn($q) => $q->where('isBanned',null)->where('role','!=','admin'))
            ->with('profile')
            ->where('role','!=','admin')
            ->paginate(250);


        $startPage = max(1, $users->currentPage() - 5);
        $endPage = min($users->lastPage(), $startPage + 9);
        $startPage = max(1, $endPage - 9);

        $pageLinks = [];
        for($i = $startPage; $i <= $endPage; $i++){
            $pageLinks[] = [
                'page' => $i,
                'url' => $users->url($i)
            ];
        }


        if($users->isEmpty()){
            return [
                'data' => null,
                'message' => 'No users to display.',
                'status' => 200
            ];
        }

        return $this->apiResponse(
             [
                 'pagination' => [
                     'current_page' => $users->currentPage(),
                     'prev_page'=> $users->previousPageUrl(),
                     'next_page'=> $users->nextPageUrl(),
                     'pages' => $pageLinks,
                 ],
                'users'=> OuterProfileResource::collection($users->pluck('profile')),
             ],
            'Get user profiles successfully.',
            200
        );
    }




}

