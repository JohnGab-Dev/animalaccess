<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NotificationModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;
use App\Models\ProductStockInModel;
use App\Models\ProductStockOutModel;
use App\Models\ServiceProductUsedModel;
use App\Models\UseractivitiesModel;
use App\Models\VetOwnerModel;
use App\Models\VetStaffModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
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

    public function products()
    {   
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;  
        $db = db_connect();
        $request = $this->request;
        $search = $request->getGet('search');
        $col = $request->getGet('col');
        $page = $request->getGet('page');

        $sql = "SELECT * FROM product JOIN product_category ON product.prodcatId = product_category.prodcatId WHERE prodStatus != 'Disabled'";
        $params = [];

        if ($search) {
            $search = urldecode($search);
            if($col == 'Type'){
                
                $sql .= " AND product_category.prod$col LIKE ? ORDER BY product.prodName ASC";
            }else{
                $sql .= " AND product.prod$col LIKE ? ORDER BY product.prodName ASC";
            }
            
            $params[] = "%$search%";

        }else{
            if($page){ 
               
                $offset = $page * 10;
                $sql .= " ORDER BY product.prodName ASC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY product.prodName ASC LIMIT 10 OFFSET 0 ";
            }
            
        }

        $query = $db->query($sql, $params);
        $products = $query->getResultArray();
        
        $productModel = new ProductModel();
        $count_all = $productModel->where('prodStatus !=', 'Disabled')->countAllResults();

        $prodCatModel = new ProductCategoryModel();
        $prodCats = $prodCatModel->findAll();
        if($products){
             return view('clinic/products', ['title' => 'Animal Access | Products', 'products' => $products, 'prodCats' => $prodCats, 'count_of_prods' => $count_all]);
        }
        return view('clinic/products', ['title' => 'Animal Access | Products', 'prodCats' => $prodCats]);

    }

    public function prodCat(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $prodCatModel = new ProductCategoryModel();
        $prodCats = $prodCatModel->findAll();

        $productModel = new ProductModel();
        $products = $productModel->where('prodStatus !=', 'Disabled')->findAll();

        if($prodCats ){
            return view('clinic/prodCat', ['title' => 'Animal Access | Products Categories', 'prodCats' => $prodCats, 'products' => $products]);
        }
        return view('clinic/prodCat', ['title' => 'Animal Access | Products Categories']);
    }

    public function addprodCat(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;  

        $request = $this->request;
        $validateForm = $this->validate([
            'prodType' => [
                'rules' => 'required|min_length[2]|is_unique[product_category.prodType]',
                'errors' => [
                    'required' => 'Product Type field is required!',
                    'min_length' => 'Product type must consist of atleast 2 characters',
                    'is_unique' => 'Product type already exists, try another'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('errors', $this->validator);
        }else{
            $type = $request->getPost('prodType');
            $prodCatModel = new ProductCategoryModel();

            $insert = $prodCatModel->insert([
                'prodType' => $type
            ]);

            if($insert){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have added a products category.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'New product cateogory added!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }

        }

    }

    public function editprodCat(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $validateForm = $this->validate([
            'prodType' => [
                'rules' => "required|min_length[2]|is_unique[product_category.prodType,prodcatId,$id]",
                'errors' => [
                    'required' => 'Product Type field is required!',
                    'min_length' => 'Product type must consist of at least 2 characters',
                    'is_unique' => 'Product type already exists, try another'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('updateErrors', $this->validator)->with('updateErrorId', $id);
        }else{
            $type = $request->getPost('prodType');
            $prodCatModel = new ProductCategoryModel();

            $update = $prodCatModel->update($id, [
                'prodType' => $type
            ]);
            if($update){
                $userId = session()->get('user')['userId'];
                $userEmail = session()->get('user')['userEmail'];
                $actModel = new UseractivitiesModel();
                $actLog = "User ".$userEmail." have updated a product category.";
                $actModel->insert([
                    'userId' => $userId,
                    'actLog' => $actLog
                ]);
                return redirect()->back()->with('success', 'Product cateogory updated successfully!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }

    }

    public function addProduct()
    {
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;

        $validateCredentials = $this->validate([
            'prodName' => [
                'rules' => 'required|min_length[3]|max_length[255]|is_unique[product.prodName]',
                'errors' => [
                    'required' => 'The name field is required',
                    'min_length' => 'Name should contain atleast 3 characters',
                    'max_length' => 'Name should not  be more than 255 characters',
                    'is_unique' => 'Product name already exists, try another'
                ]
            ],
            'cat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The category field is required'
                    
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
            'stock' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The stock field is required'
                    
                ]
            ],
            'level' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The stock before notify field is required'
                    
                ]
            ],
            'expiry' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The expiry field is required'
                    
                ]
            ],
            
        ]);

        if(!$validateCredentials){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $name = $request->getPost('prodName');
            $cat = $request->getPost('cat');
            $price = $request->getPost('price');
            $img = $request->getFile('prodImg');
            $desc = $request->getPost('desc');
            $level = $request->getPost('level');
            $stock = $request->getPost('stock');
            $expiry = $request->getPost('expiry');

            $notifModel = new NotificationModel();
            $userId = session()->get('user')['userId'];
            
            //for stocks and notif
            $status = 'Good';
            if($stock <= $level && $stock > 0){
                $status = 'Low Stock';
                $title = 'Low Stock Products';
                $msg = $name.' has only '.$stock.' remaining, Please restock soon.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }else if($stock == 0){
                $status = 'Out of Stock';
                $title = 'Out of Stock Products';
                $msg = $name.' is now out of stock, Consider restocking.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }

            $limitDate = date('Y-m-d', strtotime('+150 days')); // today + 150 days
            $today = date('Y-m-d');

            $expStatus = 'Good';
            if($expiry <= $limitDate && $expiry > $today) {
                $expStatus = 'Near Expiry';
                $title = 'Product Expiring';
                $msg = 'Expiring products detected — check inventory.';
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
            }else if($expiry == $today){
                $expStatus = 'Expired';
                $title = 'Product Expired';
                $msg = 'Expired products detected — check inventory.';
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
            }

            $stockinModel = new ProductStockInModel();
            $prodModel = new ProductModel();
                           
            if(!$img->isValid()){
                $productModel = new ProductModel();
                $insert = $productModel->insert([
                    'prodcatId' => $cat,
                    'prodName' => $name,
                    'prodDesc' => $desc,
                    'prodPrice' => $price,
                    'prodStock' => $stock,
                    'prodLevelBnotif' => $level,
                    'prodStatus' => $status
                ]);

                if(!$insert){
                    return redirect()->back()->with('error', 'Something went wrong, Try again!');
                }else{
                    $prod = $prodModel->orderBy('created_at', 'DESC')->first();
                    $prodId = $prod['prodId'];
                    $insertStock = $stockinModel->insert([
                        'prodId' => $prodId,
                        'stockinQTY' => $stock,
                        'stockinExpiry' => $expiry,
                        'stockinStatus' =>  $expStatus
                    ]);

                    if($insertStock){
                        $userId = session()->get('user')['userId'];
                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." have added a new product ".$name.".";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);
                        return redirect()->back()->with('success', 'New product added successfully!');
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                    
                }
            }else{
                $newNameImg = $img->getRandomName();

                $productModel = new ProductModel();
                $insert = $productModel->insert([
                    'prodcatId' => $cat,
                    'prodName' => $name,
                    'prodDesc' => $desc,
                    'prodPrice' => $price,
                    'prodStock' => $stock,
                    'prodLevelBnotif' => $level,
                    'prodImage' => $newNameImg,
                    'prodStatus' => $status
                ]);

                if(!$insert){
                    return redirect()->back()->with('error', 'Something went wrong, Try again!');
                }else{
                    $moveFile = $img->move('uploads/', $newNameImg);

                    if($moveFile){
                        $prod = $prodModel->orderBy('created_at', 'DESC')->first();
                        $prodId = $prod['prodId'];
                        $insertStock = $stockinModel->insert([
                            'prodId' => $prodId,
                            'stockinQTY' => $stock,
                            'stockinExpiry' => $expiry,
                            'stockinStatus' =>  $expStatus
                        ]);

                        if($insertStock){
                                $userId = session()->get('user')['userId'];
                                $userEmail = session()->get('user')['userEmail'];
                                $actModel = new UseractivitiesModel();
                                $actLog = "User ".$userEmail." have added a new product ".$name.".";
                                $actModel->insert([
                                'userId' => $userId,
                                'actLog' => $actLog
                                ]);
                            return redirect()->back()->with('success', 'New product added successfully!');
                        }else{
                            return redirect()->back()->with('error', 'Something went wrong, Try again!');
                        }
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }
            }
        }
    }

    public function editProduct(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $validateCredentials = $this->validate([
            'prodName' => [
                'rules' => "required|min_length[3]|max_length[255]|is_unique[product.prodName,prodId,$id]",
                'errors' => [
                    'required' => 'The name field is required',
                    'min_length' => 'Name should contain atleast 3 characters',
                    'max_length' => 'Name should not  be more than 255 characters',
                    'is_unique' => 'Product name already exists, try another'
                ]
            ],
            'cat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The category field is required'
                    
                ]
            ],
            'stock' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The stocks field is required'
                    
                ]
            ],
            'level' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The level before get notified field is required'
                    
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
            return redirect()->back()->withInput()->with('updateErrors', $this->validator);
        }else{
            $name = $request->getPost('prodName');
            $cat = $request->getPost('cat');
            $stock = $request->getPost('stock');
            $price = $request->getPost('price');
            $img = $request->getFile('prodImg');
            $desc = $request->getPost('desc');
            $level = $request->getPost('level');
            $productModel = new ProductModel();

            $notifModel = new NotificationModel();
            $userId = session()->get('user')['userId'];
            
            //for stocks and notif
            $status = 'Good';
            if($stock <= $level && $stock > 0){
                $status = 'Low Stock';
                $title = 'Low Stock Products';
                $msg = $name.' has only '.$stock.' remaining, Please restock soon.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }else if($stock == 0){
                $status = 'Out of Stock';
                $title = 'Out of Stock Products';
                $msg = $name.' is now out of stock, Consider restocking.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }
            if(!$img->isValid()){
                
                $update = $productModel->update($id, [
                    'prodName' => $name,
                    'prodPrice' => $price,
                    'prodStock' => $stock,
                    'prodcatId' => $cat,
                    'prodDesc' => $desc,
                    'prodLevelBnotif' => $level,
                    'prodStatus' => $status
                ]);

                if(!$update){
                    return redirect()->back()->with('error', 'Failed to update product, Try again!');
                }else{
                    $userId = session()->get('user')['userId'];
                    $userEmail = session()->get('user')['userEmail'];
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." have updated product ".$name.".";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);
                    return redirect()->back()->with('success', 'Product updated successfully!');
                }
            }else{
                $find = $productModel->where('prodId', $id)->first();

                $prodImg = $find['prodImage'];
                if($prodImg != ''){
                    $filePath = FCPATH . 'uploads/' . $prodImg;
                    $deleteImg = unlink($filePath);
                    if(!$deleteImg){
                        return redirect()->back()->with('error', 'Failed to update product, Try again!');
                    }else{
                        $newNameImg = $img->getRandomName();

                        $update = $productModel->update($id, [
                            'prodName' => $name,
                            'prodPrice' => $price,
                            'prodStock' => $stock,
                            'prodcatId' => $cat,
                            'prodImage' => $newNameImg,
                            'prodDesc' => $desc,
                            'prodLevelBnotif' => $level,
                            'prodStatus' => $status
                        ]);

                        if(!$update){
                            return redirect()->back()->with('error', 'Failed to add product, Try again!');
                        }else{
                            $moveFile = $img->move('uploads/', $newNameImg);

                            if($moveFile){
                                $userId = session()->get('user')['userId'];
                                $userEmail = session()->get('user')['userEmail'];
                                $actModel = new UseractivitiesModel();
                                $actLog = "User ".$userEmail." have updated product ".$name.".";
                                $actModel->insert([
                                    'userId' => $userId,
                                    'actLog' => $actLog
                                ]);
                                return redirect()->back()->with('success', 'Product updated successfully!');
                            }else{
                                return redirect()->back()->with('error', 'Failed to add product, Try again!');
                            }
                        }
                    }
                }else{
                    $newNameImg = $img->getRandomName();

                    $update = $productModel->update($id, [
                            'prodName' => $name,
                            'prodPrice' => $price,
                            'prodStock' => $stock,
                            'prodcatId' => $cat,
                            'prodImage' => $newNameImg,
                            'prodDesc' => $desc,
                            'prodLevelBnotif' => $level,
                            'prodStatus' => $status
                    ]);
                    if(!$update){
                        return redirect()->back()->with('error', 'Failed to add product, Try again!');
                    }else{
                        $moveFile = $img->move('uploads/', $newNameImg);
                        if($moveFile){
                            $userId = session()->get('user')['userId'];
                            $userEmail = session()->get('user')['userEmail'];
                            $actModel = new UseractivitiesModel();
                            $actLog = "User ".$userEmail." have updated product ".$name.".";
                            $actModel->insert([
                                'userId' => $userId,
                                'actLog' => $actLog
                            ]);
                            return redirect()->back()->with('success', 'Product updated successfully!');
                        }else{
                            return redirect()->back()->with('error', 'Failed to add product, Try again!');
                        }
                    }
                }
            
            }
        }
        
    }

    public function manageProd(){
        $request = $this->request;
        $id = $request->getGet('id');
        
        $prodModel = new ProductModel();
        $stockinModel = new ProductStockInModel();

        $limitDate = date('Y-m-d', strtotime('+150 days'));
        $today = date('Y-m-d');
        $newerStock = $stockinModel->where('prodId', $id)->orderBy('created_at', 'DESC')->first();
        $stocks_to_expire = $stockinModel->select('SUM(stockinQTY) as Eqty')->where('prodId', $id)->where('stockinExpiry <=', $limitDate)->where('stockinExpiry >', $today)->where('stockinStatus !=', 'Expiring-processed')->first();
        $stocks = $stockinModel->where('prodId', $id)->orderBy('created_at', 'DESC')->findAll();

        $findProd = $prodModel->where('prodId', $id)->first();

        $prodCatModel = new ProductCategoryModel();
        $prodCats = $prodCatModel->findAll();
        if($findProd){
                return view('clinic/manageProduct', ['title' => 'Animal Access | Manage a Product', 'product' => $findProd, 'newerStock' => $newerStock ?? [], 'stocks_to_expire' => $stocks_to_expire, 'stocks' => $stocks, 'prodCats' => $prodCats]);
        }

        return view('clinic/manageProduct', ['title' => 'Animal Access | Manage a Product']);
    }

    public function archiveProd(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $prodModel = new ProductModel();
        $update = $prodModel->update($id,
            [
                'prodStatus' => 'Disabled'
            ]);

        if($update){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." have archived a product.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            return redirect()->back()->with('success', 'Product is now hidden!');
        }else{
            return redirect()->back()->with('error', 'Something went wrong, Try again!');
        }

    }

    public function addStock(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $prodModel = new ProductModel();
        $stockinModel = new ProductStockInModel();

        $validateForm = $this->validate([
            'stock' => [
                'rules' => 'required|greater_than[0]',
                'errors' => [
                    'required' => 'The stock field is required',
                    'greater_than' => 'Stocks should be greater than 0'

                ]
            ],
            'expiry' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The expiry date field is required',
                ]
            ]
        ]);
        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $stock = $request->getPost('stock');
            $expiry = $request->getPost('expiry');

            $findprod = $prodModel->find($id);
            $prodStock = $findprod['prodStock'];
            $level = $findprod['prodLevelBnotif']; 
            $name = $findprod['prodName'];
            $total_stock = $prodStock + $stock;

            $notifModel = new NotificationModel();
            $userId = session()->get('user')['userId'];
            $status = 'Good';
            if($total_stock <= $level && $total_stock > 0){
                $status = 'Low Stock';
                $title = 'Low Stock Products';
                $msg = $name.' has only '.$total_stock.' stocks remaining, Please restock soon.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }else if($stock == 0){
                $status = 'Out of Stock';
                $title = 'Out of Stock Products';
                $msg = $name.' is now out of stock, Consider restocking.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }

            $limitDate = date('Y-m-d', strtotime('+150 days')); // today + 150 days
            $today = date('Y-m-d');

            $expStatus = 'Good';
            if($expiry <= $limitDate && $expiry > $today) {
                $expStatus = 'Near Expiry';
                $title = 'Product Expiring';
                $msg = 'Expiring products detected — check inventory.';
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
            }else if($expiry == $today){
                $expStatus = 'Expired';
                $title = 'Product Expired';
                $msg = 'Expired products detected — check inventory.';
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
            }

            $updateProd = $prodModel->update($id, [
                'prodStock' => $total_stock,
                'prodStatus' => $status
            ]);

            if($updateProd){
                $insert = $stockinModel->insert([
                    'prodId' => $id,
                    'stockinQTY' => $stock,
                    'stockinExpiry' => $expiry,
                    'stockinStatus' => $expStatus
                ]);

                if($insert){
                    $userId = session()->get('user')['userId'];
                    $userEmail = session()->get('user')['userEmail'];
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." have inserted a new batch of product stocks.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);
                    return redirect()->back()->with('success', 'Stock added successfully!');
                }else{
                    return redirect()->back()->with('error', 'Something went wrong, Try again!');
                }
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }

           
        }

    }

    public function editStock(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $prodModel = new ProductModel();
        $stockinModel = new ProductStockInModel();

        $validateForm = $this->validate([
            'stock' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The stock field is required',
                ]
            ],
            'expiry' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The expiry date field is required',
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('uErrors', $this->validator)->with('uErrorId', $id);
        }else{  
            $stock = $request->getPost('stock');
            $expiry = $request->getPost('expiry');
            
            $findStock = $stockinModel->find($id);
            $prodId = $findStock['prodId'];
            $c_stock = $findStock['stockinQTY'];

            $findprod = $prodModel->find($prodId);
            $prodStock = $findprod['prodStock'];
            $level = $findprod['prodLevelBnotif']; 
            $name = $findprod['prodName'];
            $total_stock = ($prodStock - $c_stock) + $stock;

            $notifModel = new NotificationModel();
            $userId = session()->get('user')['userId'];
            //expiry and stocks notif
            $status = 'Good';
            if($total_stock <= $level && $total_stock > 0){
                $status = 'Low Stock';
                $title = 'Low Stock Products';
                $msg = $name.' has only '.$total_stock.' stocks remaining, Please restock soon.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }else if($total_stock <= 0){
                $status = 'Out of Stock';
                $title = 'Out of Stock Products';
                $msg = $name.' is now out of stock, Consider restocking.';
                $notifModel->insert([
                    'userId' => $userId,
                    'notifTitle' => $title,
                    'notifMsg' => $msg
                ]);
            }

            $limitDate = date('Y-m-d', strtotime('+150 days')); // today + 150 days
            $today = date('Y-m-d');

            $expStatus = 'Good';
            if($expiry <= $limitDate && $expiry > $today) {
                $expStatus = 'Near Expiry';
                $title = 'Product Expiring';
                $msg = 'Expiring products detected — check inventory.';
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
            }else if($expiry <= $today){
                $expStatus = 'Expired';
                $title = 'Product Expired';
                $msg = 'Expired products detected — check inventory.';
                $notifModel->insert([
                    'userId'    => $userId,
                    'notifTitle'=> $title,
                    'notifMsg'  => $msg
                ]);
            }

            $updateProd = $prodModel->update($prodId, [
                'prodStock' => $total_stock,
                'prodStatus' => $status
            ]);

            if($updateProd){

                if($stock == 0){
                    $delStock = $stockinModel->delete($id);
                    if($delStock){
                        return redirect()->back()->with('success', 'Stock updated successfully!');
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }else{
                    $updateStock = $stockinModel->update($id, [
                        'stockinQTY' => $stock,
                        'stockinExpiry' => $expiry,
                        'stockinStatus' => $expStatus
                    ]);

                    if($updateStock){
                        $userId = session()->get('user')['userId'];
                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." have updated a product stock.";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);
                        return redirect()->back()->with('success', 'Stock updated successfully!');
                    }else{
                        return redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }
                
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }


    public function prodSold()
    {
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $db = db_connect();
        $request = $this->request;

        //product sold

        $vetownerModel = new VetOwnerModel();
        $vetowner = $vetownerModel->findAll();

        $vetstaffModel = new VetStaffModel();
        $vets = $vetstaffModel->findAll();

        $page = $request->getGet('page');
        $date = $request->getGet('date');
        $sql2 = "SELECT product.*, useraccount.*, product_stock_out.*, product_stock_out.created_at as date_created  FROM product JOIN product_stock_out ON product.prodId = product_stock_out.prodId JOIN useraccount ON product_stock_out.userId = useraccount.userId";
        $params2 = [];
        if($date){
            $sql2 .= " WHERE DATE(product_stock_out.created_at) = ? ORDER BY product_stock_out.created_at DESC";
            $params2[] = $date; 
        }else{
            if($page){ 
                $offset = $page * 10;
                $sql2 .= " ORDER BY product_stock_out.created_at DESC LIMIT 10 OFFSET $offset ";
            }else{
                $sql2 .= " ORDER BY product_stock_out.created_at DESC LIMIT 10 OFFSET 0 ";
            }
        }
        $query1 = $db->query($sql2, $params2);
        $prodouts = $query1->getResultArray();

        $stockoutModel = new ProductStockOutModel();
        $out_count = $stockoutModel->countAllResults();
  

        //products
        $search = $request->getGet('search');
        $col = $request->getGet('col');

        $sql = "";
        $params = [];

        if($search){
            $sql = "SELECT * FROM product JOIN product_category ON product.prodcatId = product_category.prodcatId WHERE prodStatus != 'Disabled'";
            $search = urldecode($search);
            if($col == 'Type'){
                $sql .= " AND product_category.prod$col LIKE ? ORDER BY product.prodName ASC";
            }else{
                $sql .= " AND product.prod$col LIKE ? ORDER BY product.prodName ASC";
            }

            $params[] = "%$search%";
            $query = $db->query($sql, $params);
            $products = $query->getResultArray();
            if($products){
                return view('clinic/prodSold', ['title' => 'Animal Access | Product Sold and Used', 'prods' => $products, 'prodouts' => $prodouts, 'out_count' => $out_count, 'vetowner' => $vetowner, 'vets' => $vets]);
            }
        }
        
        if($prodouts){
            return view('clinic/prodSold', ['title' => 'Animal Access | Product Sold and Used', 'prodouts' => $prodouts, 'out_count' => $out_count, 'vetowner' => $vetowner, 'vets' => $vets]);
        }
    
        return view('clinic/prodSold', ['title' => 'Animal Access | Product Sold and Used']);
        
    }

    public function checkout(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $validateForm = $this->validate([
            'qty' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please fill in the qty field first!'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('error', 'Please fill in the qty field first!');
        }else{
            $productModel = new ProductModel();
            $findProd = $productModel->find($id);

            if($findProd){
                $name = $findProd['prodName'];
                $qty = $request->getPost('qty');
                $stocks = $findProd['prodStock'];
                $level = $findProd['prodLevelBnotif'];
                $stocks_left = $stocks - $qty;

                $notifModel = new NotificationModel();
                $userId = session()->get('user')['userId'];
                $status = 'Good';
                if($stocks_left <= $level && $stocks_left > 0){
                    $status = 'Low Stock';
                    $title = 'Low Stock Products';
                    $msg = $name.' has only '.$stocks_left.' stocks remaining, Please restock soon.';
                    $notifModel->insert([
                        'userId' => $userId,
                        'notifTitle' => $title,
                        'notifMsg' => $msg
                    ]);
                }else if($stocks_left == 0){
                    $status = 'Out of Stock';
                    $title = 'Out of Stock Products';
                    $msg = $name.' is now out of stock, Consider restocking.';
                    $notifModel->insert([
                        'userId' => $userId,
                        'notifTitle' => $title,
                        'notifMsg' => $msg
                    ]);
                }

                $update = $productModel->update($id, [
                    'prodStock' => $stocks_left,
                    'prodStatus' => $status
                ]);

                if($update){
                    $userId = session()->get('user')['userId'];
                    $stockoutModel = new ProductStockOutModel();
                    $insert = $stockoutModel->insert([
                        'prodId' => $id,
                        'userId' => $userId,
                        'stockoutQTY' => $qty
                    ]);
                    if($insert){
                        //for products that are used in service
                        if(session()->has('serv')){
                            $stockoutId = $stockoutModel->getInsertID();
                            $servconId = session()->get('serv')['servconId'];
                            $servProdModel = new ServiceProductUsedModel();

                            $servProdModel->insert([
                                'stockoutId' => $stockoutId,
                                'servconId' => $servconId
                            ]);
                        }

                            $userId = session()->get('user')['userId'];
                            $userEmail = session()->get('user')['userEmail'];
                            $actModel = new UseractivitiesModel();
                            $actLog = "User ".$userEmail." have recorded a product used or sold.";
                            $actModel->insert([
                                'userId' => $userId,
                                'actLog' => $actLog
                            ]);

                        return redirect()->back()->with('success', 'You have checked out an item successfully!');
                    }else{
                        redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }else{
                    redirect()->back()->with('error', 'Something went wrong, Try again!');
                }

            }else{
                redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }
    }

    public function returnProd(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $request = $this->request;
        $id = $request->getGet('id');

        $stockoutModel = new ProductStockOutModel();
        $findOut = $stockoutModel->find($id);

        if($findOut){
            $prodId = $findOut['prodId'];
            $qty = $findOut['stockoutQTY'];
            $prodModel = new ProductModel();
            $findProd = $prodModel->find($prodId);

            if($findProd){
                $stock = $findProd['prodStock'];
                $level = $findProd['prodLevelBnotif'];
                $name = $findProd['prodName'];
                $up_stock = $stock + $qty;

                $notifModel = new NotificationModel();
                $userId = session()->get('user')['userId'];
                
                $status = 'Good';
                if($up_stock <= $level && $up_stock > 0){
                    $status = 'Low Stock';
                    $title = 'Low Stock Products';
                    $msg = $name.' has only '.$up_stock.' stocks remaining, Please restock soon.';
                    $notifModel->insert([
                        'userId' => $userId,
                        'notifTitle' => $title,
                        'notifMsg' => $msg
                    ]);
                }else if($up_stock == 0){
                    $status = 'Out of Stock';
                    $title = 'Out of Stock Products';
                    $msg = $name.' is now out of stock, Consider restocking.';
                    $notifModel->insert([
                        'userId' => $userId,
                        'notifTitle' => $title,
                        'notifMsg' => $msg
                    ]);
                }

                $updateProd = $prodModel->update($prodId, [
                    'prodStock' => $up_stock,
                    'prodStatus' => $status
                ]);

                if($updateProd){
                    $delete = $stockoutModel->delete($id);
                    if($delete){
                        $userId = session()->get('user')['userId'];
                        $userEmail = session()->get('user')['userEmail'];
                        $actModel = new UseractivitiesModel();
                        $actLog = "User ".$userEmail." have accepted return of items.";
                        $actModel->insert([
                            'userId' => $userId,
                            'actLog' => $actLog
                        ]);
                        return redirect()->back()->with('success', 'Returned items accepted!');
                    }else{
                        redirect()->back()->with('error', 'Something went wrong, Try again!');
                    }
                }else{
                    redirect()->back()->with('error', 'Something went wrong, Try again!');
                }
            }else{
                redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
        }else{
            redirect()->back()->with('error', 'Something went wrong, Try again!');
        }
    }

    
    public function prodExpiry()
    {
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check;

        $db = db_connect();
        $sql = "SELECT product_stock_in.*, product.*, DATE(product_stock_in.created_at) AS stock_created_at, product.prodId as prodID FROM product_stock_in JOIN product ON product_stock_in.prodId = product.prodId";

        $request = $this->request;
        $search = $request->getGet('search');
        $page = $request->getGet('page');

        $params = [];

        if ($search) {
            $search = urldecode($search);

            $sql .= " WHERE DATE(product_stock_in.created_at) = ? ORDER BY product_stock_in.created_at DESC";
            
            $params[] = "$search";

        }else{
            if($page){ 
                $offset = $page * 10;
                $sql .= " ORDER BY product_stock_in.created_at DESC LIMIT 10 OFFSET $offset ";
            }else{
                $sql .= " ORDER BY product_stock_in.created_at DESC LIMIT 10 OFFSET 0 ";
            }
            
        }

        $query = $db->query($sql, $params);
        $stockins = $query->getResultArray();

        $stockinModel = new ProductStockInModel();
        $count_stocks = $stockinModel->countAllResults();

        if($stockins){
            return view('clinic/prodExpiry', ['title' => 'Animal Access | Product Stocks and Expiry', 'stockins' => $stockins, 'count_stocks' => $count_stocks]);
        }

        return view('clinic/prodExpiry', ['title' => 'Animal Access | Product Stocks and Expiry']);
    
    }



    //filters
    public function filterProd(){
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
            return  redirect()->back()->with('error', 'Input something first before searching!');
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/products?search='.$search."&col=".$col);
        }
    }

    public function filterStock(){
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
            return  redirect()->back()->with('error', 'Input something first before searching!');
        }else{
            $search = $request->getPost('search');

            return redirect()->to('/clinic/products-expiry?search='.$search);
        }   
    }

    public function filterProducts(){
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
            return  redirect()->back()->with('error', 'Input something first before searching!');
        }else{
            $search = $request->getPost('search');
            $col = $request->getPost('col');

            return redirect()->to('/clinic/products-sold?search='.$search."&col=".$col);
        }   
    }

    public function filterDate(){
        //middleware
        $check = $this->checkAccessAll();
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

            return redirect()->to('/clinic/products-sold?date='.$search);
        }   
    }
}
