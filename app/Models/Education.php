<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Profile;

class Education extends Model
{
    /**
     * Table Name
     */

    protected $table = 'educations';

    /**
     * Mass Assignable Fields
     */

    protected $fillable = [

        'profile_id',
        'certificate_name',
        'institute_name',
        'completion_year',
        'certificate_file'
    ];

    /**
     * Education belongs to Profile
     */

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}