<?php

namespace Database\Seeders;

use App\Models\Criterion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name' => 'Yönetici',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $criteria = [
            [
                'title' => 'Problem Tanımı ve Klinik / Toplumsal İhtiyaç',
                'description' => 'Proje, sağlık veya mühendislik alanında gerçek ve anlamlı bir problemi açık şekilde tanımlıyor mu?',
            ],
            [
                'title' => 'Yenilikçi Yön ve Özgünlük',
                'description' => 'Proje mevcut çözümlerden farklı, yenilikçi veya özgün bir yaklaşım sunuyor mu?',
            ],
            [
                'title' => 'Teknik Uygulanabilirlik ve Mühendislik Yaklaşımı',
                'description' => 'Projenin teknik altyapısı, yöntemi, tasarımı veya geliştirme süreci uygulanabilir ve mantıklı mı?',
            ],
            [
                'title' => 'Sağlık, Kullanıcı ve Etki Potansiyeli',
                'description' => 'Proje sağlık alanında, kullanıcı deneyiminde, hasta güvenliğinde, klinik süreçlerde veya toplumsal faydada anlamlı bir etki oluşturabilir mi?',
            ],
            [
                'title' => 'Poster Sunumu, Anlatım ve Bilimsel İfade Kalitesi',
                'description' => 'Poster; görsel düzen, açıklık, akademik anlatım, yöntem-sonuç ilişkisi ve genel sunum kalitesi açısından başarılı mı?',
            ],
        ];

        foreach ($criteria as $c) {
            Criterion::create($c);
        }
    }
}
