<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AiPlan extends Model
{
    protected $fillable = ['user_id','event_type','city','venue_type','theme','budget','guests','event_date','ai_response','design_image'];
    public function user() { return $this->belongsTo(User::class); }
}