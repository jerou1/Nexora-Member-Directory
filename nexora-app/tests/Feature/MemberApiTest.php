<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\GroupMember;
class MemberApiTest extends TestCase {
 use RefreshDatabase;
 public function test_public_directory(): void {
  GroupMember::create(['fullname'=>'Test Member','age'=>21,'email'=>'private@example.test','course'=>'BSIT','role'=>'Leader']);
  $this->getJson('/api/members')->assertOk()->assertJsonPath('0.fullname','Test Member')->assertJsonMissingPath('0.email')->assertJsonMissingPath('0.age');
 }
}
