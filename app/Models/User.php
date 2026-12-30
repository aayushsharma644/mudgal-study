<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'college_or_city',
        'parent_phone',
        'password',
        'provider',
        'provider_id',
        'plan_type',
        'plan_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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
            'plan_expires_at' => 'datetime',
        ];
    }

    /* START: transactions - Payment gateway transaction history for this user */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class)->latest();
    }
    /* END: transactions */

    /* START: isPro - Determine whether the user currently holds an active Pro plan */
    public function isPro(): bool
    {
        if ($this->plan_type !== 'pro') {
            return false;
        }

        return $this->plan_expires_at === null || $this->plan_expires_at->isFuture();
    }
    /* END: isPro */

    /* START: student / teacher / admin - Dedicated 1:1 role table relationships */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }
    /* END: student / teacher / admin */

    /* START: isAdmin - Single source of truth from dedicated admins table */
    public function isAdmin(): bool
    {
        if ($this->relationLoaded('admin')) {
            return (bool) ($this->admin?->is_active ?? false);
        }

        return $this->admin()->where('is_active', true)->exists();
    }
    /* END: isAdmin */

    /* START: hasTeacherRole - Check strictly whether user has an active row in teachers table */
    public function hasTeacherRole(): bool
    {
        if ($this->relationLoaded('teacher')) {
            return ($this->teacher?->status ?? null) === 'active';
        }

        return $this->teacher()->where('status', 'active')->exists();
    }
    /* END: hasTeacherRole */

    /* START: isTeacher - Strictly checks active teachers table ONLY (zero role overlap with Admin/Student) */
    public function isTeacher(): bool
    {
        return $this->hasTeacherRole();
    }
    /* END: isTeacher */

    /* START: isStudent - Strictly checks active students table ONLY */
    public function isStudent(): bool
    {
        if ($this->relationLoaded('student')) {
            return ($this->student?->status ?? null) === 'active';
        }

        return $this->student()->where('status', 'active')->exists();
    }
    /* END: isStudent */

    /* START: learningProfile - One-to-one personalized AI professor configuration */
    public function learningProfile(): HasOne
    {
        return $this->hasOne(UserLearningProfile::class);
    }
    /* END: learningProfile */

    /* START: courses - One-to-many courses created by this learner */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->latest();
    }
    /* END: courses */

    /* START: syllabusTopics - Access all syllabus topics across the user's courses */
    public function syllabusTopics(): HasManyThrough
    {
        return $this->hasManyThrough(
            SyllabusTopic::class,
            Course::class,
            'user_id',
            'course_id'
        );
    }
    /* END: syllabusTopics */

    /* START: hasCompletedOnboarding - Determine whether the learner has set up a learning profile */
    public function hasCompletedOnboarding(): bool
    {
        return $this->learningProfile()->exists();
    }
    /* END: hasCompletedOnboarding */
}
