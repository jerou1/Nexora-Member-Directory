<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GroupMember extends Model {
    protected $fillable = ['fullname','age','email','course','role','bio','photo_url','facebook_url','github_url','linkedin_url'];
}
