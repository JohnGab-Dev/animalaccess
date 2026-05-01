<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\PetOwnerModel;
use App\Models\ScheduleModel;
use App\Models\UseraccountModel;
use App\Models\UseractivitiesModel;
use App\Models\VetOwnerModel;
use App\Models\VetStaffModel;
use CodeIgniter\HTTP\ResponseInterface;

class AppointmentController extends BaseController
{

    protected function checkAccessAll()
        {
            $session = session();
            if (!$session->has('user')) {
                return redirect()->to('/login');
            }

            $user = $session->get('user');
            
            $allowedRoles = ['vet_owner', 'vet', 'vet_staff', 'admin'];
            if (!in_array($user['userType'], $allowedRoles)) {
                return redirect()->to('/login');
            }

            $useraccountModel = new \App\Models\UseraccountModel();
            $dbUser = $useraccountModel->find($user['userId']);

            if ($dbUser) {
                $status = $dbUser['userStatus'];
                if (in_array($status, ['Disabled', 'Unverified', 'Unverified-Declined'])) {
                    return view('pages/non_verified', ['title' => 'Animal Access | Forbidden Access']);
                }
            }

            return null;
        }

        protected function checkAccessVet()
        {
            $session = session();
            if (!$session->has('user')) {
                return redirect()->to('/login');
            }

            $user = $session->get('user');
            
            $allowedRoles = ['vet_owner', 'vet', 'admin'];
            if (!in_array($user['userType'], $allowedRoles)) {
                return redirect()->to('/login');
            }

            
            $useraccountModel = new \App\Models\UseraccountModel();
            $dbUser = $useraccountModel->find($user['userId']);

            if ($dbUser) {
                $status = $dbUser['userStatus'];
                if (in_array($status, ['Disabled', 'Unverified', 'Unverified-Declined'])) {
                    return view('pages/non_verified', ['title' => 'Animal Access | Forbidden Access']);
                }
            }

            return null;
        }

        protected function checkAccessOwner()
        {
            $session = session();
            if (!$session->has('user')) {
                return redirect()->to('/login');
            }

            $user = $session->get('user');
            
            $allowedRoles = ['vet_owner', 'admin'];
            if (!in_array($user['userType'], $allowedRoles)) {
                return redirect()->to('/login');
            }

            
            $useraccountModel = new \App\Models\UseraccountModel();
            $dbUser = $useraccountModel->find($user['userId']);

            if ($dbUser) {
                $status = $dbUser['userStatus'];
                if (in_array($status, ['Disabled', 'Unverified', 'Unverified-Declined'])) {
                    return view('pages/non_verified', ['title' => 'Animal Access | Forbidden Access']);
                }
            }

            return null;
        }

    public function appointments()
    {
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;
        $date = $request->getGet('date');
        $date_today = date('Y-m-d');
        $db = db_connect();
        $sql = "SELECT * FROM appointment JOIN pet_owner ON pet_owner.ownerId = appointment.ownerId JOIN pet ON pet.petId = appointment.petId JOIN service ON service.servId = appointment.servId WHERE appDate = ? ORDER BY DATE(appointment.created_at) DESC";

        $params = [];
        if(!$date){
            $params = "$date_today";
        }else{
            $params = "$date";
        }
        $query = $db->query($sql, $params);
        $apps = $query->getResultArray();

        $vetownerModel = new VetOwnerModel();
        $vetowner = $vetownerModel->findAll();

        $vetstaffModel = new VetStaffModel();
        $vets = $vetstaffModel->findAll();

        if($apps){
            return view('clinic/appointments', ['title' => 'Animal Access | Your Appointments', 'apps' => $apps, 'vetowner' => $vetowner, 'vets' => $vets]);
        }
        
        return view('clinic/appointments', ['title' => 'Animal Access | Your Appointments']);
    }

    public function app_record(){
        //middleware
        if(!session()->has('user')){
            return redirect()->to('/login');
       }

        $request = $this->request;
        $appId = $request->getGet('id');

        $db = db_connect();
        $sql = "SELECT * FROM appointment JOIN pet_owner ON pet_owner.ownerId = appointment.ownerId JOIN pet ON pet.petId = appointment.petId JOIN service ON service.servId = appointment.servId WHERE appId = ?";
        $params = [];
        $params = "$appId";
        $query = $db->query($sql, $params);
        $app = $query->getRowArray();

        $vetownerModel = new VetOwnerModel();
        $vetowner = $vetownerModel->findAll();

        $vetstaffModel = new VetStaffModel();
        $vets = $vetstaffModel->findAll();

        if($app){
            return view('clinic/appRecord', ['title' => 'Animal Access | Appointment Confirmation', 'app' => $app, 'vetowner' => $vetowner, 'vets' => $vets]);
        }
        
        return view('clinic/appRecord', ['title' => 'Animal Access | Appointment Confirmation']);
    }


    public function app_done(){
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;
        $appId = $request->getGet('id');
        $appModel = new AppointmentModel();

        $appModel->update($appId, [
            'appStatus' => 'Completed'
        ]);

        $userId = session()->get('user')['userId'];
        $userEmail = session()->get('user')['userEmail'];
        $actModel = new UseractivitiesModel();
        $actLog = "User ".$userEmail." have marked an appointment as completed.";
        $actModel->insert([
            'userId' => $userId,
            'actLog' => $actLog
        ]);
        if($request->getPost('done') == '1'){
            return redirect()->to('/clinic/appointments')->with('success', 'Appointment marked as completed!');
        }else if($request->getPost('done') == '2'){
            $app = $appModel->find($appId);
            $ownerId = $app['ownerId'];
            return redirect()->to('/clinic/add-service-log?id='.$ownerId)->with('success', 'Appointment marked as completed!');
        }
    }


