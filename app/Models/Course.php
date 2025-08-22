<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $fillable = [
        'teacher_id',
        'category_id',
        'title',
        'requirements_to_start',
        'description',
        'is_free',
        'price',
        'status',
        'approval_status',
        'rejection_notes',
        'image_url',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }


    public function students()
    {
        return $this->belongsToMany(
            User::class,
            'subscriptions',
            'course_id',
            'student_id'
        );
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }


    public function completedStudents()
    {
        return $this->belongsToMany(
            User::class,
            'completed_courses',
            'course_id',
            'user_id'
        )->withTimestamps();
    }


    public function scopeCompleted($query)
    {
        return $query->where('status', 'complete');
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_free', false);
    }

    public function scopeOfCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeOrderByRating($query, $direction )
    {
        return $query->orderBy('rating', $direction);
    }

    public function scopeOrderBySubscribers($query, $direction )
    {
        return $query->orderBy('subscribers_count', $direction);
    }

    public function scopeOrderByPrice($query, $direction )
    {
        return $query->where('price', '>', 0)->orderBy('price', $direction);

    }

    public function scopeOfTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

}
