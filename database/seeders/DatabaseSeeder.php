<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Voter;
use App\Models\Candidate;
use App\Models\Election;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo roles
        $superAdminRole = Role::create([
            'name' => 'super_admin',
            'display_name' => 'Super Admin',
            'description' => 'Toàn quyền hệ thống',
        ]);

        $adminRole = Role::create([
            'name' => 'admin',
            'display_name' => 'Admin',
            'description' => 'Quản lý ứng viên và cuộc bầu cử',
        ]);

        $voterRole = Role::create([
            'name' => 'voter',
            'display_name' => 'Voter',
            'description' => 'Cử tri bỏ phiếu',
        ]);

        // Tạo permissions
        $permissions = [
            'dashboard.view',
            'users.manage',
            'admins.manage',
            'voters.view',
            'voters.create',
            'voters.update',
            'voters.delete',
            'candidates.view',
            'candidates.create',
            'candidates.update',
            'candidates.delete',
            'elections.view',
            'elections.create',
            'elections.update',
            'elections.delete',
            'votes.cast',
            'votes.history',
            'results.view',
            'blockchain.view',
            'blockchain.verify',
            'reports.export',
        ];

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
                'display_name' => ucfirst(str_replace('.', ' ', $permission)),
                'description' => ucfirst(str_replace('.', ' ', $permission)),
            ]);
        }

        // Gán tất cả permissions cho super_admin
        $superAdminRole->permissions()->sync(
            Permission::pluck('id')
        );

        // Gán permissions cho admin
        $adminPermissions = Permission::whereIn('name', [
            'candidates.view',
            'candidates.create',
            'candidates.update',
            'candidates.delete',
            'elections.view',
            'elections.create',
            'elections.update',
            'elections.delete',
            'results.view',
            'blockchain.view',
        ])->pluck('id');

        $adminRole->permissions()->sync($adminPermissions);

        // Gán permissions cho voter
        $voterPermissions = Permission::whereIn('name', [
            'votes.cast',
            'votes.history',
        ])->pluck('id');

        $voterRole->permissions()->sync($voterPermissions);

        // Tạo Super Admin user
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@voting.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]);
        $superAdminUser->roles()->attach($superAdminRole->id);

        // Tạo Admin user
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@voting.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]);
        $adminUser->roles()->attach($adminRole->id);

        // Tạo sample candidates
        $candidates = [];
        for ($i = 1; $i <= 5; $i++) {
            $candidates[] = Candidate::create([
                'candidate_code' => 'CAND' . sprintf('%03d', $i),
                'full_name' => 'Ứng viên số ' . $i,
                'party_name' => 'Đảng ' . chr(64 + $i),
                'description' => 'Mô tả ứng viên số ' . $i,
                'manifesto' => 'Chương trình ứng viên số ' . $i,
            ]);
        }

        // Tạo sample election
        $election = Election::create([
            'title' => 'Cuộc bầu cử Tổng thống 2026',
            'description' => 'Cuộc bầu cử tổng thống lần thứ nhất năm 2026',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(14),
            'status' => 'open',
            'created_by' => $adminUser->id,
        ]);

        // Thêm candidates vào election
        foreach ($candidates as $candidate) {
            $election->candidates()->attach($candidate->id);
        }

        // Tạo sample voters
        for ($i = 1; $i <= 10; $i++) {
            $user = User::create([
                'name' => 'Voter ' . $i,
                'email' => 'voter' . $i . '@voting.com',
                'password' => bcrypt('password123'),
                'email_verified_at' => now(),
            ]);
            $user->roles()->attach($voterRole->id);

            Voter::create([
                'user_id' => $user->id,
                'voter_code' => 'VOTER' . sprintf('%03d', $i),
                'full_name' => 'Cử tri số ' . $i,
                'email' => 'voter' . $i . '@voting.com',
                'phone' => '0901234567' . sprintf('%03d', $i),
                'birthday' => now()->subYears(30 + $i),
                'address' => 'Địa chỉ cử tri ' . $i,
                'status' => 'active',
            ]);
        }
    }
}