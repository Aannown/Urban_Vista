<?php

namespace App\Controllers\AdminControllers;


use App\Controllers\BaseController; 
use App\Models\UserModel;//important to use the model
use App\Models\UnitsModel;
use App\Models\InquiryModel; // Assuming you have an InquiryModel for handling inquiries
use App\Models\ConfirmedAppointmentModel; // Assuming you have a ConfirmedAppointmentModel for handling confirmed appointments
use App\Models\AppointmentReservationModel;
class AdminController extends BaseController
{

        public function Adminlogin()
    {
         if (session()->get('is_logged_in')) {
            return redirect()->to('/Triovista/dashboard');
        }
        return view('Admin_Views/Admin_Login_Views');

        
    }

 public function Admindashboard()
{
    // Redirect if not logged in
    if (!session()->get('is_logged_in')) {
        return redirect()->to('/Triovista/login');
    }

    // Initialize models
    $unitModel = new \App\Models\UnitsModel();
    $inquiryModel = new \App\Models\InquiryModel();
    $appointmentModel = new \App\Models\AppointmentReservationModel();
    $confirmAppointmentModel = new \App\Models\ConfirmedAppointmentModel();
    $userModel = new \App\Models\UserModel();

    // Fetch data common to all roles
    $units = $unitModel->findAll();
    $inquiries = $inquiryModel->orderBy('created_at', 'DESC')->findAll();
    $agents = $userModel->where('role', 'agent')->findAll();
    $users = $userModel->findAll();
    // Count unread inquiries and pending appointments
    $unreadCount = $inquiryModel->where('read_status', 'unread')->countAllResults();
    $unconfirmedAppointmentcount = $appointmentModel->where('confirmation_status', 'pending')->countAllResults();

    // Fetch appointments according to role
    $appointment = [];
    $agentAppointments = [];

    if (session()->get('user_role') === 'admin') {
        // Admin sees all appointments
        $appointment = $appointmentModel->findAll();
    } elseif (session()->get('user_role') === 'agent') {
        // Agent sees only their assigned confirmed appointments
        $agentAppointments = $confirmAppointmentModel
            ->where('agent_id', session()->get('user_id'))
                    ->where('schedule_status', 'pending')

            ->findAll();
    }

    // Pass data to the view
    return view('Admin_views/Admin_Dashboard_Views', [
        'units' => $units,
        'inquiries' => $inquiries,
        'unreadCount' => $unreadCount,
        'appointment' => $appointment,
        'unconfirmedAppointmentcount' => $unconfirmedAppointmentcount,
        'agents' => $agents,
        'agentAppointments' => $agentAppointments,
        'users' => $users 
    ]);
}

