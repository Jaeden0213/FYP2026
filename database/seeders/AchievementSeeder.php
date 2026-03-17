<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Achievement;
use App\Models\AchievementTier;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'code' => 'task_rookie',
                'name' => 'Task Rookie',
                'description' => 'Complete tasks to start your productivity journey.',
                'category' => 'general',
                'icon' => null,
                'is_active' => true,
                'metric_key' => 'tasks_completed_total',
                'tiers' => [
                    [
                        'tier' => 'bronze',
                        'tier_order' => 1,
                        'target_value' => 5,
                        'reward_points' => 20,
                        'reward_title' => 'Beginner',
                    ],
                    [
                        'tier' => 'silver',
                        'tier_order' => 2,
                        'target_value' => 15,
                        'reward_points' => 40,
                        'reward_title' => 'Task Crusher',
                    ],
                    [
                        'tier' => 'gold',
                        'tier_order' => 3,
                        'target_value' => 30,
                        'reward_points' => 80,
                        'reward_title' => 'Productivity Star',
                    ],
                ],
            ],
            [
                'code' => 'study_master',
                'name' => 'Study Master',
                'description' => 'Stay consistent with study tasks to unlock rewards.',
                'category' => 'general',
                'icon' => null,
                'is_active' => true,
                'metric_key' => 'tasks_completed_study',
                'tiers' => [
                    [
                        'tier' => 'bronze',
                        'tier_order' => 1,
                        'target_value' => 5,
                        'reward_points' => 25,
                        'reward_title' => 'Study Starter',
                    ],
                    [
                        'tier' => 'silver',
                        'tier_order' => 2,
                        'target_value' => 15,
                        'reward_points' => 50,
                        'reward_title' => 'Study Warrior',
                    ],
                    [
                        'tier' => 'gold',
                        'tier_order' => 3,
                        'target_value' => 30,
                        'reward_points' => 100,
                        'reward_title' => 'Study Master',
                    ],
                ],
            ],
            [
                'code' => 'chore_helper',
                'name' => 'Chore Helper',
                'description' => 'Complete chore tasks and keep life organized.',
                'category' => 'general',
                'icon' => null,
                'is_active' => true,
                'metric_key' => 'tasks_completed_chores',
                'tiers' => [
                    [
                        'tier' => 'bronze',
                        'tier_order' => 1,
                        'target_value' => 3,
                        'reward_points' => 15,
                        'reward_title' => 'Helpful Hand',
                    ],
                    [
                        'tier' => 'silver',
                        'tier_order' => 2,
                        'target_value' => 10,
                        'reward_points' => 35,
                        'reward_title' => 'Chore Champ',
                    ],
                    [
                        'tier' => 'gold',
                        'tier_order' => 3,
                        'target_value' => 20,
                        'reward_points' => 70,
                        'reward_title' => 'Household Hero',
                    ],
                ],
            ],
            [
                'code' => 'assignment_ace',
                'name' => 'Assignment Ace',
                'description' => 'Complete assignment tasks and stay ahead in your studies.',
                'category' => 'general',
                'icon' => null,
                'is_active' => true,
                'metric_key' => 'tasks_completed_assignment',
                'tiers' => [
                    [
                        'tier' => 'bronze',
                        'tier_order' => 1,
                        'target_value' => 3,
                        'reward_points' => 20,
                        'reward_title' => 'Assignment Starter',
                    ],
                    [
                        'tier' => 'silver',
                        'tier_order' => 2,
                        'target_value' => 8,
                        'reward_points' => 45,
                        'reward_title' => 'Deadline Defender',
                    ],
                    [
                        'tier' => 'gold',
                        'tier_order' => 3,
                        'target_value' => 15,
                        'reward_points' => 90,
                        'reward_title' => 'Assignment Ace',
                    ],
                ],
            ],
            [
                'code' => 'exercise_energy',
                'name' => 'Exercise Energy',
                'description' => 'Complete exercise tasks to build healthy habits.',
                'category' => 'general',
                'icon' => null,
                'is_active' => true,
                'metric_key' => 'tasks_completed_exercise',
                'tiers' => [
                    [
                        'tier' => 'bronze',
                        'tier_order' => 1,
                        'target_value' => 3,
                        'reward_points' => 20,
                        'reward_title' => 'Active Beginner',
                    ],
                    [
                        'tier' => 'silver',
                        'tier_order' => 2,
                        'target_value' => 10,
                        'reward_points' => 45,
                        'reward_title' => 'Fitness Builder',
                    ],
                    [
                        'tier' => 'gold',
                        'tier_order' => 3,
                        'target_value' => 20,
                        'reward_points' => 90,
                        'reward_title' => 'Exercise Energy',
                    ],
                ],
            ],
        ];

        foreach ($achievements as $achievementData) {
            $achievement = Achievement::updateOrCreate(
                ['code' => $achievementData['code']],
                [
                    'name' => $achievementData['name'],
                    'description' => $achievementData['description'],
                    'category' => $achievementData['category'],
                    'icon' => $achievementData['icon'],
                    'is_active' => $achievementData['is_active'],
                ]
            );

            foreach ($achievementData['tiers'] as $tierData) {
                AchievementTier::updateOrCreate(
                    [
                        'achievement_id' => $achievement->id,
                        'tier' => $tierData['tier'],
                    ],
                    [
                        'tier_order' => $tierData['tier_order'],
                        'metric_key' => $achievementData['metric_key'],
                        'operator' => '>=',
                        'target_value' => $tierData['target_value'],
                        'reward_points' => $tierData['reward_points'],
                        'reward_title' => $tierData['reward_title'],
                    ]
                );
            }
        }
    }
}