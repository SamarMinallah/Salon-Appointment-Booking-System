<?php
namespace App\Http\Controllers;
use App\Models\service;
use App\Models\staff;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\BusinessHour;
use Illuminate\Support\Facades\Http;

class bookingController extends Controller
{
public function index()
{
    $services = Service::all();

    return view('User.appointment', compact('services'));
}
// for fetching staff
public function getStaff(Request $request)
{
    $selectedServices = $request->services ?? [];

    if (empty($selectedServices)) {
        return response()->json([]);
    }

    $staffs = Staff::whereHas('services', function ($query) use ($selectedServices) {
        $query->whereIn('services.id', $selectedServices);
    })
    ->select('id', 'full_name')
    ->distinct()
    ->get();

    return response()->json($staffs);
}
// for appointment date
public function checkDate(Request $request)
{
    $date = Carbon::parse(
        $request->appointment_date
    );

    /*
    monday, tuesday...
    */

    $dayName = strtolower(
        $date->format('l')
    );

    /*
    Get salon schedule
    */

    $businessHour = BusinessHour::where(
        'day',
        $dayName
    )->first();

    /*
    Salon closed
    */

    if (!$businessHour || !$businessHour->is_open) {

        return response()->json([

            'status' => 'closed',

            'message' =>
                'Dream Nails is closed on ' .
                ucfirst($dayName) . '.'

        ]);
    }

    /*
    Salon open
    */

    return response()->json([

        'status' => 'open',

        'open_time' =>
            $businessHour->open_time,

        'close_time' =>
            $businessHour->close_time
    ]);
}
// for fetching timeslots
public function getTimeslots(Request $request)
{
    try {

        $staff = Staff::find($request->staff_id);

        if (!$staff) {
            return response()->json([]);
        }

        $serviceIds = $request->services ?? [];

        $services = Service::whereIn('id', $serviceIds)->get();

        $totalDuration = $services->sum(function ($s) {
            $t = Carbon::parse($s->service_time);
            return $t->hour * 60 + $t->minute;
        });

        $date = Carbon::parse($request->appointment_date);

        $dayName = strtolower($date->format('l'));

        $businessHour = BusinessHour::where('day', $dayName)->first();

        if (!$businessHour || !$businessHour->is_open) {
            return response()->json([]);
        }

        if (
            empty($businessHour->open_time) ||
            empty($businessHour->close_time) ||
            empty($staff->start_time) ||
            empty($staff->end_time)
        ) {
            return response()->json([]);
        }

        $startTime = Carbon::parse($businessHour->open_time)
            ->max(Carbon::parse($staff->start_time));

        $endTime = Carbon::parse($businessHour->close_time)
            ->min(Carbon::parse($staff->end_time));

        $slots = [];

        while ($startTime->copy()->addMinutes($totalDuration) <= $endTime) {

            $slots[] = [
                'start' => $startTime->format('h:i A')
            ];

            $startTime->addMinutes(30);
        }

        return response()->json($slots);

    } catch (\Throwable $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

// for inserting
public function insert(Request $request)
{
    $request->validate([
        'customer_name'    => 'required|string|max:255',
        'phone_number'     => 'required|string|max:20',
        'services'         => 'required|array',
        'services.*'       => 'exists:services,id',
        'staff_id'         => 'required|exists:staffs,id',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required',
        'notes'            => 'nullable|string|max:1000',
    ]);

    $appointment = new Appointment();
    $appointment->customer_name    = $request->customer_name;
    $appointment->phone_number     = $request->phone_number;
    $appointment->staff_id         = $request->staff_id;
    $appointment->appointment_date = $request->appointment_date;
    $appointment->appointment_time = $request->appointment_time;
    $appointment->notes            = $request->notes;
    $appointment->status           = 'confirmed';
    $appointment->save();

    $appointment->services()->attach($request->services);

    $this->sendWhatsApp(

    $appointment->phone_number,

    $appointment->customer_name,

    $appointment->appointment_date,

    $appointment->appointment_time
);

    return redirect()->back()->with('success', 'Appointment booked successfully!');
}
private function sendWhatsApp(
    string $phone,
    string $customerName,
    string $date,
    string $time
): void {

    $phone = preg_replace(
        '/[^0-9]/',
        '',
        $phone
    );

    Http::withToken(
        env('WHATSAPP_TOKEN')
    )->post(

        'https://graph.facebook.com/v22.0/' .
        env('WHATSAPP_PHONE_NUMBER_ID') .
        '/messages',

        [

            'messaging_product' => 'whatsapp',

            'to' => $phone,

            'type' => 'template',

            'template' => [

               'name' => 'appointment_confirmed',

                'language' => [

                    'code' => 'en_US'
                ],

                'components' => [

                    [

                        'type' => 'body',

                        'parameters' => [

                            [
                                'type' => 'text',
                                'text' => $customerName
                            ],

                            [
                                'type' => 'text',
                                'text' => $date
                            ],

                            [
                                'type' => 'text',
                                'text' => $time
                            ]
                        ]
                    ]
                ]
            ]
        ]
    );
}
// for fetch
 function fetchBookings()
{
    $booking = Appointment::with(['services','staff'])->latest()->get();
    return view('Admin/Booking/fetchbooking',compact('booking'));
}
// edit bookings
public function edit($id)
{ 
    $booking = Appointment::with(['services','staff'])->findOrFail($id);
$services = Service::all();$staffs = Staff::all();
return view('Admin/Booking/editbooking',compact('booking','services','staffs'));
}
// for update
public function update(Request $request, $id)
{
    $appointment = Appointment::findOrFail($id);
    $appointment->customer_name=$request->customer_name;
    $appointment->phone_number=$request->phone_number;
    $appointment->staff_id=$request->staff_id;
    $appointment->appointment_date=$request->appointment_date;
    $appointment->appointment_time=$request->appointment_time;
    $appointment->status=$request->status;
    $appointment->notes=$request->notes;
    $appointment->save();
    $appointment->services()->sync($request->services);
    return redirect()->route('fetchbooking')->with('success','Booking updated successfully!');
}
// delete
public function delete($id)
{
    $appointment = Appointment::findOrFail($id);
    $appointment->services()->detach();
    $appointment->delete();
    return redirect()->back()->with('success','Booking deleted successfully!');
}













}
