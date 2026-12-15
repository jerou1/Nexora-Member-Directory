<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\GroupMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(['email'=>'admin@nexora.test'],['name'=>'Nexora Admin','password'=>Hash::make('Nexora123!')]);
        foreach ([['Alex Rivera',21,'BSIT','Leader'],['Sam Cruz',20,'BSIT','Developer'],['Jamie Santos',22,'BSCS','Designer'],['Morgan Reyes',21,'BSIS','Member'],['Taylor Lim',20,'BSIT','Researcher']] as [$name,$age,$course,$role]) {
            GroupMember::firstOrCreate(['email'=>strtolower(str_replace(' ','.',$name)).'@example.test'],['fullname'=>$name,'age'=>$age,'course'=>$course,'role'=>$role]);
        }
    }
}
