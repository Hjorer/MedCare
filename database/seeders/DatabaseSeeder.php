<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ChatMessage;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Администратор №1',
            'email' => 'admin@medcare.ru',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Оператор Регистратуры',
            'email' => 'operator@medcare.ru',
            'password' => Hash::make('password'),
            'role' => 'operator',
        ]);

        $patient = User::create([
            'name' => 'Иванов Алексей',
            'email' => 'patient@medcare.ru',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        $docUser1 = User::create([
            'name' => 'Врач Специалист №1',
            'email' => 'doctor1@medcare.ru',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $docUser2 = User::create([
            'name' => 'Врач Специалист №2',
            'email' => 'doctor2@medcare.ru',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $docUser3 = User::create([
            'name' => 'Врач Специалист №3',
            'email' => 'doctor3@medcare.ru',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $cardiology = Specialty::create([
            'name' => 'Кардиология',
            'description' => 'Диагностика и лечение сердечно-сосудистой системы',
        ]);

        $therapy = Specialty::create([
            'name' => 'Терапия',
            'description' => 'Первичный осмотр и комплексная забота',
        ]);

        $dentistry = Specialty::create([
            'name' => 'Стоматология',
            'description' => 'Здоровая и красивая улыбка без боли',
        ]);

        $pediatrics = Specialty::create([
            'name' => 'Педиатрия',
            'description' => 'Бережное лечение самых маленьких пациентов',
        ]);

        $doctor1 = Doctor::create([
            'user_id' => $docUser1->id,
            'specialty_id' => $cardiology->id,
            'experience_years' => 12,
            'room' => 'Кабинет 204 • 2 этаж',
            'schedule' => 'Пн–Пт, 09:00–17:00',
            'is_active' => true,
        ]);

        $doctor2 = Doctor::create([
            'user_id' => $docUser2->id,
            'specialty_id' => $therapy->id,
            'experience_years' => 15,
            'room' => 'Кабинет 102 • 1 этаж',
            'schedule' => 'Пн–Пт, 08:00–16:00',
            'is_active' => true,
        ]);

        $doctor3 = Doctor::create([
            'user_id' => $docUser3->id,
            'specialty_id' => $pediatrics->id,
            'experience_years' => 9,
            'room' => 'Кабинет 305 • 3 этаж',
            'schedule' => 'Вт–Сб, 09:00–17:00',
            'is_active' => true,
        ]);

        $srv1 = Service::create([
            'specialty_id' => $cardiology->id,
            'name' => 'Консультация кардиолога',
            'price' => 2500,
        ]);

        $srv2 = Service::create([
            'specialty_id' => $therapy->id,
            'name' => 'Первичный прием терапевта',
            'price' => 1800,
        ]);

        Service::create([
            'specialty_id' => $dentistry->id,
            'name' => 'Профгигиена полости рта',
            'price' => 3200,
        ]);

        Service::create([
            'specialty_id' => $pediatrics->id,
            'name' => 'Осмотр педиатра',
            'price' => 2000,
        ]);

        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor1->id,
            'service_id' => $srv1->id,
            'appointment_date' => '2026-11-30',
            'appointment_time' => '09:30:00',
            'status' => 'scheduled',
        ]);

        Appointment::create([
            'guest_name' => 'Петрова Мария Сергеевна',
            'guest_phone' => '+7 (912) 345-67-89',
            'doctor_id' => $doctor3->id,
            'service_id' => $srv2->id,
            'appointment_date' => '2026-12-01',
            'appointment_time' => '11:00:00',
            'status' => 'pending',
        ]);

        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor2->id,
            'service_id' => $srv2->id,
            'appointment_date' => '2026-09-18',
            'appointment_time' => '11:00:00',
            'status' => 'completed',
            'diagnosis' => 'Z00.0 Общий медицинский осмотр',
            'notes' => 'Состояние удовлетворительное. Рекомендован контроль АД.',
        ]);

        ChatMessage::create([
            'session_id' => 'demo_session_01',
            'sender_name' => 'Анна (Посетитель)',
            'sender_type' => 'guest',
            'message' => 'Здравствуйте! Подскажите, есть ли свободное окошко к кардиологу на завтра?',
        ]);
    }
}
