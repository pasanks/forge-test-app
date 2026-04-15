<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $tasks = [
            ['title' => 'Set up AWS EC2 instance', 'description' => 'Provision a new EC2 instance for the production environment.', 'priority' => 'high', 'status' => 'completed', 'due_date' => '2026-04-10'],
            ['title' => 'Configure Laravel Forge', 'description' => 'Connect Forge to AWS and configure the server with PHP, MySQL, and Nginx.', 'priority' => 'high', 'status' => 'in_progress', 'due_date' => '2026-04-16'],
            ['title' => 'Set up SSL certificate', 'description' => 'Enable HTTPS using Let\'s Encrypt via Forge.', 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-04-18'],
            ['title' => 'Configure database backups', 'description' => 'Set up automated daily MySQL backups in Forge.', 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-04-20'],
            ['title' => 'Deploy application', 'description' => 'Push the codebase and run the first deployment via Forge.', 'priority' => 'high', 'status' => 'pending', 'due_date' => '2026-04-17'],
            ['title' => 'Write project documentation', 'description' => 'Document the setup process and API endpoints.', 'priority' => 'low', 'status' => 'pending', 'due_date' => '2026-04-25'],
            ['title' => 'Set up monitoring', 'description' => 'Configure server health monitoring and alerting.', 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-04-22'],
            ['title' => 'Performance testing', 'description' => 'Run load tests to ensure the app handles expected traffic.', 'priority' => 'low', 'status' => 'pending', 'due_date' => '2026-04-28'],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
