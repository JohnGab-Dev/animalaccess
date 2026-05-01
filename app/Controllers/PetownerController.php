<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AppBookingModel;
use App\Models\AppointmentModel;
use App\Models\NotificationModel;
use App\Models\PetModel;
use App\Models\PetOwnerModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;
use App\Models\ScheduleModel;
use App\Models\ServiceConductedModel;
use App\Models\ServiceModel;
use App\Models\UseraccountModel;
use App\Models\UseractivitiesModel;
use CodeIgniter\HTTP\ResponseInterface;

class PetownerController extends BaseController
{
    public function home()
    {   
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $userId = session()->get('user')['userId'];
        $useraccountModel = new UseraccountModel();
        $find = $useraccountModel->find($userId);

        if($find){
            if($find['userStatus'] == 'Unverified' || $find['userStatus'] == 'Disabled'){
                return view('pages/non_verified', ['title' => 'Animal Access | Forbidden Access']);
            }
        }
            $petownerModel = new PetOwnerModel();
            
            $findUser = $petownerModel->where('pet_owner.userId', $userId)->join('useraccount', 'useraccount.userId = pet_owner.userId')->first();

            $ownerId = $findUser['ownerId'];

            $appModel = new AppointmentModel();
            $upApp = $appModel->where('ownerId', $ownerId)->where('appDate >=', date('Y-m-d'))->orderBy('appDate', 'ASC')->first();

            $petModel = new PetModel();
            $pets = $petModel->where('ownerId', $ownerId)->where('petStatus', 'Enabled')->orderBy('petName', 'ASC')->findAll();
            return view('petowner/home', ['title' => 'Animal Access | Home', 'owner' => $findUser, 'pets' => $pets, 'app' => $upApp]);
    }

    public function manage_pet(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $petId = $request->getGet('id');

        $petModel = new PetModel();
        $fetchAll = $petModel->select('pet.*')->where('petId', $petId)->join('pet_owner', 'pet_owner.ownerId = pet.ownerId')->first();

        $servconModel = new ServiceConductedModel();
        $findRecord = $servconModel->select('service_conducted.*, petmedhist.*, service.*, petmedhist.created_at as date_created')->where('service_conducted.petId', $petId)->join('petmedhist', 'petmedhist.servconId = service_conducted.servconId')->join('service', 'service.servId = service_conducted.servId')->orderBy('service_conducted.created_at', 'DESC')->findAll();
        if($fetchAll){
            return view('petowner/manage_pet', ['title' => 'Animal Access | Manage Pet', 'pet' => $fetchAll, 'records' => $findRecord]);
        }
        return view('petowner/manage_pet', ['title' => 'Animal Access | Manage Pet']);
    }


    public function changepass(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        return view('petowner/changepassword', ['title' => 'Animal Access | Change Pet Owner Password']);
    }

    public function appointments(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $userId = session()->get('user')['userId'];
        $useraccountModel = new UseraccountModel();
        $petownerModel = new PetOwnerModel(); 
        $findUser = $petownerModel->where('pet_owner.userId', $userId)->join('useraccount', 'useraccount.userId = pet_owner.userId')->first();
        $ownerId = $findUser['ownerId'];

        $db = db_connect();
        $sql = "SELECT * FROM appointment JOIN pet_owner ON pet_owner.ownerId = appointment.ownerId JOIN pet ON pet.petId = appointment.petId JOIN service ON service.servId = appointment.servId WHERE appointment.ownerId = '$ownerId' ORDER BY appointment.appDate DESC";

        $query = $db->query($sql);
        $apps = $query->getResultArray();


        return view('petowner/appointments', ['title' => 'Animal Access | My Appointments', 'apps' => $apps]);
    }

