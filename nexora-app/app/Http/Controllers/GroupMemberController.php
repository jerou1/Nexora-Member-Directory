<?php
namespace App\Http\Controllers;
use App\Models\GroupMember;
use Illuminate\Http\Request;
class GroupMemberController extends Controller {
    public function index(Request $request) {
        $q = $request->validate(['q'=>'nullable|string|max:100','course'=>'nullable|string|max:100']);
        $members = GroupMember::query()->when($q['q'] ?? null, function($query,$term) {
            $query->where(function($sub) use ($term) { $sub->where('fullname','like','%'.$term.'%')->orWhere('email','like','%'.$term.'%')->orWhere('role','like','%'.$term.'%'); });
        })->when($q['course'] ?? null, fn($query,$course)=>$query->where('course',$course))->latest('id')->get();
        $courses = GroupMember::select('course')->distinct()->orderBy('course')->pluck('course');
        $stats = [GroupMember::count(), GroupMember::where('role','Leader')->count(), $courses->count()];
        return view('dashboard', compact('members','courses','stats'));
    }
    private function fields(Request $request) {  $data = $request->validate(['fullname'=>'required|string|max:120','age'=>'required|integer|min:1|max:120','email'=>'required|email|max:255','course'=>'required|string|max:100','role'=>'required|string|max:100','photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','bio'=>'nullable|string|max:1000','photo_url'=>'nullable|url:http,https|max:2048','facebook_url'=>'nullable|url:http,https|max:2048','github_url'=>'nullable|url:http,https|max:2048','linkedin_url'=>'nullable|url:http,https|max:2048']);
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $name = \Illuminate\Support\Str::uuid().'.'.$file->extension();
            $file->move(public_path('member-photos'), $name);
            $data['photo_url'] = '/member-photos/'.$name;
        } elseif (empty($data['photo_url']) && $request->input('keep_photo') === '1') { unset($data['photo_url']); }
        return $data;
    }
    public function create() { return view('member', ['member'=>new GroupMember]); }
    public function store(Request $request) { GroupMember::create($this->fields($request)); return redirect()->route('dashboard')->with('success','Member added successfully.'); }
    public function edit(GroupMember $group_member) { return view('member',['member'=>$group_member]); }
    public function update(Request $request, GroupMember $group_member) { $group_member->update($this->fields($request)); return redirect()->route('dashboard')->with('success','Member updated successfully.'); }
    public function destroy(GroupMember $group_member) { $group_member->delete(); return redirect()->route('dashboard')->with('success','Member removed successfully.'); }
}
