<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ServiceCategoryModel;
use App\Models\ServiceModel;
use App\Models\UseractivitiesModel;
use CodeIgniter\HTTP\ResponseInterface;

class ServiceController extends BaseController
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
    public function services()
    {   
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $db = db_connect();
        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $sql = "SELECT * FROM service JOIN service_category ON service.servcatId = service_category.servcatId WHERE service.servStatus != 'Disabled'";

        $params = [];

        if ($search) {
            $search = urldecode($search);
            if($col == 'Type'){
                
                $sql .= " AND service_category.serv$col LIKE ? ORDER BY service.servName ASC";
            }else{
                $sql .= " AND service.serv$col LIKE ? ORDER BY service.servName ASC";
            }
            
            $params[] = "%$search%";

        }else{
            if($page){ 
               
                $offset = $page * 10;
                $sql .= " ORDER BY service.servName ASC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY service.servName ASC LIMIT 10 OFFSET 0 ";
            }
            
        }

        $query = $db->query($sql, $params);
        $services = $query->getResultArray();

        $servModel = new ServiceModel();
        $count_all = $servModel->where('servStatus !=', 'Disabled')->countAllResults();

        $servCatModel = new ServiceCategoryModel();
        $servCats = $servCatModel->findAll();
        if($services || $servCats){
            return view('clinic/services', ['title' => 'Animal Access | Services', 'services' => $services, 'servCats' => $servCats, 'service_count' => $count_all]);
        }

        return view('clinic/services', ['title' => 'Animal Access | Services']);


    }

    public function addServ()
    {
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;

        $validateCredentials = $this->validate([
            'servName' => [
                'rules' => 'required|min_length[3]|max_length[255]|is_unique[service.servName]',
                'errors' => [
                    'required' => 'The name field is required',
                    'min_length' => 'Name should contain atleast 3 characters',
                    'max_length' => 'Name should not  be more than 255 characters',
                    'is_unique' => 'Service name already exists, try another'
                ]
            ],
            'cat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The category field is required',
                ]
            ],
            'price' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The price field is required'
                    
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The description field is required'
                    
                ]
            ],
        ]);

        if(!$validateCredentials){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $name = $request->getPost('servName');
            $servcatId = $request->getPost('cat');
            $price = $request->getPost('price');
            $desc = $request->getPost('desc');
            
            $serviceModel = new ServiceModel();

            $insert = $serviceModel->insert([
                'servcatId' => $servcatId,
                'servName' => $name,
                'servPrice' => $price,
                'servDesc' => $desc
            ]);

            if(!$insert){ 
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have added a service ".$name.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }else{
                return redirect()->back()->with('success', 'Service successfully added!');
            }
        } 
    }

    public function editServ(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $validateForm = $this->validate([
            'servName' => [
                'rules' => "required|min_length[3]|max_length[255]|is_unique[service.servName, servId, $id]",
                'errors' => [
                    'required' => 'The name field is required',
                    'min_length' => 'Name should contain atleast 3 characters',
                    'max_length' => 'Name should not  be more than 255 characters',
                    'is_unique' => 'Service name already exists, try another'
                ]
            ],
            'cat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The category field is required',
                ]
            ],
            'price' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The price field is required'
                    
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The description field is required'
                    
                ]
            ],
            'status' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The availability field is required'
                    
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('updateErrors', $this->validator)->with('updateErrorId', $id);
        }else{
            $name = $request->getPost('servName');
            $servcatId = $request->getPost('cat');
            $price = $request->getPost('price');
            $desc = $request->getPost('desc');
            $stats = $request->getPost('status');

            $servModel = new ServiceModel();

            $update = $servModel->update($id, [
                'servcatId' => $servcatId,
                'servName' => $name,
                'servPrice' => $price,
                'servDesc' => $desc,
                'servStatus' => $stats
            ]);
            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have update a service ".$name.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Service successfully updated!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }

    public function archiveServ(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;


        $request = $this->request;
        $id = $request->getGet('id');

        $servModel = new ServiceModel();
        $update = $servModel->update($id, [
            'servStatus' => 'Disabled'
        ]);

        if($update){
            $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have archived a service.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
            return redirect()->back()->with('success', 'Service has been archive!');
        }else{
            return redirect()->back()->with('error', 'Something went wrong, Try again!');
        }
    }

    public function servCat(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;


        $servCatModel = new ServiceCategoryModel();
        $servModel = new ServiceModel();

        $servCats = $servCatModel->orderBy('servType', 'ASC')->findAll();
        $services =  $servModel->where('servStatus !=', 'Disabled')->findAll();

        if($servCats){
             return view('clinic/servCat', ['title' => 'Animal Access | Service Categories', 'servCats' => $servCats, 'services' => $services]);
        }
        return view('clinic/servCat', ['title' => 'Animal Access | Service Categories']);
    }

    public function editservCat(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;


        $request = $this->request;
        $id = $request->getGet('id');

        $validateForm = $this->validate([
            'servType' => [
                'rules' => "required|min_length[2]|is_unique[service_category.servType, servcatId, $id]",
                'errors' => [
                    'required' => 'Service Type field is required!',
                    'min_length' => 'Service type must consist of atleast 2 characters',
                    'is_unique' => 'Service type already exists, try another',
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('updateErrors', $this->validator)->with('updateErrorId', $id);
        }else{
            $type = $request->getPost('servType');
            $servCatModel = new ServiceCategoryModel();
            $update = $servCatModel->update($id, [
                'servType' => $type
            ]);

            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have updated a service category.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Changes successfully saved!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
            
        }

    }

    public function addservCat(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;


        $request = $this->request;
        $validateForm = $this->validate([
            'servType' => [
                'rules' => 'required|min_length[2]|is_unique[service_category.servType]',
                'errors' => [
                    'required' => 'Service Type field is required!',
                    'min_length' => 'Service type must consist of atleast 2 characters',
                    'is_unique' => 'Service type already exists, try another',
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('errors', $this->validator);
        }else{
            $type = $request->getPost('servType');

            $servCatModel = new ServiceCategoryModel();
            $insert = $servCatModel->insert([
                'servType' => $type
            ]);

            if($insert){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have added a new service category ".$type.".";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'New Service category successfully added!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }

    //filters
    public function filterServ(){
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
            return  redirect()->back()->with('error', 'Input something first before searching!');
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/services?search='.$search."&col=".$col);
        }
    }
}
