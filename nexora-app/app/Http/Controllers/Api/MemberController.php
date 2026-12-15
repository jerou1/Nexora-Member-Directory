<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\GroupMember;
class MemberController extends Controller {
 public function index() { return response()->json(GroupMember::query()->select(['id','fullname','role','course','bio','photo_url','facebook_url','github_url','linkedin_url'])->orderBy('fullname')->get()->map(function ($member) { if ($member->photo_url && str_starts_with($member->photo_url, '/member-photos/')) $member->photo_url = url($member->photo_url); return $member; })); }
}
