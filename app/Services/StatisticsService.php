<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsService
{



    public function teacherCourseStatistics($request)
    {

        $user = auth()->user();
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;
        function courses($year)
       {
           $user = auth()->user();

           $courses = Course::select(
               DB::raw('MONTH(created_at) as month'),
               DB::raw('COUNT(*) as total_courses')
           )
               ->when($user->role != 'admin', fn($q) => $q->where('teacher_id', $user->id))
               ->whereYear('created_at', $year)
               ->groupBy(DB::raw('MONTH(created_at)'))
               ->orderBy(DB::raw('MONTH(created_at)'))
               ->get();

           return $courses;
       }

        $courses = courses($year);
        $coursesInCurrentYear = courses(Carbon::now()->year);


        $currentMonthCourses = $coursesInCurrentYear->firstWhere('month',  $currentMonth)?->total_courses ?? 0;
        $previousMonthCourses = $coursesInCurrentYear->firstWhere('month',  $previousMonth)?->total_courses ?? 0;


        if ($previousMonthCourses > 0) {
            $changePercentage = (($currentMonthCourses - $previousMonthCourses) / $previousMonthCourses) * 100;
        } else {
            $changePercentage = $currentMonthCourses > 0 ? 100 : 0;
        }

        return [
            'data' => [
                'year' => $year,
                'statistics' => $courses,
                'total_value_in_this_year' => $courses->sum('total_courses'),
                'total_value' =>$user->role =='teacher' ?auth()->user()->courses()->count():Course::query()->count(),
                'current_month_courses' => $currentMonthCourses,
                'previous_month_courses' => $previousMonthCourses,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get courses statistics successfully',
            'status' => 200
        ];
    }



    public function teacherEarningsStatistics($request)
    {
        $user = auth()->user();
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;

        function earnings($year)
        {
            $user = auth()->user();
            $earnings = Subscription::select(
                DB::raw('MONTH(subscribed_at) as month'),
                $user->role == 'teacher' ? DB::raw('SUM(teacher_earning) as total_earning') :
                    DB::raw('SUM(platform_earning) as total_earning')

            )
                ->whereYear('subscribed_at', $year)
                ->when($user->role == 'teacher', function ($q) use ($user) {
                    $q->whereHas('course', function ($q) use ($user) {
                        $q->where('teacher_id', $user->id);
                    });
                })
                ->groupBy(DB::raw('MONTH(subscribed_at)'))
                ->orderBy(DB::raw('MONTH(subscribed_at)'))
                ->get();
            return $earnings;
        }

        $earnings = earnings($year);
        $earningsInCurrentYear = earnings(Carbon::now()->year);


        $currentMonthEarning = $earningsInCurrentYear->firstWhere('month',  $currentMonth)?->total_earning ?? 0;
        $previousMonthEarning = $earningsInCurrentYear->firstWhere('month', $previousMonth)?->total_earning ?? 0;


        if ($previousMonthEarning > 0) {
            $changePercentage = (($currentMonthEarning - $previousMonthEarning) / $previousMonthEarning) * 100;
        } else {
            $changePercentage = $currentMonthEarning > 0 ? 100 : 0;
        }

        $totalEarning = $user->role == 'admin' ? Subscription::query()->sum('platform_earning'):
        Subscription::whereHas('course', function ($q) use ($user) {
            $q->where('teacher_id', $user->id);
        })->sum('teacher_earning');

        return [
            'data' => [
                'year' => $year,
                'statistics' => $earnings,
                'total_value_in_this_year' => round($earnings->sum('total_earning'), 2),
                'total_value' => round($totalEarning, 2),
                'current_month_earning' => round($currentMonthEarning, 2),
                'previous_month_earning' => round($previousMonthEarning, 2),
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get earnings statistics successfully',
            'status' => 200
        ];
    }



    public function teacherLessonStatistics($request)
    {

        $user = auth()->user();
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;

        function lessons($year)
        {
            $user = auth()->user();

            $lessons = Lesson::select(
                DB::raw('MONTH(lessons.created_at) as month'),
                DB::raw('COUNT(*) as total_lessons')
            )
                ->whereYear('lessons.created_at', $year)
                ->when($user->role == 'teacher', function ($q) use ($user) {
                    $q->whereHas('course', function ($q) use ($user) {
                        $q->where('teacher_id', $user->id);
                    });
                })
                ->groupBy(DB::raw('MONTH(lessons.created_at)'))
                ->orderBy(DB::raw('MONTH(lessons.created_at)'))
                ->get();

            return $lessons;
        }

        $lessons = lessons($year);
        $lessonsInCurrentYear = lessons(Carbon::now()->year);


        $currentMonthLessons = $lessonsInCurrentYear->firstWhere('month',  $currentMonth)?->total_lessons ?? 0;
        $previousMonthLessons = $lessonsInCurrentYear->firstWhere('month',  $previousMonth)?->total_lessons ?? 0;

        if ($previousMonthLessons > 0) {
            $changePercentage = (($currentMonthLessons - $previousMonthLessons) / $previousMonthLessons) * 100;
        } else {
            $changePercentage = $currentMonthLessons > 0 ? 100 : 0;
        }


        $totalLessons = $user->role == 'admin' ? Lesson::query()->count() :
            Lesson::query()->whereHas('course', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })->count();

        return [
            'data' => [
                'year' => $year,
                'statistics' => $lessons,
                'total_value_in_this_year' => $lessons->sum('total_lessons'),
                'total_value' => $totalLessons,
                'current_month_lessons' => $currentMonthLessons,
                'previous_month_lessons' => $previousMonthLessons,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get lessons statistics successfully',
            'status' => 200
        ];
    }






    public function teacherFollowersStatistics($request)
    {
        $teacherId = auth()->id();
        $year = $request->year ?? Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;

        function followers($year)
        {
            $teacherId = auth()->id();
            $followers = DB::table('follows')
                ->select(
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('COUNT(*) as total_followers')
                )
                ->where('followed_id', $teacherId)
                ->whereYear('created_at', $year)
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->orderBy(DB::raw('MONTH(created_at)'))
                ->get();

            return $followers;
        }

        $followers = followers($year);
        $followersInCurrentYear = followers(Carbon::now()->year);


        $currentMonthFollowers = $followersInCurrentYear->firstWhere('month',  $currentMonth)?->total_followers ?? 0;
        $previousMonthFollowers = $followersInCurrentYear->firstWhere('month',  $previousMonth)?->total_followers ?? 0;

        if ($previousMonthFollowers > 0) {
            $changePercentage = (($currentMonthFollowers - $previousMonthFollowers) / $previousMonthFollowers) * 100;
        } else {
            $changePercentage = $currentMonthFollowers > 0 ? 100 : 0;
        }

        return [
            'data' => [
                'year' => $year,
                'statistics' => $followers,
                'total_value_in_this_year' => $followers->sum('total_followers'),
                'total_value' => DB::table('follows')->where('followed_id', $teacherId)->count(),
                'current_month_followers' => $currentMonthFollowers,
                'previous_month_followers' => $previousMonthFollowers,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get followers statistics successfully',
            'status' => 200
        ];
    }





    public function usersStatistics($request)
    {

        $teaches = $request->input('teachers');
        $students = $request->input('students');
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;

        function users($request,$year)
        {
            $teaches = $request->input('teachers');
            $students = $request->input('students');
            $users = User::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total_users')
            )
                ->when($teaches ,fn($q) => $q->where('role','teacher'))
                ->when($students ,fn($q) => $q->where('role','student'))
                ->whereYear('created_at', $year)
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->orderBy(DB::raw('MONTH(created_at)'))
                ->get();

            return $users;
        }

        $users =users($request,$year);
        $usersInCurrentYear =users($request,Carbon::now()->year);



        $currentMonthUsers = $usersInCurrentYear->firstWhere('month',  $currentMonth)?->total_users ?? 0;
        $previousMonthUsers = $usersInCurrentYear->firstWhere('month',  $previousMonth)?->total_users ?? 0;


        if ($previousMonthUsers > 0) {
            $changePercentage = (($currentMonthUsers - $previousMonthUsers) / $previousMonthUsers) * 100;
        } else {
            $changePercentage = $currentMonthUsers > 0 ? 100 : 0;
        }

        $totalUsers = User::query()
            ->when($teaches ,fn($q) => $q->where('role','teacher'))
            ->when($students ,fn($q) => $q->where('role','student'))
            ->count();

        return [
            'data' => [
                'year' => $year,
                'statistics' => $users,
                'total_value_in_this_year' => $users->sum('total_users'),
                'total_value' =>$totalUsers,
                'current_month_courses' => $currentMonthUsers,
                'previous_month_courses' => $previousMonthUsers,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get courses statistics successfully',
            'status' => 200
        ];
    }

    public function categoriesStatistics($request)
    {

        $year = $request->input('year');

        $statistics = DB::table('categories as c')
            ->select('c.name',DB::raw('COUNT(DISTINCT uc.user_id) as total_users'),DB::raw('COUNT(DISTINCT co.id) as total_courses'))
            ->leftJoin('user_category as uc', 'uc.category_id', '=', 'c.id')
            ->leftJoin('courses as co', 'co.category_id', '=', 'c.id')
            ->when($year, function ($query) use ($year) {
                $query->whereYear('uc.created_at', $year);
                $query->whereYear('co.created_at', $year);
            })
            ->groupBy('c.name')->get();


        return [
            'data' => $statistics,
            'message' => 'get categories statistics successfully',
            'status' => 200
        ];
    }



    public function subscriptionStatistics($request)
    {

        $date = $request->date ?? now()->toDateString();

        $subscriptions = Subscription::with(['student', 'course.teacher'])
            ->whereDate('subscribed_at', $date)->latest()
            ->get();

        $data = [];
        $totalPlatformEarnings = 0;

        foreach ($subscriptions as $sub) {
            $data[] = [
                'time'=> Carbon::parse($sub->subscribed_at)->format('H:i:s'),
                'student'   => [
                    'id' => $sub->student->id,
                    'username' => $sub->student->username
                ],
                'teacher'   => [
                    'id' => $sub->course->teacher->id,
                    'username' => $sub->course->teacher->username
                ],
                'course' => [
                    'id' => $sub->course->id,
                    'title' => $sub->course->title,
                ],
                'amount'         => $sub->amount,
                'teacher_earning'  => $sub->teacher_earning,
                'platform_earning' => $sub->platform_earning,
            ];
            $totalPlatformEarnings += $sub->platform_earning;
        }

        if (empty($data)) {
            return [
                'data' => null,
                'message' => 'no thing to show',
                'status' => 200
            ];
        }


        return [
            'data' => [
                'date' => $date,
                'total_subscriptions' => count($data),
                'total_platform_earnings' => round($totalPlatformEarnings,2),
                'Statistics' => $data,
            ],
            'message' => 'get subscription statistics successfully',
            'status' => 200
        ];
    }
}
