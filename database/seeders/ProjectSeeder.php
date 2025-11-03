<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Platform E-Commerce',
                'description' => 'Platform e-commerce modern dengan fitur canggih untuk pengalaman belanja online yang lancar.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'client' => 'TechRetail Indonesia',
                'project_date' => '2023-06-15',
                'project_url' => 'https://example.com',
                'is_featured' => true,
            ],
            [
                'title' => 'Pembuatan Infrastruktur Cloud',
                'description' => 'Pembuatan infrastruktur cloud lengkap untuk operasi bisnis yang aman dan mudah diskalakan.',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'client' => 'Global Solusi Nusantara',
                'project_date' => '2023-08-22',
                'project_url' => 'https://example.com',
                'is_featured' => true,
            ],
            [
                'title' => 'Optimasi Basis Data',
                'description' => 'Tuning performa dan optimasi sistem basis data skala besar.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'client' => 'DataCorp Indonesia',
                'project_date' => '2023-03-10',
                'project_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Aplikasi Mobile Banking',
                'description' => 'Aplikasi mobile banking yang aman dan ramah pengguna dengan fitur-fitur canggih.',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'client' => 'SecureBank Indonesia',
                'project_date' => '2023-10-05',
                'project_url' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Sistem Keamanan Jaringan',
                'description' => 'Sistem keamanan jaringan canggih untuk melindungi dari ancaman siber.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'client' => 'CyberShield Indonesia',
                'project_date' => '2023-05-20',
                'project_url' => 'https://example.com',
                'is_featured' => false,
            ],
            [
                'title' => 'Redesain Website Perusahaan',
                'description' => 'Redesain total website perusahaan dengan UI/UX modern dan desain responsif.',
                'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'client' => 'Inovasi Corp',
                'project_date' => '2023-09-12',
                'project_url' => 'https://example.com',
                'is_featured' => false,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
