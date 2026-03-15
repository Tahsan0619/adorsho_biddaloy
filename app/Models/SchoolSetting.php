<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name', 'school_name_bn', 'school_code', 'eiin_number', 'logo',
        'building_image', 'address', 'thana', 'district', 'phone', 'email',
        'website', 'established_year', 'head_teacher_id', 'mission', 'vision',
        'history', 'google_map_embed', 'sms_api_key', 'sms_sender_id',
        'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password',
        'primary_color', 'currency',
    ];

    public function headTeacher()
    {
        return $this->belongsTo(Teacher::class, 'head_teacher_id');
    }

    public static function get()
    {
        return cache()->rememberForever('school_settings', function () {
            return static::first();
        });
    }

    public static function clearCache()
    {
        cache()->forget('school_settings');
    }
}
