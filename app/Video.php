<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title', 'description', 'video_file','user_id','background','ask_question','video_image',
    ];

    public function Owner()
    {
        return $this->hasOne('App\User','id','user_id');
    }

    public function isSubmittedByMentor($mentorId)
    {
        return \App\VideoComment::where('video_id', $this->id)
            ->where('user_id', $mentorId)
            ->where('status', '1')
            ->exists();
    }

    public function hasCommentsByMentor($mentorId)
    {
        return \App\VideoComment::where('video_id', $this->id)
            ->where('user_id', $mentorId)
            ->exists();
    }

    public function getMentorReviewStatus($mentorId)
    {
        if ($this->isSubmittedByMentor($mentorId)) {
            return 'submitted';
        }
        if ($this->hasCommentsByMentor($mentorId)) {
            return 'draft';
        }
        return 'not_reviewed';
    }
}
