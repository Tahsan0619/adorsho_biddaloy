<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisciplineRecord extends Model
{
    protected $fillable = [
        'student_id', 'incident_date', 'incident_type', 'severity', 'description',
        'action_taken', 'reported_by', 'reviewed_by', 'parent_notified',
        'parent_notified_at', 'follow_up_date', 'status',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date', 'parent_notified' => 'boolean',
            'parent_notified_at' => 'datetime', 'follow_up_date' => 'date',
        ];
    }

    public function student() { return $this->belongsTo(Student::class); }
}