  public function add_user()
{
    helper(['form', 'url']);

    $rules = [
        'name'     => 'required|min_length[3]',
        'email'    => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[6]',
        'role'     => 'required|in_list[admin,agent]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('error', $this->validator->listErrors());
    }

    $userModel = new UserModel();

    $userModel->save([
        'name'     => $this->request->getPost('name'),
        'email'    => $this->request->getPost('email'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'role'     => $this->request->getPost('role'),
    ]);

    return redirect()->to(site_url('Triovista/dashboard'))->with('success', 'User created successfully!');
}

  public function create_user()
    {
             // Check if user is logged in
    if (!session()->get('is_logged_in')) {
        return redirect()->to('/Triovista/login');
    }

    // Check if user is an admin
    if (session()->get('user_role') !== 'admin') {
        return redirect()->to('/Triovista/dashboard'); // Optional: redirect to "Access Denied" page
    }


    return view('Admin_Views/Admin_User_Create_Views');
    }

    public function create_units()
    {
             // Check if user is logged in
    if (!session()->get('is_logged_in')) {
        return redirect()->to('/Triovista/login');
    }

    // Check if user is an admin
    if (session()->get('user_role') !== 'admin') {
        return redirect()->to('/Triovista/dashboard'); // Optional: redirect to "Access Denied" page
    }


    return view('Admin_Views/Admin_Units_Create_Views');
    }

public function add_units()
{
    $model = new UnitsModel();

    // Get building name
    $buildingName = $this->request->getPost('building_name');

    // Validate if building name is provided
    if (empty($buildingName)) {
        return redirect()->back()->with('error', 'Building Name is required');
    }

    // Generate unique slug
    $slugBase = url_title(strtolower($buildingName), '-', true);
    $slug = $slugBase;
    $count = 1;

    while ($model->where('slug', $slug)->first()) {
        $slug = $slugBase . '-' . $count;
        $count++;
    }

    // Prepare data
    $data = [
        'unit_type'        => $this->request->getPost('unit_type'),
        'building_name'    => $buildingName,
        'slug'             => $slug,
        'location'         => $this->request->getPost('location'),
        'price'            => $this->request->getPost('price'),
        'monthly_rent'     => $this->request->getPost('monthly_rent'),
        'unit_description' => $this->request->getPost('unit_description'),

        // Nearby Landmarks
        'nearby_1' => $this->request->getPost('nearby_1'),
        'nearby_2' => $this->request->getPost('nearby_2'),
        'nearby_3' => $this->request->getPost('nearby_3'),
        'nearby_4' => $this->request->getPost('nearby_4'),
        'nearby_5' => $this->request->getPost('nearby_5'),

        // Amenities
        'amenity_1' => $this->request->getPost('amenity_1'),
        'amenity_2' => $this->request->getPost('amenity_2'),
        'amenity_3' => $this->request->getPost('amenity_3'),
        'amenity_4' => $this->request->getPost('amenity_4'),
        'amenity_5' => $this->request->getPost('amenity_5'),
        'amenity_6' => $this->request->getPost('amenity_6'),
    ];

    // Insert into DB
    $model->insert($data);

    // Redirect with success message
    return redirect()->to('/Triovista/units/create')->with('success', 'Unit added successfully!');
}

 public function edit_unit($slug)
    {



                 // Check if user is logged in
    if (!session()->get('is_logged_in')) {
        return redirect()->to('/Triovista/login');
    }

    // Check if user is an admin
    if (session()->get('user_role') !== 'admin') {
        return redirect()->to('/Triovista/dashboard'); // Optional: redirect to "Access Denied" page
    }

        // Load the model
        $unitModel = new UnitsModel();

        // Get the unit details by slug
        $unit = $unitModel->where('slug', $slug)->first();

        // Check if unit exists
        if (!$unit) {
            // Handle the case where unit is not found
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Unit not found.');
        }

        // Pass the unit data to the view
       
            return view('Admin_Views/Admin_Units_Update_Views', ['unit' => $unit]);
    }


public function update_unit()
{
    $model = new UnitsModel();

    $slug = $this->request->getPost('slug');

    if (!$slug) {
        return redirect()->back()->with('error', 'Invalid request.');
    }

    $unit = $model->where('slug', $slug)->first();

    if (!$unit) {
        return redirect()->back()->with('error', 'Unit not found.');
    }

    $data = [
        'unit_type'        => $this->request->getPost('unit_type'),
        'building_name'    => $this->request->getPost('building_name'),
        'location'         => $this->request->getPost('location'),
        'price'            => $this->request->getPost('price'),
        'monthly_rent'     => $this->request->getPost('monthly_rent'),
        'unit_description' => $this->request->getPost('unit_description'),
        'nearby_1'         => $this->request->getPost('nearby_1'),
        'nearby_2'         => $this->request->getPost('nearby_2'),
        'nearby_3'         => $this->request->getPost('nearby_3'),
        'nearby_4'         => $this->request->getPost('nearby_4'),
        'nearby_5'         => $this->request->getPost('nearby_5'),
        'amenity_1'        => $this->request->getPost('amenity_1'),
        'amenity_2'        => $this->request->getPost('amenity_2'),
        'amenity_3'        => $this->request->getPost('amenity_3'),
        'amenity_4'        => $this->request->getPost('amenity_4'),
        'amenity_5'        => $this->request->getPost('amenity_5'),
        'amenity_6'        => $this->request->getPost('amenity_6'),
    ];

    $model->update($unit['id'], $data);

    return redirect()->to('/Triovista/dashboard')->with('success', 'Unit updated successfully!');
}

public function delete_unit($slug)
{
         // Check if the user is logged in
        if (!session()->get('is_logged_in')) {
            return redirect()->to('/Triovista/login');
        }

        // Check if the user is an admin
        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/Triovista/dashboard'); // Optional: redirect to "Access Denied" page
        }

        // Load the model
        $unitModel = new UnitsModel();

        // Get the unit by slug
        $unit = $unitModel->where('slug', $slug)->first();

        // Check if unit exists
        if (!$unit) {
            // Handle the case where the unit doesn't exist
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Unit not found.');
        }

        // Delete the unit
        $unitModel->delete($unit['id']); // Assuming 'id' is the primary key

        // Set a session flashdata message to confirm deletion
        session()->setFlashdata('message', 'Unit deleted successfully.');

        // Redirect back to the unit listing page
        return redirect()->to('/Triovista/dashboard');
    }


 
public function markAsRead($id)
{
    if ($this->request->isAJAX()) {
        $inquiryModel = new \App\Models\InquiryModel();

        $inquiry = $inquiryModel->find($id);

        if ($inquiry && $inquiry['read_status'] !== 'read') {
            $inquiryModel->update($id, ['read_status' => 'read']);
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Already read']);
    }

    return $this->response->setStatusCode(403)->setBody('Forbidden');
}


    public function delete_inquiries($id)
    {
        if (session()->get('user_role') !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        $model = new InquiryModel();
        $model->delete($id);
        return redirect()->back()->with('success', 'Inquiry deleted successfully.');
    }


 public function updateStatus()
{
    $appointmentId = $this->request->getPost('appointment_id');
    $status = $this->request->getPost('status');

    if (!$appointmentId || !$status) {
        return redirect()->back()->with('error', 'Missing data.');
    }

    $reservationModel = new AppointmentReservationModel();

    if ($status === 'denied') {
        // Delete the appointment if denied
        $reservationModel->delete($appointmentId);
        return redirect()->back()->with('success', 'Appointment denied and deleted successfully.');
    }

    if ($status === 'confirmed') {
        // Just update the status to confirmed (or do your confirm logic)
        $reservationModel->update($appointmentId, ['confirmation_status' => 'confirmed']);
        return redirect()->back()->with('success', 'Appointment confirmed successfully.');
    }

    // If status other than confirmed or denied, just update it
    $reservationModel->update($appointmentId, ['confirmation_status' => $status]);
    return redirect()->back()->with('success', 'Appointment status updated.');
}

  public function assignagent()
{
    $appointmentId = $this->request->getPost('appointment_id');
    $agentId = $this->request->getPost('agent_id');

    if (!$appointmentId || !$agentId) {
        return redirect()->back()->with('error', 'Missing data for assignment.');
    }

    $reservationModel = new AppointmentReservationModel();
    $confirmedModel = new ConfirmedAppointmentModel(); // Your confirmed appointment model

    $appointment = $reservationModel->find($appointmentId);

    if (!$appointment) {
        return redirect()->back()->with('error', 'Appointment not found.');
    }

    // Add agent assignment and change status to confirmed
    $appointment['agent_id'] = $agentId;
    $appointment['confirmation_status'] = 'confirmed';

    // Save to confirm_appointment table
    $confirmedModel->insert($appointment);

    // Delete from appointment_reservation table
    $reservationModel->delete($appointmentId);

    return redirect()->back()->with('success', 'Agent assigned and appointment confirmed successfully.');
}

public function confirmSchedule()
    {
        // Check if user is logged in and has agent role
        if (!session()->get('is_logged_in') || session()->get('user_role') !== 'agent') {
            return redirect()->to('/Triovista/login');
        }

        $appointmentId = $this->request->getPost('appointment_id');
        $status = $this->request->getPost('status');

        if (!$appointmentId || !in_array($status, ['confirmed', 'denied'])) {
            // Invalid input, redirect back with error (you can customize error handling)
            return redirect()->back()->with('error', 'Invalid appointment or status.');
        }

        $model = new ConfirmedAppointmentModel();

        // Find the appointment by ID and make sure it belongs to current agent
        $appointment = $model->where('cr_id', $appointmentId)
                             ->where('agent_id', session()->get('user_id'))
                             ->first();

        if (!$appointment) {
            // Appointment not found or does not belong to this agent
            return redirect()->back()->with('error', 'Appointment not found or access denied.');
        }

        // Update the schedule_status
        $model->update($appointmentId, ['schedule_status' => $status]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }


 public function records()
{
    // Redirect if not logged in
    if (!session()->get('is_logged_in')) {
        return redirect()->to('/Triovista/login');
    }

    // Only allow agent to view this
    if (session()->get('user_role') !== 'agent') {
        return redirect()->to('/Triovista/dashboard');
    }

    $confirmAppointmentModel = new ConfirmedAppointmentModel();
    $agentId = session()->get('user_id');

    $historyRecords = $confirmAppointmentModel
        ->where('agent_id', $agentId)
        ->where('schedule_status !=', 'pending')
        ->orderBy('updated_at', 'DESC')
        ->findAll();

    return view('Admin_views/Appointment_Records_Views', [
        'appointmentHistory' => $historyRecords
    ]);
}














}