    public function book_appointment(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $userId = session()->get('user')['userId'];
        $useraccountModel = new UseraccountModel();
        $petownerModel = new PetOwnerModel(); 
        $findUser = $petownerModel->where('pet_owner.userId', $userId)->join('useraccount', 'useraccount.userId = pet_owner.userId')->first();
        $ownerId = $findUser['ownerId'];

        $request = $this->request;
        $date = $request->getGet('date');
        $params = [];
        $db = db_connect();
        $sql = "SELECT * FROM schedule";

        if ($date) {
             $sql .= " WHERE schedDate = ? 
                    AND schedStatus = 'Available' 
                    ORDER BY schedStart ASC";
            $params = [$date];
        } else {
            $date = date('Y-m-d');
            $sql .= " WHERE (schedDate > ? 
                    OR (schedDate = ? AND schedStart > CURTIME())) 
                    AND schedStatus = 'Available' 
                    ORDER BY schedDate ASC, schedStart ASC";
            $params = [$date, $date];
        }

        $query = $db->query($sql, $params);
        $scheds = $query->getResultArray();

        $servModel = new ServiceModel();
        $servs = $servModel->where('servStatus', 'Available')->where('servStatus !=', 'Disabled')->findAll();

        $petModel = new PetModel();
        $pets = $petModel->where('ownerId', $ownerId)->findAll();

        $vetowner = $useraccountModel->join('vet_owner', 'useraccount.userId = vet_owner.userId')->first();

        $today = date('Y-m-d');

        $sql2 = "SELECT * FROM schedule 
                WHERE schedDate >= ?
                ORDER BY schedDate ASC, schedStart ASC";

        $query2 = $db->query($sql2, [$today]);
        $schedules = $query2->getResultArray();

        $vets = $useraccountModel->join('vet_staff', 'useraccount.userId = vet_staff.userId')->where('useraccount.userType', 'vet')->findAll();

