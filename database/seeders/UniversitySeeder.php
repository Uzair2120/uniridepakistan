<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\University;
use Illuminate\Database\Seeder;

class UniversitySeeder extends Seeder
{
    /**
     * Seed Pakistani universities mapped to their cities.
     */
    public function run(): void
    {
        $universitiesByCity = [
            'Karachi' => [
                'University of Karachi',
                'NED University of Engineering and Technology',
                'FAST National University of Computer and Emerging Sciences (Karachi)',
                'Institute of Business Administration Karachi',
                'Habib University',
                'Dow University of Health Sciences',
                'Aga Khan University',
                'Sir Syed University of Engineering and Technology',
                'Bahria University (Karachi Campus)',
                'Iqra University',
                'SZABIST Karachi',
                'Hamdard University',
                'Institute of Business Management',
            ],
            'Hyderabad' => [
                'Isra University',
                'Sindh Agriculture University (Tando Jam)',
            ],
            'Jamshoro' => [
                'University of Sindh',
                'Mehran University of Engineering and Technology',
                'Liaquat University of Medical and Health Sciences',
            ],
            'Sukkur' => [
                'Sukkur IBA University',
            ],
            'Nawabshah' => [
                'Quaid-e-Awam University of Engineering, Science and Technology',
            ],
            'Lahore' => [
                'University of the Punjab',
                'Lahore University of Management Sciences',
                'University of Engineering and Technology Lahore',
                'FAST NUCES (Lahore)',
                'Government College University Lahore',
                'Forman Christian College',
                'Information Technology University',
                'University of Management and Technology',
                'University of Central Punjab',
                'Lahore College for Women University',
                'Kinnaird College for Women University',
                'University of Lahore',
                'COMSATS University Islamabad (Lahore Campus)',
            ],
            'Rawalpindi' => [
                'PMAS Arid Agriculture University',
                'Fatima Jinnah Women University',
                'Rawalpindi Medical University',
            ],
            'Faisalabad' => [
                'University of Agriculture Faisalabad',
                'Government College University Faisalabad',
                'National Textile University',
                'University of Faisalabad',
            ],
            'Multan' => [
                'Bahauddin Zakariya University',
                'Muhammad Nawaz Sharif University of Agriculture',
                'Muhammad Nawaz Sharif University of Engineering and Technology',
                'Nishtar Medical University',
            ],
            'Bahawalpur' => [
                'The Islamia University of Bahawalpur',
            ],
            'Sargodha' => [
                'University of Sargodha',
            ],
            'Gujrat' => [
                'University of Gujrat',
            ],
            'Sialkot' => [
                'University of Sialkot',
            ],
            'Islamabad' => [
                'National University of Sciences and Technology',
                'Quaid-i-Azam University',
                'COMSATS University Islamabad',
                'International Islamic University Islamabad',
                'FAST NUCES (Islamabad)',
                'Air University',
                'Bahria University (Islamabad Campus)',
                'Capital University of Science and Technology',
                'Allama Iqbal Open University',
                'Riphah International University',
                'National University of Modern Languages',
                'Pakistan Institute of Engineering and Applied Sciences',
                'Institute of Space Technology',
                'SZABIST Islamabad',
            ],
            'Peshawar' => [
                'University of Peshawar',
                'University of Engineering and Technology Peshawar',
                'Islamia College University',
                'The University of Agriculture Peshawar',
                'Khyber Medical University',
                'Institute of Management Sciences',
                'City University of Science and Information Technology',
                'Sarhad University of Science and Information Technology',
            ],
            'Abbottabad' => [
                'COMSATS University Islamabad (Abbottabad Campus)',
                'Abbottabad University of Science and Technology',
            ],
            'Mardan' => [
                'Abdul Wali Khan University Mardan',
            ],
            'Dera Ismail Khan' => [
                'Gomal University',
            ],
            'Swat' => [
                'University of Swat',
            ],
            'Quetta' => [
                'University of Balochistan',
                'Balochistan University of Information Technology, Engineering and Management Sciences',
                "Sardar Bahadur Khan Women's University",
                'Bolan University of Medical and Health Sciences',
            ],
            'Muzaffarabad' => [
                'University of Azad Jammu and Kashmir',
            ],
            'Gilgit' => [
                'Karakoram International University',
            ],
        ];

        $cities = City::query()->pluck('id', 'name');

        foreach ($universitiesByCity as $cityName => $universities) {
            $cityId = $cities->get($cityName);
            if ($cityId === null) {
                continue;
            }

            foreach ($universities as $universityName) {
                University::query()->updateOrCreate(
                    ['city_id' => $cityId, 'name' => $universityName],
                    []
                );
            }
        }
    }
}
