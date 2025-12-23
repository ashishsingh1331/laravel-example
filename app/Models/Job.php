<?php
namespace App\Models;

class Job {
    public static function all():array {
        return [
            [
                'title' => 'Frontend Developer',
                'location' => 'Remote',
                'type' => 'Full-time',
                'id' => 1,
            ],
            [
                'title' => 'Backend Developer',
                'location' => 'New York, NY',
                'type' => 'Part-time',
                'id' => 2,
            ],
            [
                'title' => 'UI/UX Designer',
                'location' => 'San Francisco, CA',
                'type' => 'Contract',
                'id' => 3,
            ],
        ];
    }

    public static function find(int $id):array {
        $jobs = self::all();
        foreach ($jobs as $job) {
            if ($job['id'] === $id) {
                return $job;
            }
        }
        abort(404);
    }
}