        if($scheds){
            return view('petowner/book', ['title' => 'Animal Access | Book An Appointment', 'scheds' => $scheds, 'vetowner' => $vetowner, 'vets' => $vets, 'pets' => $pets, 'servs' => $servs, 'schedules' => $schedules]);
        }
        return view('petowner/book', ['title' => 'Animal Access | Book An Appointment', 'schedules' => $schedules]);
    }

    public function add_pet(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $request = $this->request;
        
        $validateForm = $this->validate([
            'name' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Petname field is required!',
                    'min_length' => 'Petname must consists of atleast 2 characters!'
                ]
                ],
            'bday' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Birthdate field is required!',  
                ]
                ],
            'type' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Pet type field is required!',
                    'min_length' => 'Pet type must consists of atleast 2 characters!'
                ]
                ],
            'breed' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Pet breed field is required!',
                    'min_length' => 'Pet breed must consists of atleast 2 characters!'
                ]
                ],
            'weight' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pet weight field is required!',
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $id = $request->getGet('id');
            $name = $request->getPost('name');
            $bday = $request->getPost('bday');
            $type = $request->getPost('type');
            $breed = $request->getPost('breed');
            $weight = $request->getPost('weight');
            $other_type = $request->getPost('other_type');
            $other_breed = $request->getPost('other_breed');

            $petsmodel = new PetModel();

            if($type == 'Others' && $breed == 'Others'){

                if($other_type == '' || $other_breed == ''){
                    return redirect()->back()->withInput()->with('error', 'Other type or breed field is required!');
                }else{
                    $insert = $petsmodel->insert([
                    'ownerId' => $id, 
                    'petName' => $name, 
                    'petBday' => $bday,
                    'petType' => $other_type,
                    'petBreed' => $other_breed,
                    'petWeight' => $weight,
                    'petClinicState' => 'Unverified'
                ]);
                }
                
            }else if($type != 'Others' && $breed == 'Others'){
                if($other_breed == ''){
                    return redirect()->back()->withInput()->with('error', 'Other breed field is required!');
                }else{
                        $insert = $petsmodel->insert([
                        'ownerId' => $id, 
                        'petName' => $name, 
                        'petBday' => $bday,
                        'petType' => $type,
                        'petBreed' => $other_breed,
                        'petWeight' => $weight,
                        'petClinicState' => 'Unverified'
                    ]);
                }
            }else if($type != 'Others' && $breed != 'Others'){
                $insert = $petsmodel->insert([
                    'ownerId' => $id,
                    'petName' => $name, 
                    'petBday' => $bday,
                    'petType' => $type,
                    'petBreed' => $breed,
                    'petWeight' => $weight,
                    'petClinicState' => 'Unverified'
                ]);
            }

            if($insert){

                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();

                $title = 'Announcement';
                $msg = 'Hi Pet Owner!
                We noticed you’ve added a new pet. To have your pet’s status changed to verified, simply avail any service with your pet at Animal Access Veterinary Clinic.
                Thank you for trusting us to care for your beloved companion! 🐾';

                $notifModel = new NotificationModel();
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
                $actLog = "User ".$userEmail." has added new pet named .".$name;
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);


                $ownerModel = new PetOwnerModel();

                $milestones = [
                    6, 
                    18,  
                    30,  
                    42,
                    54,
                    66
                ];
                
                foreach ($milestones as $months) {
                    
                    $minDate = date('Y-m-d', strtotime("-$months months -7 days"));
                    $maxDate = date('Y-m-d', strtotime("-$months months +7 days"));

                    if($bday >= $minDate && $bday <= $maxDate){
                        $petowner = $ownerModel->where('userId', $userId)->first();

                        $notifData = [
                            'userId' => $userId,
                            'notifTitle'   => 'Announcement',
                            'notifMsg' => "Hello " .$petowner['ownerFname'].", Your pet ".$name." is now about {$months} months old. This is the recommended time for their anti-rabies vaccination. Please visit our clinic at your earliest convenience. Our team will be happy to assist and take great care of your pet.",
                            'notifStatus'  => 'UNREAD',
                        ];

                        $exists = $notifModel
                            ->where('userId', $userId)
                            ->where('notifMsg', "Hello " .$petowner['ownerFname'].", Your pet ".$name." is now about {$months} months old. This is the recommended time for their anti-rabies vaccination. Please visit our clinic at your earliest convenience. Our team will be happy to assist and take great care of your pet.")
                            ->first();

                        if (!$exists) {
                            $notifModel->insert($notifData);
                        }
                    }
                }
                return redirect()->back()->with('success', 'Pet added succesfully!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }


    public function update_pet(){
        //middleware
       if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $petId = $request->getGet('id');

        $img = $request->getFile('petImg');

        if(!$img->isValid()){
            return redirect()->back()->with('error', 'Pet Image is Invalid!');
        }else{
            $petModel = new PetModel();
            $find = $petModel->find($petId);
            $petImg = $find['petProfile'];

            if($petImg != ''){
                $filePath = FCPATH . 'uploads/' . $petImg;
                $deleteImg = unlink($filePath);
                if(!$deleteImg){
                    return redirect()->back()->with('error', 'Failed to update pets profile, Try again!');
                }else{
                    $newNameImg = $img->getRandomName();
                    $moveFile = $img->move('uploads/', $newNameImg);
                    if($moveFile){
                        $update = $petModel->update($petId, [
                            'petProfile' => $newNameImg
                        ]);

                        $userId = session()->get('user')['userId'];
                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." has updated his/her pets profile picture.";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);
                        if($update){
                            return redirect()->back()->with('success', 'Pets profile updated successfully!');
                        }else{
                            return redirect()->back()->withInput()->with('error', 'Something went wrong, Try again!');
                        }
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }
            }else{
                    $newNameImg = $img->getRandomName();
                    $moveFile = $img->move('uploads/', $newNameImg);

                    if($moveFile){
                            $update = $petModel->update($petId, [
                            'petProfile' => $newNameImg
                        ]);
                        if($update){
                            $userId = session()->get('user')['userId'];
                            $userEmail = session()->get('user')['userEmail'];
                            $actModel = new UseractivitiesModel();
                            $actLog = "User ".$userEmail." has updated his/her pets profile picture.";
                            $actModel->insert([
                                'userId' => $userId,
                                'actLog' => $actLog
                            ]);
                            return redirect()->back()->with('success', 'Pets profile updated successfully!');
                        }else{
                            return redirect()->back()->withInput()->with('error', 'Something went wrong, Try again!');
                        }
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }    
            }
            
        }
    }

    public function book(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $request = $this->request;
        $schedId = $request->getGet('id');

        $userId = session()->get('user')['userId'];
        $petownerModel = new PetOwnerModel(); 
        $findUser = $petownerModel->where('pet_owner.userId', $userId)->join('useraccount', 'useraccount.userId = pet_owner.userId')->first();
        $ownerId = $findUser['ownerId'];

        $validateForm = $this->validate([
            'petId' => [
                'rules' => 'required',
                'errors' => [
                'required' => 'Please select a pet'
                ]
            ],
            'servId' => [
                'rules' => 'required',
                'errors' => [
                'required' => 'Please select a service'
                ]
            ],
            'vetId' => [
                'rules' => 'required',
                'errors' => [
                'required' => 'Please select a vet'
                ]
            ],
            'purp' => [
                'rules' => 'required',
                'errors' => [
                'required' => 'Purpose field is required'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator)->with('errorId', $schedId);
        }else{  
            $schedModel = new ScheduleModel();
            $sched = $schedModel->find($schedId);

            if($sched && $sched['schedStatus'] != 'Unavailable'){
                $schedDate = $sched['schedDate'];
                $schedStart = $sched['schedStart'];
                $schedEnd = $sched['schedEnd'];

                $petId = $request->getPost('petId');
                $vetId = $request->getPost('vetId');
                $servId = $request->getPost('servId');
                $purp = $request->getPost('purp');
                

                $appModel = new AppointmentModel();
                $bookModel = new AppBookingModel();

                $insert = $appModel->insert([
                    'ownerId' => $ownerId,
                    'servId' => $servId,
                    'petId' => $petId,
                    'vetId' => $vetId,
                    'appSpecificPurpose' => $purp,
                    'appStart' => $schedStart,
                    'appEnd' => $schedEnd,
                    'appDate' => $schedDate,
                    'appType' => 'Booking',
                    'appStatus' => 'Pending'
                ]);

                if($insert){
                    $update = $schedModel->update($schedId, [
                        'schedStatus' => 'Unavailable'
                    ]);

                    $appId = $appModel->getInsertID();
                    $insertBook = $bookModel->insert([
                        'appId' => $appId,
                        'schedId' => $schedId
                    ]);

                    if($update && $insertBook){

                        $date = date('F j, Y', strtotime($schedDate));
                        $start = date('g:i A', strtotime($schedStart));
                        $end = date('g:i A', strtotime($schedEnd));
                        $notifModel = new NotificationModel();
                        $msg = "See you at our clinic on ".$date." at ".$start;
                        $title = "Appointment Booked Successfully";
                        
                        $notifModel->insert([
                            'userId' => $userId,
                            'notifTitle' => $title,
                            'notifMsg' => $msg,
                        ]);

                        $email = session()->get('user')['userEmail'];
                        $notifModel->insert([
                            'userId' => $vetId,
                            'notifTitle' => 'Appointment Booking Notice',
                            'notifMsg' => 'Petowner '.$email.' has booked an appointment!',
                        ]);

                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." has booked an appointment.";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);

                        $petownerModel = new PetOwnerModel();
                        $petModel = new PetModel();
                        $serviceModel = new ServiceModel();
                        $serv = $serviceModel->find($servId);
                        $servName = $serv['servName'];
                        $pet = $petModel->find($petId);
                        $petName = $pet['petName'];
                        $petowner = $petownerModel->where('userId', $userId)->first();
                        $owner = $petowner['ownerSurname'];
                
                        $curr_date = date('Y-m-d');

                        if($curr_date == $schedDate){
                            $msg = "
                                    <p>Dear Mr/Mrs ".$owner.",</p>
                                    <p>This is a friendly reminder about your upcoming appointment:</p>
                                    <ul>
                                        <li><strong>Date:</strong> ".$date."</li>
                                        <li><strong>Time:</strong> ".$start." – ". $end."</li>
                                        <li><strong>Pet:</strong> ".$petName."</li>
                                        <li><strong>Service Availed:</strong> ".$servName."</li>
                                        <li><strong>Location:</strong> Animal Access Veterinary Clinic</li>
                                    </ul>
                                    <p>We look forward to seeing you and your pet!</p>
                                    <p>If you have further concerns or questions please contact us at +63-9776136181</p>
                                    <p>or message us in this <a href='https://www.facebook.com/profile.php?id=100064311751784'>link.</a></p>
                                    <br>
                                    <p>Best regards,<br>
                                    <strong>Animal Access Veterinary Clinic</strong></p>
                                ";

                                $email = \Config\Services::email();
                                $email->setFrom('animalaccess2025@gmail.com', 'Animal Access Veterinary Clinic'); 
                                $email->setTo($userEmail); 
                                $email->setSubject('Appointment Reminder');
                                $email->setMessage($msg);
                                $email->setMailType('html');
                
                                if($email->send()) {
                                    $appModel->update($appId, ['email_sent' => 1]);
                                    $notifMsg = "Reminder: You have appointment this ".$date." which will start from ".$start." to ".$end;
                                    $notifModel->insert([
                                        'userId' => $userId,
                                        'notifTitle' => "Appointment Reminder",
                                        'notifMsg' => $notifMsg
                                    ]);
                                }
                        }
                
                        return redirect()->back()->with('success', 'You have successfully booked an appointment');
                        
                    }else{
                         return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }

            }else{
                return redirect()->back()->with('error', 'Scheduled is unavailable, try other');
            }  
            
        }
    }

    public function products(){
            $request = $this->request;
            $catId = $request->getGet('cat');
            $search = $request->getGet('search');
            $page = $request->getGet('page');

            $db = db_connect();
            $sql = "SELECT * FROM product WHERE prodStatus != 'Disabled'";
            $params = [];

            if($search) {
                $search = urldecode($search);
                $sql .= " AND prodName LIKE ? ORDER BY prodName ASC";
                $params[] = "%$search%";
            }elseif($catId){
                $sql .= " AND prodcatId = ? ORDER BY prodName ASC";
                $params[] = "$catId";
            }else{
                if($page){ 
                    $offset = $page * 10;
                    $sql .= " ORDER BY prodName ASC LIMIT 10 OFFSET $offset ";
                }else{
                    $sql .= " ORDER BY prodName ASC LIMIT 10 OFFSET 0 ";
                }
                
            }

            $query = $db->query($sql, $params);
            $prods = $query->getResultArray();

            $prodcatModel = new ProductCategoryModel();
            $prodCats = $prodcatModel->orderBy('prodType', 'ASC')->findAll();

            $count_all = (new ProductModel())->where('prodStatus !=', 'Disabled')->countAllResults();

            return view('petowner/products', [
                'title' => 'Animal Access | Products',
                'prods' => $prods,
                'prodCats' => $prodCats,
                'count_of_prods' => $count_all,
            ]);
        }

    //filters
    public function filter_book(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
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
            $search = $request->getPost('date');

            return redirect()->to('/petowner/book-appointment?date='.$search);
        }
        
    }

    public function notifRead(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'pet_owner'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $id = $request->getGet('id');
        $linkto = $request->getGet('linkto');

        $notifModel = new NotificationModel();
        
        if($id){
            $update = $notifModel->update($id, [
                'notifStatus' => 'READ'
            ]);

            if($update){
                if($linkto == 'app'){
                    return redirect()->to('/petowner/appointments');
                }else if($linkto == 'home'){
                    return redirect()->to('/petowner/book-appointment');
                }
            }
        }else{
            $userId = session()->get('user')['userId'];
            $update = $notifModel->where('userId', $userId)
                        ->where('notifStatus', 'UNREAD')
                        ->set(['notifStatus' => 'READ'])
                        ->update();

            if($update){
                return redirect()->back();
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }

    
    public function filter_prod(){
        $request = $this->request;
        $validateForm = $this->validate([
            'search' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('error', 'Input something first before searching records!');
        }else{
            $search = $request->getPost('search');

            return redirect()->to('/petowner/products-view?search='.$search);
        }
    }


}
