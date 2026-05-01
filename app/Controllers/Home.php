<?php

namespace App\Controllers;

use App\Models\ClientsModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;
use App\Models\ProductsModel;
use App\Models\ReviewModel;
use App\Models\ReviewsModel;
use App\Models\ScheduleModel;
use App\Models\ServiceModel;
use App\Models\UseraccountModel;
use App\Models\UseractivitiesModel;
use App\Models\UsersModel;

class Home extends BaseController
{
    public function index()
    {
        $serviceModel = new ServiceModel();
        $services = $serviceModel->where('servStatus', 'Available')->orderBy('servName', 'ASC')->findAll();

        $prodModel = new ProductModel();
        $prods = $prodModel->where('prodStatus !=', 'Disabled')->orderBy('prodName', 'ASC')->findAll(10);

        $reviewModel = new ReviewModel();
        $reviews = $reviewModel->orderBy('revRating', 'DESC')->findAll(20);
        $ave_rev = $reviewModel->select('AVG(revRating) as ave')->first();

        return view('index', ['title' => 'Animal Access | Home', 'servs' => $services, 'prods' => $prods, 'revs' => $reviews, 'ave_rev' => (float) ($ave_rev['ave'] ?? 0)]);
    }

    public function about(){
        return view('about', ['title' => 'Animal Access | About']);
    }

    public function terms(){
        return view('terms_conditions', ['title' => 'Animal Access | Terms and Conditions']);
    }

    public function services(){
        $serviceModel = new ServiceModel();
        $services = $serviceModel->where('servStatus !=', 'Disabled')->orderBy('servName', 'ASC')->findAll();

        return view('services', ['title' => 'Animal Access | Services', 'servs' => $services]);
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

        return view('products', [
            'title' => 'Animal Access | Products',
            'prods' => $prods,
            'prodCats' => $prodCats,
            'count_of_prods' => $count_all,
        ]);
    }


    public function add_review(){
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
                    'star' => [
                        'rules' => 'required',
                        'errors' => [
                            'required' => 'Please rate your experience.'
                        ]
                        ]
                ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $rating = $request->getPost('star');
            $comment = $request->getPost('comment');
            $name = $request->getPost('name');
            $userId = session()->get('user')['userId'];


            if($name == ''){
                $name = 'Anonymous';
            }

            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." have added a review.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            $reviewModel = new ReviewModel();
            $insert = $reviewModel->insert([
                'userId' => $userId,
                'revName' => $name,
                'revRating' => $rating,
                'revComment' => $comment
            ]);
            if($insert){
                return redirect()->back()->with('success', 'Review added, Thank you so much for rating us!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, try again');
            }
            
        }
                
    }

    public function clinic_calendar(){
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


        $today = date('Y-m-d');

        $sql2 = "SELECT * FROM schedule 
                WHERE schedDate >= ?
                ORDER BY schedDate ASC, schedStart ASC";

        $query2 = $db->query($sql2, [$today]);
        $schedules = $query2->getResultArray();

        if($scheds){
            return view('clinics_calendar', ['title' => 'Animal Access | Clinic Schedules', 'scheds' => $scheds, 'schedules' => $schedules]);
        }
        return view('clinics_calendar', ['title' => 'Animal Access | Clinic Schedules', 'schedules' => $schedules]);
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

            return redirect()->to('/products?search='.$search);
        }
    }
    
}

