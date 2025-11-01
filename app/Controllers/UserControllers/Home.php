<?php

namespace App\Controllers\UserControllers;

use App\Controllers\BaseController;
use App\Models\UnitsModel;
use App\Models\UserModel;
use App\Models\AppointmentReservationModel;
use App\Models\InquiryModel;

class Home extends BaseController
{
    public function index()
    {
        $unitsModel = new UnitsModel();
      

        // Get buildings
        $buildings = $unitsModel->select('building_name, slug')->findAll();

   

        return view('User_Views/Homepage', ['buildings' => $buildings]);
    }
  public function policy(){
            $unitsModel = new UnitsModel();

     $buildings = $unitsModel->select('building_name, slug')->findAll();
        return view('User_Views/Policy_Views', ['buildings' => $buildings]);
}
       public function quiz()
    {
        return view('User_Views/Quiz_Views');
    }

    public function units()
    {
        // If you want to pass data here, load it similarly:
        $unitsModel = new UnitsModel();
        $units = $unitsModel->findAll();

        return view('User_Views/Unit_Views', [
            'units' => $units
        ]);
    }

    public function view($slug)
    {
        $unitsModel = new UnitsModel();
        $userModel = new UserModel();

        $unit = $unitsModel->where('slug', $slug)->first();

        if (!$unit) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Unit not found.");
        }

        // Get agents with role 'agent'
        $agents = $userModel->where('role', 'agent')->findAll();

        return view('User_Views/Unit_Views', [
            'unit' => $unit,
            'agents' => $agents
        ]);
    }


public function book()
{
    $clientName     = $this->request->getPost('client_name');
    $contact        = $this->request->getPost('contact');
    $email          = $this->request->getPost('email');
    $preferredDate  = $this->request->getPost('preferred_date');
    $preferredTime  = $this->request->getPost('preferred_time');

    $code           = $this->request->getPost('verification_code');
    $buildingSlug   = $this->request->getPost('building_name');  // received from hidden input

    $model = new AppointmentReservationModel();

    $data = [
        'client_name'        => $clientName,
        'contact'            => $contact,
        'email'              => $email,
        'preferred_date'     => $preferredDate,
        'preferred_time'     => $preferredTime,
        'confirmation_code'  => $code,
        'confirmation_status'=> 'pending', // you can change this to whatever default makes sense
        'building_name'      => $buildingSlug,
    ];

    if ($model->save($data)) {
        return redirect()->back()->with('success', 'Appointment successfully booked.');
    } else {
        return redirect()->back()->with('error', 'Failed to book appointment.');
    }
}

public function submit()
    {
        // Validate the form inputs
        $validation = \Config\Services::validation();

        $validation->setRules([
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'message' => 'required|min_length[5]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Save to database
        $model = new InquiryModel();

        $model->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'message' => $this->request->getPost('message'),
        ]);

        return redirect()->back()->with('success', 'Inquiry submitted successfully.');
    }



}
