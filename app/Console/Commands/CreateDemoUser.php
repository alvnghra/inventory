<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateDemoUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:demo-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat user demo admin dan staff untuk keperluan testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Create admin demo user
        $adminExists = User::where('username', 'admin')->exists();
        
        if (!$adminExists) {
            User::create([
                'username' => 'admin',
                'email' => 'admin@example.com',
                'full_name' => 'Administrator Demo',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('admin123'),
            ]);
            
            $this->info('Admin demo user created successfully.');
        } else {
            $this->info('Admin demo user already exists.');
        }
        
        // Create staff demo user
        $staffExists = User::where('username', 'staff')->exists();
        
        if (!$staffExists) {
            User::create([
                'username' => 'staff',
                'email' => 'staff@example.com',
                'full_name' => 'Staff Demo',
                'role' => 'staff',
                'is_active' => true,
                'password' => Hash::make('staff123'),
            ]);
            
            $this->info('Staff demo user created successfully.');
        } else {
            $this->info('Staff demo user already exists.');
        }
        
        return Command::SUCCESS;
    }
}
