<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
class JobApplication extends Model
{
    /** @use HasFactory<\Database\Factories\JobApplicationFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'job_applications';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'status',
        'aiGeneratedScore',
        'aiGeneratedFeedback',
        'userId',
        'jobVacancyId',
        'resumeId'
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    // Define relationship to JobVacancy
    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'jobVacancyId', 'id');
    }

    // Define relationship to User
    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    // Define relationship to Resume
    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resumeId', 'id');
    }
}