    public function schedules()
    {
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;
        $date = $request->getGet('date');
        $params = [];
        $db = db_connect();
        $sql = "SELECT * FROM schedule WHERE schedDate = ? ORDER BY schedStart ASC";

        if(!$date){
            $date = date('Y-m-d');
            $params = "$date";
        }else{
            $params = "$date";
        }

        $query = $db->query($sql, $params);
        $scheds = $query->getResultArray();

        $schedModel = new ScheduleModel();
        $count_avail = $schedModel->where('schedStatus', 'Available')->where('schedDate', $date)->countAllResults();
        $count_unavail = $schedModel->where('schedStatus', 'Unavailable')->where('schedDate', $date)->countAllResults();

        $schedules = $schedModel->where('schedDate >=', date('Y-m-d'))->findAll();

        if($scheds){
            return view('clinic/schedules', ['title' => 'Animal Access | Manage Clinic Schedules and Events', 'scheds' => $scheds, 'count_avail' => $count_avail, 'count_unavail' => $count_unavail, 'schedules' => $schedules]);
        }


        return view('clinic/schedules', ['title' => 'Animal Access | Manage Clinic Schedules and Events', 'schedules' => $schedules]);
    }

    public function addSched(){
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;

        $validateForm = $this->validate([
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Date field is required!'
                ]
            ],
            'start' => [
                 'rules' => 'required',
                'errors' => [
                    'required' => 'Start time field is required!'
                ]
            ],
            'end' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'End time field is required!'
                ]
            ]
        ]);


        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);   
        }else{
            $date = $request->getPost('date');
            $start = $request->getPost('start');
            $end = $request->getPost('end');
            $schedModel = new ScheduleModel();
            $insert = $schedModel->insert([
                'schedDate' => $date,
                'schedStart' => $start,
                'schedEnd' => $end,
                'schedStatus' => 'Available'
            ]);

            if($insert){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have added a new schedule for.".$date." starting ".$start." to ".$end.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Schedule has been successfully created!');
            }else{
                return redirect()->back()->with('error', 'Soomething went wrong try again!');
            }
        }
    }

    public function quickSched()
        {
            // middleware
            $check = $this->checkAccessVet();
            if ($check) return $check;

            $request = $this->request;

            $validateForm = $this->validate([
                'date' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Date field is required!'
                    ]
                ],
            ]);

            if (!$validateForm) {
                return redirect()->back()->withInput()->with('qerrors', $this->validator);
            }

            $date = $request->getPost('date');

            $times = [
                ['start' => '09:00:00', 'end' => '10:00:00'],
                ['start' => '10:00:00', 'end' => '11:00:00'],
                ['start' => '11:00:00', 'end' => '12:00:00'],
                ['start' => '13:00:00', 'end' => '14:00:00'],
                ['start' => '14:00:00', 'end' => '15:00:00'],
                ['start' => '15:00:00', 'end' => '16:00:00'],
                ['start' => '16:00:00', 'end' => '17:00:00'],
                ['start' => '17:00:00', 'end' => '18:00:00'],
            ];

            $schedModel = new ScheduleModel();
            $actModel = new UseractivitiesModel();
            $user = session()->get('user');
            $userId = $user['userId'];
            $userEmail = $user['userEmail'];

            foreach ($times as $time) {
                $start = $time['start'];
                $end = $time['end'];

                $insert = $schedModel->insert([
                    'schedDate'   => $date,
                    'schedStart'  => $start,
                    'schedEnd'    => $end,
                    'schedStatus' => 'Available'
                ]);

                if ($insert) {
                    $actLog = "User {$userEmail} added a new schedule on {$date} from {$start} to {$end}.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Schedule has been successfully created!');
        }


    public function editSched(){
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;
        $schedId = $request->getGet('id');

        $validateForm = $this->validate([
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Date field is required!'
                ]
                ],
            'start' => [
                 'rules' => 'required',
                'errors' => [
                    'required' => 'Start time field is required!'
                ]
            ],
            'end' => [
                 'rules' => 'required',
                'errors' => [
                    'required' => 'End time field is required!'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('updateErrors', $this->validator)->with('updateErrorId', $schedId);   
        }else{
            $date = $request->getPost('date');
            $start = $request->getPost('start');
            $end = $request->getPost('end');
            $schedModel = new ScheduleModel();
            $update = $schedModel->update($schedId, [
                'schedDate' => $date,
                'schedStart' => $start,
                'schedEnd' => $end,
                'schedStatus' => 'Available'
            ]);

            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have edited a schedule for.".$date." starting ".$start." to ".$end.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Schedule has been successfully updated!');
            }else{
                return redirect()->back()->with('error', 'Soomething went wrong try again!');
            }
        }

    }


    //filters

        public function filter_app(){
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;
        $validateForm = $this->validate([
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('error', 'Input something first before searching records!');
        }else{
            $date = $request->getPost('date');

            return redirect()->to('/clinic/appointments?date='.$date);
        }
    }

    public function filterSched(){
        //middleware
        $check = $this->checkAccessVet();
        if ($check) return $check;

        $request = $this->request;
        $validateForm = $this->validate([
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('error', 'Input something first before searching records!');
        }else{
            $date = $request->getPost('date');

            return redirect()->to('/clinic/schedules?date='.$date);
        }
    }
}
