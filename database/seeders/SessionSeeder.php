<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sessions')->insertOrIgnore([
            [
                'id' => '2E6lkmlXHLCLgNcOutyE0a12AnbFbrQwpP0pfRqH',
                'user_id' => NULL,
                'ip_address' => '127.0.0.1',
                'user_agent' => '',
                'payload' => 'eyJfdG9rZW4iOiJpbFk4TkpYaG5Nd1hySHlwWFRQOE92blcyOU4xbVczbzRhcnR3TThBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',
                'last_activity' => 1782100843,
            ],
            [
                'id' => 'TBIpJzL2A7P0fhXTFBGNokdQWKNwlIuIfOjAzCM7',
                'user_id' => NULL,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36',
                'payload' => 'eyJfdG9rZW4iOiIwUGJHbmU0WmJSOHJZQlR0dEdaMWxiZ3dxaUxObHJsdlBkYk9VTDJ5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',
                'last_activity' => 1782100876,
            ],
        ]);
    }
}
