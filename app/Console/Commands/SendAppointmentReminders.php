<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class SendAppointmentReminders extends Command
{
    protected $signature =
        'appointments:remind';

    protected $description =
        'Send WhatsApp reminders';

    public function handle()
    {
        /*
        Current time
        */

        $now = Carbon::now();

        /*
        Get appointments
        */

        $appointments = Appointment::where(
                'reminder_sent',
                false
            )
            ->where(
                'status',
                'confirmed'
            )
            ->get();

        foreach ($appointments as $appointment) {

            /*
            Combine date + time
            */

            $appointmentDateTime =
                Carbon::parse(

                    $appointment->appointment_date .
                    ' ' .
                    $appointment->appointment_time
                );

            /*
            Hours left
            */

            $hoursLeft =
                $now->diffInHours(
                    $appointmentDateTime,
                    false
                );

            /*
            If 24h left
            */

            if (
                $hoursLeft <= 24 &&
                $hoursLeft > 23
            ) {

                /*
                Clean phone number
                */

                $phone = preg_replace(
                    '/[^0-9]/',
                    '',
                    $appointment->phone_number
                );

                /*
                Send WhatsApp
                */

                Http::withToken(
                    env('WHATSAPP_TOKEN')
                )->post(

                    'https://graph.facebook.com/v22.0/' .
                    env('WHATSAPP_PHONE_NUMBER_ID') .
                    '/messages',

                    [

                        'messaging_product' =>
                            'whatsapp',

                        'to' => $phone,

                        'type' => 'template',

                        'template' => [

                            'name' =>
                                'appointment_reminder',

                            'language' => [

                                'code' =>
                                    'en_US'
                            ],

                            'components' => [

                                [

                                    'type' =>
                                        'body',

                                    'parameters' => [

                                        [
                                            'type' => 'text',

                                            'text' =>
                                                $appointment->customer_name
                                        ],

                                        [
                                            'type' => 'text',

                                            'text' =>
                                                $appointment->appointment_date
                                        ],

                                        [
                                            'type' => 'text',

                                            'text' =>
                                                $appointment->appointment_time
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                );

                /*
                Mark reminder sent
                */

                $appointment->reminder_sent =
                    true;

                $appointment->save();
            }
        }
    }
}