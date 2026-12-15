<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\GroupMember;
use Illuminate\Http\Request;
class MemberController extends Controller {
 private function present(GroupMember $member) { $data=$member->toArray(); if ($member->photo_url && str_starts_with($member->photo_url,'/member-photos/')) $data['photo_url']=url($member->photo_url); return $data; }
 private function fields(Request $request) { return $request->validate(['fullname'=>'required|string|max:120','age'=>'required|integer|min:1|max:120','email'=>'required|email|max:255','course'=>'required|string|max:100','role'=>'required|string|max:100','bio'=>'nullable|string|max:1000','facebook_url'=>'nullable|url:http,https|max:2048','github_url'=>'nullable|url:http,https|max:2048','linkedin_url'=>'nullable|url:http,https|max:2048']); }
 public function index() { return response()->json(GroupMember::orderBy('fullname')->get()->map(fn($m)=>$this->present($m))); }
 public function show(GroupMember $member) { return response()->json($this->present($member)); }
 public function store(Request $request) { return response()->json($this->present(GroupMember::create($this->fields($request))),201); }
 public function update(Request $request, GroupMember $member) { $member->update($this->fields($request)); return response()->json($this->present($member)); }
 public function destroy(GroupMember $member) { $member->delete(); return response()->json(['message'=>'Member deleted']); }
}
