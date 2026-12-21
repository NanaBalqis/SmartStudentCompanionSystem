<?php

namespace App\Models;

use CodeIgniter\Model;

class StressRecordModel extends Model
{
    protected $table = 'stress_records';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'study_hours',
        'extracurricular_hours',
        'sleep_hours',
        'social_hours',
        'physical_activity_hours',
        'gpa',
        'stress_level',
        'confidence',
        'advice'
    ];

    protected $useTimestamps = false;
}