<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\JsonResponse;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'fcm_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function routeNotificationForFcm()
    {
        return $this->fcm_token;
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'student_id');
    }


    public function subscribedCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'subscriptions',
            'student_id',
            'course_id'
        )->withTimestamps();
    }

    public function favoriteCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'favorites',
            'student_id',
            'course_id'
        )->withTimestamps();
    }

    public function watchLaterCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'watch_laters',
            'student_id',
            'course_id'
        )->withTimestamps();
    }

    public function ratingCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'ratings',
            'student_id',
            'course_id'
        )->withTimestamps();
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'student_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function searchHistory()
    {
        return $this->hasMany(SearchHistory::class, 'user_id');
    }


    public function viewLesson()
    {
        return $this->belongsToMany(
            Lesson::class,
            'views',
            'user_id',
            'lesson_id'
        )->withTimestamps();
    }


    public function completedCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'completed_courses',
            'user_id',
            'course_id'
        )->withTimestamps();
    }


//    public function certificates()
//    {
//        return $this->belongsToMany(
//            Certificate::class,
//            'certificates',
//            'user_id',
//            'course_id'
//        )->withTimestamps();
//    }
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }













    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'user_category')
            ->using(UserCategory::class)
            ->withTimestamps();
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'user_id','id');
    }


    public function blocks(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'blocks',
            'blocking_user_id',
            'blocked_user_id'
        )->withTimestamps();
    }



    public function blockedBy(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'blocks',
            'blocking_user_id',
            'blocked_user_id'
        )->withTimestamps();
    }

    public function hasBlocked(User $otherUser): bool
    {
        return $this->blocks()->where('blocked_user_id', $otherUser->id)->exists();
    }

    public function isBlockedBy(User $otherUser): bool
    {
        return $this->blockedBy()->where('blocking_user_id', $otherUser->id)->exists();
    }

    public function followings() : BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'follower_id',
            'followed_id'
        )->withTimestamps();
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'followed_id',
            'follower_id'
        )->withTimestamps();
    }

    public function isFollowing(User $otherUser): bool
    {
        return $this->followings()->where('followed_id', $otherUser->id)->exists();
    }

    /**
     * Check if this user is followed by another specific user.
     */
    public function isFollowedBy(User $otherUser): bool
    {
        return $this->followers()->where('follower_id', $otherUser->id)->exists();
    }


    public function reports() : HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function contactUsMessages() : HasMany
    {
        return $this->hasMany(ContactUsMessage::class);
    }


    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }


}
