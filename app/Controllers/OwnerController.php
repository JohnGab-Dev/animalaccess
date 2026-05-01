<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\NextAppschedModel;
use App\Models\NotificationModel;
use App\Models\PetmedhistModel;
use App\Models\PetModel;
use App\Models\PetOwnerModel;
use App\Models\ProductStockInModel;
use App\Models\ScheduleModel;
use App\Models\ServiceConductedModel;
use App\Models\ServiceModel;
use App\Models\ServiceProductUsedModel;
use App\Models\UseraccountModel;
use App\Models\UseractivitiesModel;
use App\Models\VetOwnerModel;
use App\Models\VetStaffModel;
use CodeIgniter\HTTP\ResponseInterface;
use PDO;

class OwnerController extends BaseController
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
            
            $allowedRoles = ['vet_owner', 'vet','admin'];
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
        
    //dashboard
    public function index()
    {   
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;  

        $petrecModel = new PetmedhistModel();
        $count_pet_records = $petrecModel->countAllResults();

        $appModel = new AppointmentModel();
        $count_pending = $appModel->where('appStatus', 'Pending')->countAllResults();

        $useraccountModel = new UseraccountModel();
        $count_petowners = $useraccountModel->where('userType', 'pet_owner')->where('userStatus !=', 'Disabled')->where('userStatus !=', 'Unverified')->where('userStatus !=', 'Unverified-Declined')->countAllResults();

        $petModel = new PetModel();
        $count_pets = $petModel->countAllResults();

        $prodstockinModel = new ProductStockInModel();
        $count_expired = $prodstockinModel->where('stockinStatus', 'Near Expiry')->where('stockinStatus', 'Expired')->where('stockinStatus', 'Expired-Consumed')->countAllResults();

        $db = db_connect();
        $sql = "SELECT service.servName, COUNT(service_conducted.servId) as count_com FROM service_conducted JOIN service ON service.servId = service_conducted.servId GROUP BY service_conducted.servId ORDER BY COUNT(service_conducted.servId) DESC LIMIT 5";
        $query = $db->query($sql);
        $comCase = $query->getResultArray();

        $servconModel = new ServiceConductedModel();
        $servcons = $servconModel
                ->select('DATE(created_at) as date_created, COUNT(DATE(created_at)) as count')
                ->groupBy('DATE(created_at)')
                ->findAll(7);

        return view('clinic/dashboard', [
            'title' => 'Animal Access | Owners Dashboard', 
            'count_pet_records' => $count_pet_records,
            'count_pending' => $count_pending,
            'count_petowners' => $count_petowners,
            'count_pets' => $count_pets,
            'count_expired' => $count_expired,
            'comCases' => $comCase,
            'servcons' => $servcons
        ]);
        
    }
 
    //pet owners and pets
    public function petowners()
    {
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $db = db_connect();

        $sql = "SELECT * 
                FROM useraccount 
                JOIN pet_owner ON pet_owner.userId = useraccount.userId 
                WHERE useraccount.userStatus = 'Verified'";

        $params = [];

        if ($search) {
            if($col == 'Email'){
                $search = urldecode($search);
                $sql .= " AND useraccount.user$col LIKE ? ORDER BY pet_owner.ownerSurname ASC";
            }else{
                $sql .= " AND pet_owner.owner$col LIKE ? ORDER BY pet_owner.ownerSurname ASC";
            }
            $params[] = "%$search%";
        }else{
            if($page){
                $offset = $page * 10;
                $sql .= " ORDER BY pet_owner.ownerSurname ASC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY pet_owner.ownerSurname ASC LIMIT 10 OFFSET 0 ";
            }
        }

        $query = $db->query($sql, $params);
        $pet_owners = $query->getResultArray();

        $petsmodel = new PetModel();
        $pets = $petsmodel->where('petStatus !=', 'Disabled')->findAll();

        $usersModel = new UseraccountModel();
        $count_owners = $usersModel->where('userStatus', 'Verified')->where('userType', 'pet_owner')->countAllResults();

        return view('clinic/users', ['title' => 'Animal Access | Pet Owners', 'petowners'  => $pet_owners, 'pets' => $pets, 'count_of_owners' => $count_owners]);
    }

    public function manage_petowners(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        if($id){
            $petownerModel = new PetOwnerModel();
            
            $find = $petownerModel->where('pet_owner.ownerId', $id)->join('useraccount', 'useraccount.userId = pet_owner.userId')->first();
            if(!empty($find)){
                $petModel = new PetModel();
                $pets = $petModel->where('ownerId', $id)->where('petStatus', 'Enabled')->orderBy('petName', 'ASC')->findAll();
                if($pets){
                    return view('clinic/managePetowner', ['title' => 'Animal Access | A pet owner', 'owner' => $find, 'pets' => $pets]);
                }else{
                    return view('clinic/managePetowner', ['title' => 'Animal Access | A pet owner', 'owner' => $find]);
                }

            }else{
                return redirect()->back()->with('error', 'Something went wrong. Try again!');
            }
        }else{
            return redirect()->back()->with('error', 'Something went wrong. Try again!');
        }
        return view('clinic/managePetowner', ['title' => 'Animal Access | A pet owner']);  
    }

    public function add_pet(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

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
                    'petWeight' => $weight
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
                        'petWeight' => $weight
                    ]);
                }
            }else if($type != 'Others' && $breed != 'Others'){
                $insert = $petsmodel->insert([
                    'ownerId' => $id,
                    'petName' => $name, 
                    'petBday' => $bday,
                    'petType' => $type,
                    'petBreed' => $breed,
                    'petWeight' => $weight
                ]);
            }

            if($insert){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." has added new pet named .".$name;
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'New pet added Successfully');
            }else{
                return redirect()->back()->with('error', 'Something went wrong. Try again!');
            }

        }
    }

    public function update_petowner(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        
        $validateForm = $this->validate([
            'fname' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'First name field is required!',
                    'min_length' => 'First name should consist of atleast 2 characters'
                ]
                ],
            'lname' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Last name field is required!',
                    'min_length' => 'Last name should consist of atleast 2 characters'
                ]
                ],
            'cpnum' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Contact Number field is required!'
                ]
                ],
            'address' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Address field is required!',
                    'min_length' => 'Address should consist of atleast 2 characters'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('updateErrors', $this->validator);
        }else{
            $id = $request->getGet('id');
            $fname = $request->getPost('fname');
            $mname = $request->getPost('mname');
            $lname = $request->getPost('lname');
            $cpnum = $request->getPost('cpnum');
            $address = $request->getPost('address');
            
            $petownerModel = new PetOwnerModel();
            $update = $petownerModel->update($id, [
                'ownerFname' => $fname,
                'ownerMname' => $mname,
                'ownerSurname' => $lname,
                'ownerCpnum' => $cpnum,
                'ownerAddress' => $address
            ]);

            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." has updated the information of pet owner ".$lname.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Pet owners information, successfully updated!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }

        }
    }

    public function manage_pet(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $petId = $request->getGet('id');

        $petModel = new PetModel();
        $pet = $petModel->select('pet.petId, pet.ownerId, pet.petName, pet.petType, pet.petBreed, pet.petBday,pet.petProfile, pet.petWeight, pet_owner.ownerSurname, pet.petClinicState')->where('petId', $petId)->join('pet_owner', 'pet_owner.ownerId = pet.ownerId')->first();

        $servconModel = new ServiceConductedModel();
        $findRecord = $servconModel->select('service_conducted.*, petmedhist.*, service.*, petmedhist.created_at as date_created')->where('service_conducted.petId', $petId)->join('petmedhist', 'petmedhist.servconId = service_conducted.servconId')->join('service', 'service.servId = service_conducted.servId')->orderBy('service_conducted.created_at', 'DESC')->findAll();
        return view('clinic/managePet', [
            'title' => 'Animal Access | Manage Pet', 
            'pet' => $pet ?? null,
            'records' => $findRecord ?? []
        ]);
    }

    public function update_pet(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;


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
            return redirect()->back()->with('errors', $this->validator);
        }else{
            $petId = $request->getGet('id');
            $name = $request->getPost('name');
            $bday = $request->getPost('bday');
            $type = $request->getPost('type');
            $breed = $request->getPost('breed');
            $weight = $request->getPost('weight');
            
            $petModel = new PetModel();
            $find = $petModel->find($petId);
            $ownerId = $find['ownerId'];

            $update = $petModel->update($petId, [
                'ownerId' => $ownerId,
                'petName' => $name, 
                'petBday' => $bday,
                'petType' => $type,
                'petBreed' => $breed,
                'petWeight' => $weight
            ]);

            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." has updated pet information of .".$name.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Pets information successfully updated!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }

    public function archive_petowner(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $petownerModel = new UseraccountModel();
        $archive = $petownerModel->update($id, [
            'userStatus' => 'Disabled'
        ]);

        if($archive){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have archived a pet owner.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
            return redirect()->to('/clinic/petowners')->with('success', 'Pet owners account disabled successfully');
        }else{
            return redirect()->to('/clinic/petowners')->with('error', 'Something went wrong, Try again!');
        }
    }

    public function archive_pet(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;


        $request = $this->request;
        $petId = $request->getGet('id');

        $petModel = new PetModel();

        $findPet = $petModel->find($petId);
        $id = $findPet['ownerId'];

        $archive = $petModel->update($petId, [
            'petStatus' => 'Disabled'
        ]);

        if($archive){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have archived a pet.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
            return redirect()->to('/clinic/manage-petowners?id='.$id)->with('success', 'Pet information has been archived successfully');
        }else{
            return redirect()->to('/clinic/petowners?id='.$id)->with('error', 'Something went wrong, Try again!');
        }
    }



    //staffs
    public function staff()
    {
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $db = db_connect();
        $sql = "SELECT * FROM useraccount JOIN vet_staff ON vet_staff.userId = useraccount.userId WHERE useraccount.userStatus = 'Verified'";

        $params = [];

        if ($search) {
            if($col == 'Email'){
                $search = urldecode($search);
                $sql .= " AND useraccount.user$col LIKE ? ORDER BY vet_staff.staffSurname ASC";
            }else{
                $sql .= " AND vet_staff.staff$col LIKE ? ORDER BY vet_staff.staffSurname ASC";
            }
            $params[] = "%$search%";
        }else{
            if($page){
                $offset = $page * 10;
                $sql .= " ORDER BY vet_staff.staffSurname ASC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY vet_staff.staffSurname ASC LIMIT 10 OFFSET 0 ";
            }
            
        }

        $query = $db->query($sql, $params);
        $staffs = $query->getResultArray();

        $usersModel = new UseraccountModel();
        $count_staffs = $usersModel->where('userStatus', 'Verified')->where('userType', 'vet_staff')->countAllResults();

        if($staffs){
            return view('clinic/staff', ['title' => 'Animal Access | Staffs', 'staffs' => $staffs, 'count_of_staffs' => $count_staffs]);
        }

        return view('clinic/staff', ['title' => 'Animal Access | Staffs']);
    }

    public function update_staff(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $validateForm = $this->validate([
            'fname' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'First name field is required!',
                    'min_length' => 'First name should consist of atleast 2 characters'
                ]
                ],
            'lname' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Last name field is required!',
                    'min_length' => 'Last name should consist of atleast 2 characters'
                ]
                ],
            'cpnum' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Contact Number field is required!'
                ]
                ],
            'address' => [
                'rules' => 'required|min_length[2]',
                'errors' => [
                    'required' => 'Address field is required!',
                    'min_length' => 'Address should consist of atleast 2 characters'
                ]
                ],
            'role' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Access role field is required!',
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('updateErrors', $this->validator)->with('updateErrorId', $id);
        }else{
            
            $fname = $request->getPost('fname');
            $mname = $request->getPost('mname');
            $lname = $request->getPost('lname');
            $cpnum = $request->getPost('cpnum');
            $address = $request->getPost('address');
            $role = $request->getPost('role');
            
            $staffModel = new VetStaffModel();
            $update = $staffModel->update($id, [
                'staffFname' => $fname,
                'staffMname' => $mname,
                'staffSurname' => $lname,
                'staffCpnum' => $cpnum,
                'staffAddress' => $address
            ]);

            $useraccountModel = new UseraccountModel();
            $findUser = $staffModel->find($id);
            $userId = $findUser['userId'];
            $useraccountModel->update($userId, [
                'userType' => $role
            ]);

            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." has updated information of staff".$lname.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Staffs information, successfully updated!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }
    public function archive_staff(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $userModel = new UseraccountModel();
        $archive = $userModel->update($id, [
            'userStatus' => 'Disabled'
        ]);

        if($archive){
            $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have archived a staff.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
            return redirect()->to('/clinic/staff')->with('success', 'Staff account disabled successfully');
        }else{
            return redirect()->to('/clinic/staff')->with('error', 'Something went wrong, Try again!');
        }
    }


    //user entries
    public function userEntry_petowner()
    {
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $db = db_connect();
        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $sql = "SELECT * FROM useraccount JOIN pet_owner ON pet_owner.userId = useraccount.userId WHERE useraccount.userStatus = 'Unverified'";

        $params = [];

        if ($search) {
            if($col == 'Email'){
                $search = urldecode($search);
                $sql .= " AND useraccount.user$col LIKE ? ORDER BY pet_owner.ownerSurname ASC";
            }else{
                $sql .= " AND pet_owner.owner$col LIKE ? ORDER BY pet_owner.ownerSurname ASC";
            }
            $params[] = "%$search%";
        }else{
            if($page){
                $offset = $page * 10;
                $sql .= " ORDER BY pet_owner.ownerSurname ASC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY pet_owner.ownerSurname ASC LIMIT 10 OFFSET 0 ";
            }
        }

        $query = $db->query($sql, $params);
        $petowners = $query->getResultArray();

        $userModel = new UseraccountModel();
        $count_all = $userModel->where('userStatus', 'Unverified')->where('userType', 'pet_owner')->countAllResults();

        if ($petowners) {
            return view('clinic/userEntry_petowner', [
                'title' => 'Animal Access | User Entry Permissions',
                'petowners' => $petowners ?? [],
                'count_of_owners' => $count_all
            ]);
        }

        return view('clinic/userEntry_petowner', ['title' => 'Animal Access | User Entry Permissions']);
    }

    public function userEntry_staff()
    {
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $db = db_connect();
        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $sql = "SELECT * FROM useraccount JOIN vet_staff ON vet_staff.userId = useraccount.userId WHERE useraccount.userStatus = 'Unverified'";

        $params = [];

        if ($search) {
            if($col == 'Email'){
                $search = urldecode($search);
                $sql .= " AND useraccount.user$col LIKE ? ORDER BY vet_staff.staffSurname ASC";
            }else{
                $sql .= " AND vet_staff.staff$col LIKE ? ORDER BY vet_staff.staffSurname ASC";
            }
            $params[] = "%$search%";
        }else{
            if($page){
                $offset = $page * 10;
                $sql .= " ORDER BY vet_staff.staffSurname ASC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY vet_staff.staffSurname ASC LIMIT 10 OFFSET 0 ";
            }
            
        }

        $query = $db->query($sql, $params);
        $staffs = $query->getResultArray();

        $userModel = new UseraccountModel();
        $count_all = $userModel->where('userStatus', 'Unverified')->where('userType', 'pet_owner')->countAllResults();

        if (!empty($staffs)) {
            return view('clinic/userEntry_staff', [
                'title' => 'Animal Access | User Entry Permissions',
                'staffs' => $staffs ?? [],
                'count_of_staffs' => $count_all
            ]);
        }

        return view('clinic/userEntry_staff', ['title' => 'Animal Access | User Entry Permissions']);
    }

    // public function decline_owners_entry(){
    //     $check = $this->checkAccess();
    //     if ($check) return $check;

    //     $request = $this->request;
    //     $id = $request->getGet('id');

    //     $userModel = new UseraccountModel();
    //     // $del = $userModel->delete($id);
    //     $update = $userModel->update($id, [
    //         'userStatus' => 'Unverified-Declined'
    //     ]);
    //     if($update){
    //         return redirect()->back()->with('success', 'Users access denied!');
    //     }else{
    //         return redirect()->back()->with('error', 'Something went wrong, Try again!');
    //     }
    // }

    public function accept_owners_entry(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $userModel = new UseraccountModel();
        $update = $userModel->update($id, [
            'userStatus' => 'Verified'
        ]);
        if($update){
            $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have accepted entry request of a pet owner";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
            return redirect()->back()->with('success', 'Users access granted!');
        }else{
            return redirect()->back()->with('error', 'Something went wrong, Try again!');
        }

    }
    // public function decline_staff_entry(){
    //     $check = $this->checkAccess();
    //     if ($check) return $check;

    //     $request = $this->request;
    //     $id = $request->getGet('id');

    //     $userModel = new UseraccountModel();
    //     // $del = $userModel->delete($id);
    //     $update = $userModel->update($id, [
    //         'userStatus' => 'Unverified-Declined'
    //     ]);
    //     if($update){
    //         return redirect()->back()->with('success', 'Users access denied!');
    //     }else{
    //         return redirect()->back()->with('error', 'Something went wrong, Try again!');
    //     }
    // }

    public function accept_staff_entry(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');
        $userModel = new UseraccountModel();
        $update = $userModel->update($id, [
            'userStatus' => 'Verified'
        ]);
        if($update){
            $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have accepted entry request of a staff";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
            return redirect()->back()->with('success', 'Users access granted!');
        }else{
            return redirect()->back()->with('error', 'Something went wrong, Try again!');
        }
    }
    


    //filter

    public function petowner_search(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;

        $validateForm = $this->validate([
            'search' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('errors', $this->validator);
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/petowners?search='.$search."&col=".$col);
        }
    }

    public function staff_search(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;

        $validateForm = $this->validate([
            'search' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('errors', $this->validator);
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/staff?search='.$search."&col=".$col);
        }
    }

    public function owner_entry_search(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;

        $validateForm = $this->validate([
            'search' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('errors', $this->validator);
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/user-entries-petowners?search='.$search."&col=".$col);
        }
    }

    public function staff_entry_search(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;

        $validateForm = $this->validate([
            'search' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('errors', $this->validator);
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/user-entries-staffs?search='.$search."&col=".$col);
        }
    }

    public function serviceLog(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $db = db_connect();
        $sql = "SELECT * FROM service JOIN service_category ON service.servcatId = service_category.servcatId WHERE service.servStatus != 'Disabled'";
        $query = $db->query($sql);
        $servs = $query->getResultArray();

        $sql1 = "SELECT * FROM pet JOIN pet_owner ON pet.ownerId = pet_owner.ownerId WHERE pet.petStatus != 'Disabled' AND pet_owner.ownerId = $id";
        $query1 = $db->query($sql1);
        $pets = $query1->getResultArray();

        $sql2 = "SELECT vet_staff.*, useraccount.*, useraccount.userId as userID FROM useraccount JOIN vet_staff ON useraccount.userId = vet_staff.userId WHERE useraccount.userStatus != 'Disabled' AND useraccount.userType = 'vet_staff'";
        $query2 = $db->query($sql2);
        $staffs = $query2->getResultArray();

        $petownerModel = new PetOwnerModel();
        $findOwner = $petownerModel->find($id);

        if($pets){
             return view('clinic/newLog', ['title' => 'Animal Access | Create New Log', 'pets' => $pets, 'servs' => $servs, 'owner' => $findOwner, 'staffs' => $staffs]);
        }else{
            return redirect()->back()->with('error', 'Add pets or Services first before adding log!');
        }
        
    }

    public function add_serviceLog(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        
        $validateForm = $this->validate([
            'petId' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Select pet first'
                ]
            ],
            'servId' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Select what type of service youn have conducted'
                ]
            ],
            'servId' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Select what type of service you have conducted'
                ]
            ],
            'weight' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Updated Pet weight is required'
                ]
                ],
            'staffId' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'You should include the one who assisted you'
                ]
            ],
            'vs' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Vital signs field is required'
                ]
                ],
            'diagnosis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Diagnosis field is required'
                ]
                ],
            'treat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Treatment field is required'
                ]
            ],
            'px' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Prescription field is required'
                ]
                ],
            'notes' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Notes field is required'
                ]
            ]

            
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $petId = $request->getPost('petId');
            $servId = $request->getPost('servId');
            $weight = $request->getPost('weight');
            $vs = $request->getPost('vs');
            $diagnosis = $request->getPost('diagnosis');
            $treat = $request->getPost('treat');
            $px = $request->getPost('px');
            $notes = $request->getPost('notes');
            $staffId = $request->getPost('staffId');

            $nv = $request->getPost('nv');
            $start = $request->getPost('start');
            $end = $request->getPost('end');
            $purp = $request->getPost('purp');

            if($nv != '' || $start != '' || $end != '' || $purp != ''){
                $validateApp = $this->validate([
                    'nv' => [
                        'rules' => 'required',
                        'errors' => [
                        'required' => 'Next Visit date field is required'
                        ]
                        ],
                    'start' => [
                        'rules' => 'required',
                        'errors' => [
                        'required' => 'Start time field is required'
                        ]
                        ],
                    'end' => [
                        'rules' => 'required',
                        'errors' => [
                        'required' => 'End time field is required'
                        ]
                        ],
                    'purp' => [
                        'rules' => 'required',
                        'errors' => [
                        'required' => 'Purpose field is required'
                        ]
                    ]
                ]);
                if(!$validateApp){
                    return redirect()->back()->withInput()->with('errors', $this->validator);
                }else{
                    $appModel = new AppointmentModel();
                    $nextModel = new NextAppschedModel();
                    $petModel = new PetModel();
                    $findPet = $petModel->find($petId);
                    $ownerId = $findPet['ownerId'];
                    $vetId = session()->get('user')['userId'];
                    
                    $insertApp = $appModel->insert([
                        'ownerId' => $ownerId,
                        'servId' => $servId,
                        'petId' => $petId,
                        'vetId' => $vetId,
                        'appSpecificPurpose' => $purp,
                        'appStart' => $start,
                        'appEnd' => $end,
                        'appDate' => $nv
                    ]);

                    if($insertApp){
                        $appId = $appModel->getInsertID();
                        $servconModel = new ServiceConductedModel();
                        $insertServ = $servconModel->insert([
                            'servId' => $servId,
                            'ownerId' => $ownerId,
                            'petId' => $petId,
                            'vetId' => $vetId,
                            'staffId' => $staffId,
                        ]);

                        if($insertServ){
                            $servconId = $servconModel->getInsertID();
                            $pethistModel = new PetmedhistModel();
                            $petModel = new PetModel();

                            $petModel->update($petId, [
                                'petWeight' => $weight,
                                'petClinicState' => 'Verified'
                            ]);

                            $insertHist = $pethistModel->insert([
                                'servconId' => $servconId,
                                'histUpdated_weight' => $weight,
                                'histDiagnosis' => $diagnosis,
                                'histTreatment' => $treat,
                                'histPrescription' => $px,
                                'histVitalsign' => $vs,
                                'histNote' => $notes
                            ]);

                            if($insertHist){
                                $histId = $pethistModel->getInsertID();
                                $insertNext = $nextModel->insert([
                                    'histId' => $histId,
                                    'appId' => $appId
                                ]);

                                if($insertNext){
                                    $userId = session()->get('user')['userId'];
                                    $userEmail = session()->get('user')['userEmail'];
                                    $actModel = new UseractivitiesModel();
                                    $actLog = "User ".$userEmail." have added a new log";
                                    $actModel->insert([
                                        'userId' => $userId,
                                        'actLog' => $actLog
                                    ]);
                                    return redirect()->to('/clinic/pet-record?id='.$histId)->with('success', 'Log successfully recorded');
                                }else{
                                    return redirect()->back()->with('error', 'Something went wrong, Try again!');
                                }
                            }else{
                                return redirect()->back()->with('error', 'Something went wrong, Try again!');
                            }


                        }else{
                            return redirect()->back()->with('error', 'Something went wrong, Try again!');
                        }

                        
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }

                }
            }else{
                $petModel = new PetModel();
                $findPet = $petModel->find($petId);
                $ownerId = $findPet['ownerId'];
                $vetId = session()->get('user')['userId'];
                
                $servconModel = new ServiceConductedModel();
                $insertServ = $servconModel->insert([
                        'servId' => $servId,
                        'ownerId' => $ownerId,
                        'petId' => $petId,
                        'vetId' => $vetId,
                        'staffId' => $staffId,
                ]);
                if($insertServ){
                    $servconId = $servconModel->getInsertID();
                    $pethistModel = new PetmedhistModel();
                    $petModel->update($petId, [
                        'petWeight' => $weight,
                        'petClinicState' => 'Verified'
                    ]);
                    $insertHist = $pethistModel->insert([
                        'servconId' => $servconId,
                        'histUpdated_weight' => $weight,
                        'histDiagnosis' => $diagnosis,
                        'histTreatment' => $treat,
                        'histPrescription' => $px,
                        'histVitalsign' => $vs,
                        'histNote' => $notes
                    ]);
                    if($insertHist){
                        $histId = $pethistModel->getInsertID();
                        $userId = session()->get('user')['userId'];
                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." have added a new log";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);
                        return redirect()->to('/clinic/pet-record?id='.$histId)->with('success', 'Log successfully recorded');
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }else{
                    return redirect()->back()->with('error', 'Something went wrong, Try again!');
                }
            }
            

        }
    }

    public function add_product_used(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $servconId = $request->getGet('servconId');
        $histId = $request->getGet('histId');
        session()->set('serv', [
            'servconId' => $servconId,
            'histId' => $histId
        ]);

        return redirect()->to('/clinic/products-sold');
    }



    // pets records
    public function petRecords()
    {   
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $date = $request->getGet('date');
        $page = $request->getGet('page');
        $db = db_connect();
        $sql = "SELECT service_conducted.*, petmedhist.*, pet_owner.*, pet.*, service_conducted.created_at as date_created, service.* FROM service_conducted JOIN petmedhist ON service_conducted.servconId = petmedhist.servconId JOIN pet_owner ON pet_owner.ownerId = service_conducted.ownerId JOIN pet ON pet.petId = service_conducted.petId JOIN service ON service.servId = service_conducted.servId";

        $params = [];

        if($date) {
            $sql .= " WHERE date(service_conducted.created_at) = ? ORDER BY service_conducted.created_at DESC";
            $params[] = $date;
        }else{
            if($page){
                $offset = $page * 10;
                $sql .= " ORDER BY service_conducted.created_at DESC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY service_conducted.created_at DESC LIMIT 10 OFFSET 0 ";
            }
            
        }
        $query = $db->query($sql, $params);
        $servs = $query->getResultArray();

        $servconModel = new ServiceConductedModel();
        $count_servcon = $servconModel->countAllResults();
        if($servs){
            return view('clinic/petRecords', ['title' => 'Animal Access | Pet Medical History', 'servs' => $servs, 'count_servcon' => $count_servcon]);
        }

        return view('clinic/petRecords', ['title' => 'Animal Access | Pet Medical History']);
    }

    public function pet_record(){
        //middleware
       if(!session()->has('user')){
            return redirect()->to('/login');
       }

        $request = $this->request;
        $histId = $request->getGet('id');

        session()->remove('serv');

        $db = db_connect();
        $sql = "SELECT petmedhist.*, service_conducted.*, service.*, petmedhist.servconId as servConId, petmedhist.created_at as date_created FROM petmedhist JOIN service_conducted ON petmedhist.servconId = service_conducted.servconId JOIN service ON service_conducted.servId = service.servId WHERE  petmedhist.histId = $histId";
        $query = $db->query($sql);
        $record = $query->getRowArray();

        $servconId = $record['servConId'];
        $servconModel = new ServiceConductedModel();
        $findCon = $servconModel->find($servconId);
        $servId = $findCon['servId'];
        $petId = $findCon['petId'];
        $vetId = $findCon['vetId'];//useraccount
        $staffId = $findCon['staffId'];

        $servModel = new ServiceModel();
        $findServ = $servModel->find($servId);

        $petModel = new PetModel();
        $findPet = $petModel->where('petId', $petId)->join('pet_owner', 'pet_owner.ownerId = pet.ownerId')->first();

        $useraccountModel = new UseraccountModel();
        $findVet = $useraccountModel->find($vetId);
        $vetType = $findVet['userType'];

        if ($vetType == 'vet_owner') {
            $findV = $useraccountModel
                ->select('vet_owner.vetFname as fname, vet_owner.vetMname as mname, vet_owner.vetSurname as surname')
                ->where('useraccount.userId', $vetId)
                ->join('vet_owner', 'vet_owner.userId = useraccount.userId')
                ->first();
        } else {
            $findV = $useraccountModel
                ->select('vet_staff.staffFname as fname, vet_staff.staffMname as mname, vet_staff.staffSurname as surname')
                ->where('useraccount.userId', $vetId)
                ->join('vet_staff', 'vet_staff.userId = useraccount.userId')
                ->first();
        }

        $findStaff = $useraccountModel->where('useraccount.userId', $staffId)->join('vet_staff', 'vet_staff.userId = useraccount.userId')->first();

        $servusedModel = new ServiceProductUsedModel();
        $findprodUsed = $servusedModel->where('service_product_used.servconId', $servconId)->join('product_stock_out', 'product_stock_out.stockoutId = service_product_used.stockoutId')->join('product', 'product_stock_out.prodId = product.prodId')->findAll();

        $nextModel = new NextAppschedModel();
        $findNext = $nextModel->where('next_appsched.histId', $histId)->join('appointment', 'appointment.appId = next_appsched.appId')->first();

        if(!empty($record)){
            return view('clinic/petRecord', ['title' => 'Animal Access | Service Conducted Record', 'record' => $record, 'serv' => $findServ, 'pet' => $findPet, 'vet' => $findV, 'staff' => $findStaff, 'prodUsed' => $findprodUsed, 'nv' => $findNext, 'vetType' => $vetType]);
        }

        return view('clinic/petRecord', ['title' => 'Animal Access | Service Conducted Record']);
    }


    //notifs

    public function notifRead(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');
        $linkto = $request->getGet('linkto');

        $notifModel = new NotificationModel();
        
        if($id){
            $update = $notifModel->update($id, [
                'notifStatus' => 'READ'
            ]);

            if($update){
                if($linkto == 'expiry'){
                    return redirect()->to('/clinic/expiring');
                }else if($linkto == 'stock'){
                    return redirect()->to('/clinic/low-stocks');
                }else{
                    return redirect()->to('/clinic/appointments');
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


    public function pet_record_filter(){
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
            $search = $request->getPost('date');
            return redirect()->to('/clinic/pet-records?date='.$search);
        }
    }


    //profile

    public function update_profile(){
        if(!session()->has('user')){
            return redirect('/login');
        }
        $request = $this->request;
        $id = $request->getPost('id');

        $img = $request->getFile('profile');

        if(!$img->isValid()){
            return redirect()->back()->with('uperror', 'Profile Picture is Invalid!');
        }else{
            $userType = session()->get('user')['userType'];

            $userModel = new VetOwnerModel();
            $imgcol = 'vetProfile';
            if($userType == 'vet_staff' || $userType == 'vet'){
                $userModel = new VetStaffModel();
                $imgcol = 'staffProfile';
            }else if($userType == 'pet_owner'){
                $userModel = new PetOwnerModel();
                $imgcol = 'ownerProfile';
            }

            $find = $userModel->find($id);
            $imgFile = $find[$imgcol];

            if($imgFile != ''){
                $filePath = FCPATH . 'uploads/' . $imgFile;
                $deleteImg = unlink($filePath);
                if(!$deleteImg){
                    return redirect()->back()->with('uperror', 'Failed to update profile, Try again!');
                }else{
                    $newNameImg = $img->getRandomName();
                    $moveFile = $img->move('uploads/', $newNameImg);
                    if($moveFile){
                        $update = $userModel->update($id, [
                            $imgcol => $newNameImg
                        ]);

                        $userId = session()->get('user')['userId'];
                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." has updated his/her profile picture.";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);
                        if($update){
                            return redirect()->back()->with('success', 'Profile updated successfully!');
                        }else{
                            return redirect()->back()->withInput()->with('uperror', 'Something went wrong, Try again!');
                        }
                    }else{
                        return redirect()->back()->with('uperror', 'Something went wrong, Try again!');
                    }
                }
            }else{
                    $newNameImg = $img->getRandomName();
                    $moveFile = $img->move('uploads/', $newNameImg);

                    if($moveFile){
                            $update = $userModel->update($id, [
                            $imgcol => $newNameImg
                        ]);
                        if($update){
                            $userId = session()->get('user')['userId'];
                            $userEmail = session()->get('user')['userEmail'];
                            $actModel = new UseractivitiesModel();
                            $actLog = "User ".$userEmail." has updated his/her profile picture.";
                            $actModel->insert([
                                'userId' => $userId,
                                'actLog' => $actLog
                            ]);
                            return redirect()->back()->with('success', 'Profile updated successfully!');
                        }else{
                            return redirect()->back()->withInput()->with('error', 'Something went wrong, Try again!');
                        }
                    }else{
                        return redirect()->back()->with('uperror', 'Something went wrong, Try again!');
                    }    
            }
            
        }
    }

    //announcements
    public function announce(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;

        $validateForm = $this->validate([
            'desc' => [
                'rules' => 'required|min_length[20]|max_length[255]',
                'errors' => [
                    'required' => 'Message field is required!',
                    'min_length' => 'Message must consists of atleast 20 characters!',
                    'max_length' => 'Message must consists of maximum 255 characters only!'
                ]
            ],
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $desc = $request->getPost('desc');

            $useraccountModel = new UseraccountModel();
            $notifModel = new NotificationModel();

            $petowners = $useraccountModel->where('userType', 'pet_owner')->where('userStatus', 'Verified')->findAll();

            if(!empty($petowners)){
                foreach($petowners as $petowner){
                    $userId = $petowner['userId'];
                    $notifModel->insert([
                        'userId' => $userId,
                        'notifTitle' => 'Announcement',
                        'notifMsg' => $desc,
                        'notifStatus' => 'UNREAD'
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Announcement successfully announced!');
        }
    }

}
