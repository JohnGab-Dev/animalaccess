<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NotificationModel;
use App\Models\PetModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;
use App\Models\UseraccountModel;
use App\Models\UseractivitiesModel;
use App\Models\VetStaffModel;
use CodeIgniter\HTTP\ResponseInterface;

class SettingController extends BaseController
{
    public function changePass()
    {   
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'vet' && session()->get('user')['userType'] != 'vet_staff' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        return view('clinic/changepass', ['title' => 'Change Password']);
    }

    public function changePass_attempt(){
        //middleware
        if(!session()->has('user')){
            return redirect()->to('/login');
        }
        
        $userId = session()->get('user')['userId'];

        $request = $this->request;

        $validateForm = $this->validate([
            'opass' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Old password field is required!'
                ]
                ],
            'npass' => [
                'rules' => 'required|min_length[8]|max_length[255]|regex_match[/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/]',
                'errors' => [
                'required' => 'The password field is required.',
                'min_length' => 'Password must be at least 8 characters.',
                'regex_match' => 'Password must contain at least one uppercase letter, one number, and one special character.'
                ]
                ],
            'cpass' => [
                'rules' => 'required|matches[npass]',
                'errors' => [
                    'required' => 'Confirm Password field is required!',
                    'matches' => 'Passwords do not match!'
                ]
            ]
        ]);


        if(!$validateForm){
            return redirect()->back()->with('errors', $this->validator);
        }else{
            $userModel = new UseraccountModel();
            $find = $userModel->find($userId);
            $old_pass = $find['userPassword'];

            $opass = $request->getPost('opass');
            $npass = $request->getPost('npass');

            if(password_verify($opass, $old_pass)){
                $update = $userModel->update($userId, [
                    'userPassword' => password_hash($npass, PASSWORD_DEFAULT)
                ]);
                if($update){
                    $userId = session()->get('user')['userId'];
                    $userEmail = session()->get('user')['userEmail'];
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." has changed his/her password.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);
                    session()->remove('user');
                    return redirect()->to('/login')->with('success', 'Password successfully changed! Now try to re-login!');
                }else{
                    return redirect()->back()->with('error', 'Something went wrong, Try Again!');
                }
            }else{
                return redirect()->back()->with('error', 'Old passwords do not match!');
            }
            
        }
    }

    public function archives(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $db = db_connect();

        $sql = "SELECT * 
                FROM useraccount 
                JOIN pet_owner ON pet_owner.userId = useraccount.userId 
                WHERE useraccount.userStatus = 'Disabled'";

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
        $pets = $petsmodel->findAll();

        $usersModel = new UseraccountModel();
        $count_owners = $usersModel->where('userStatus', 'Disabled')->where('userType', 'pet_owner')->countAllResults();

        return view('clinic/archives',['title' => 'Animal Acccess | Pet Owner Archives', 'petowners'  => $pet_owners, 'pets' => $pets, 'count_of_owners' => $count_owners]);
    }

    public function archive_pets(){
        //middleware
         if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }

        $petModel = new PetModel();
        $pets = $petModel->join('pet_owner', 'pet_owner.ownerId = pet.ownerId')->where('pet.petStatus', 'Disabled')->findAll(10, $offset);

        $count_of_all = $petModel->where('petStatus', 'Disabled')->countAllResults();
        
        return view('clinic/arc_pets',['title' => 'Animal Acccess | Pet Archives', 'pets' => $pets, 'count_of_all' => $count_of_all]);
    }

    public function archive_staffs(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }

        $staffModel = new VetStaffModel();
        $staffs = $staffModel->select('vet_staff.*, useraccount.*, vet_staff.userId as userID')->join('useraccount', 'useraccount.userId = vet_staff.userId')->where('userStatus', 'Disabled')->findAll(10, $offset);

        $count_of_all = $staffModel->join('useraccount', 'useraccount.userId = vet_staff.userId')->where('userStatus', 'Disabled')->countAllResults();


        return view('clinic/arc_staffs',['title' => 'Animal Acccess | Staff Archives', 'staffs' => $staffs, 'count_of_all' => $count_of_all]);
    }

    public function archive_products(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }
        $prodModel = new ProductModel();
        $prods = $prodModel->where('prodStatus', 'Disabled')->findAll();
        $count_of_all = $prodModel->where('prodStatus', 'Disabled')->countAllResults();

        return view('clinic/arc_prods',['title' => 'Animal Acccess | Products Archives', 'prods' => $prods, 'count_of_all' => $count_of_all]);
    }

    public function notifs(){
        //middleware
        if(!session()->has('user')){
            return redirect()->to('/login');
        }
        $userId = session()->get('user')['userId'];
        $notifModel = new NotificationModel();

        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }
        $notifs = $notifModel->where('userId', $userId)->orderBy('created_at', 'DESC')->findAll(10, $offset);
        $count_of_all = $notifModel->where('userId', $userId)->countAllResults();

        return view('clinic/notifs',['title' => 'Animal Acccess | All Notifications', 'notifs' => $notifs, 'count_of_all' => $count_of_all]);
    }

    public function user_activities(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $page = $request->getGet('page');
        $useractivitiesModel = new UseractivitiesModel();

        $offset = 0;
        if($page){
            $offset = $page * 10;
        }

        $actLogs = $useractivitiesModel->select('useraccount.*, useractivities.*, useractivities.created_at as date_created')->join('useraccount', 'useractivities.userId = useraccount.userId')->orderBy('useractivities.created_at', 'DESC')->findAll(10, $offset);

        $count_of_all = $useractivitiesModel->countAllResults();
        
        return view('clinic/userActivities',['title' => 'Animal Acccess | User Activities', 'actlogs' => $actLogs, 'count_of_all' => $count_of_all]);
    }

    public function arc_servs(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }

        $servModel = new ServiceModel();
        $servs = $servModel->join('service_category', 'service_category.servcatId = service.servcatId')->where('service.servStatus', 'Disabled')->findAll(10, $offset);

        $count_of_all = $servModel->where('servStatus', 'Disabled')->countAllResults();

        return view('clinic/arc_servs',['title' => 'Animal Acccess | Archived Services', 'servs' => $servs, 'count_of_all' => $count_of_all]);
    }

    //restore
    public function restore_petowner(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $id = $request->getGet('id');

        $useraccountModel = new UseraccountModel();
        $update = $useraccountModel->update($id, [
            'userStatus' => 'Verified'
        ]);
        
        if($update){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has restored a pet owner.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Pet owner credentials successfully restored!');
        }else{
            return redirect()->back()->with('error', 'Failed to restore pet owner!');
        }
    }

    public function restore_pet(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $id = $request->getGet('id');

        $petModel = new  PetModel();
        $update = $petModel->update($id, [
            'petStatus' => 'Enabled'
        ]);

        if($update){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has restored a pet.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Pet information successfully restored!');
        }else{
            return redirect()->back()->with('error', 'Failed to restore pet!');
        }
    }

    public function restore_staff(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $id = $request->getGet('id');

        $useraccountModel = new UseraccountModel();
        $update = $useraccountModel->update($id, [
            'userStatus' => 'Verified'
        ]);
        
        if($update){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has restored a staff information.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Staff credentials successfully restored!');
        }else{
            return redirect()->back()->with('error', 'Failed to restore staff!');
        } 
    }

    public function restore_product(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $id = $request->getGet('id');

        $prodModel = new ProductModel();
        $update = $prodModel->update($id, [
            'prodStatus' => 'Out of Stock'
        ]);

        if($update){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has restored a product.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Product information successfully restored!');
        }else{
            return redirect()->back()->with('error', 'Failed to restore service!');
        } 
    }

    public function restore_service(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $request = $this->request;
        $id = $request->getGet('id');

        $servModel = new ServiceModel();
        $update = $servModel->update($id, [
            'servStatus' => 'Available'
        ]);

        if($update){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has restored a service.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Service information successfully restored!');
        }else{
            return redirect()->back()->with('error', 'Failed to restore service!');
        } 

    }

    public function clear_notif(){
        //middleware
        if(!session()->has('user')){
            return redirect()->to('/login');
        }
        $userId = session()->get('user')['userId'];

        $db = db_connect();
        $params = [];
        $sql = "DELETE FROM notification WHERE userId = ?";
        
        $params = "$userId";
        $query = $db->query($sql, $params);
        if($query){
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has cleared his/her notifications.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Notifications cleared!');
        }else{
            return redirect()->back()->with('error', 'Failed to clear notification');
        }

    }


    public function clear_activities(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }

        $db = db_connect();
        $sql = "DELETE FROM useractivities";
        $query = $db->query($sql);
        if($query){
            
            return redirect()->back()->with('success', 'User activities cleared!');
        }else{
            return redirect()->back()->with('error', 'Failed to clear user activities!');
        }

    }

    
    public function del_user(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $userId = session()->get('user')['userId'];
        $request = $this->request;
        $id = $request->getGet('id');
        $userModel = new UseraccountModel();
        $del = $userModel->delete($id);
        if($del){
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has deleted a pet owner.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Pet owner information deleted Successfully!');
        }else{
            return redirect()->back()->with('error', 'Failed to delete pet owner information!');
        }
    }

    
    public function del_pet(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin'){
                return redirect()->to('/login');
            }
        }else{
            return redirect()->to('/login');
        }
        $userId = session()->get('user')['userId'];
        $request = $this->request;
        $id = $request->getGet('id');
        $petModel = new PetModel();
        $del = $petModel->delete($id);
        if($del){
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has deleted a pet.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Pet information deleted Successfully!');
        }else{
            return redirect()->back()->with('error', 'Failed to delete pet information!');
        }

    }

}
