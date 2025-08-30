<?php

namespace Database\Seeders;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    Service::create(['name' => 'Service Technique']);
    Service::create(['name' => 'Service Informatique']);
    Service::create(['name' => 'Service Administratif']);
}
}
