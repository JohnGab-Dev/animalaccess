<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PetOwnerModel;
use App\Models\UseraccountModel;
use App\Models\UseractivitiesModel;
use App\Models\VetStaffModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    //new login and sign up

    public function loginPage(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }
        return view('pages/login', ['title' => 'Animal Access | Login']);
    }

     public function signupPage(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }
        return view('pages/signup', ['title' => 'Animal Access | Signup']);
    }


    //login and signup post
    public function login(){
        //middleware
       if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        $request = $this->request;
        
        $validateCredentials = $this->validate([
            'email' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Email Field is required'
                ]
            ],
            'password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password field is required'
                ]
            ]
        ]);

        if(!$validateCredentials){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $email = $request->getPost('email');  
            $password = $request->getPost('password');
            $useraccount = new UseraccountModel();

            $find = $useraccount->where('userEmail', $email)->first();

            if($find){
                $cpass = $find['userPassword'];

                if(password_verify($password, $cpass)){
                    session()->set('user',$find);
                    $userId = $find['userId'];
                    $userEmail = $find['userEmail'];

                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." has logged in.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);

                    if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                        return redirect()->to('/clinic/dashboard')->with('successLog', 'Welcome to Vet Owners Dashboard!');
                    }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                        if(session()->get('user')['userType'] == 'vet_staff'){
                            $wc = 'Welcome to Staff Dashboard!';
                        }else{
                            $wc = 'Welcome to Veterinarians Dashboard!';
                        }
                        return redirect()->to('/clinic/petowners')->with('successLog', $wc);
                    }else if(session()->get('user')['userType'] == 'pet_owner'){
                        return redirect()->to('/petowner/home')->with('successLog', 'Welcome to Pet Owners Portal!');
                    }else{
                        return redirect()->back()->withInput()->with('error', 'Something went wrong try again!');
                    } 
                }else{
                    return redirect()->back()->withInput()->with('error', 'Invalid Credentials!');
                }
            }else{
                return redirect()->back()->withInput()->with('error', 'Invalid Credentials!');
            }
            
        }
    }

    public function signup(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        $request = $this->request;

        $validateForm = $this->validate([
            'fname' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'This first name field is required',
                    'min_length' => 'First name should consist of atleast 2 characters'
                ]
                ],
            'lname' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'This last name field is required',
                    'min_length' => 'Last name should consist of atleast 2 characters'
                ]
                ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[useraccount.userEmail]',
                'errors' => [
                    'required' => 'This email field is required',
                    'valid_email' => 'Email should be valid email!',
                    'is_unique' => 'Email already used, try another'
                ]
                ],
            'cpnum' => [
                'rules' => 'required|exact_length[11]',
                'errors' => [
                    'required' => 'This contact num field is required',
                    'exact_length' => 'Contact number must consist of 11 numbers only',
                ]
                ],
            'address' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'This address field is required'
                ]
                ],
            'pass' => [
                'rules' => 'required|min_length[8]|max_length[255]|regex_match[/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/]',
                'errors' => [
                'required' => 'The password field is required.',
                'min_length' => 'Password must be at least 8 characters.',
                'regex_match' => 'Please create a password that has at least one capital letter, one number, and one special symbol (like @, #, or !)'
                ]
                ],
            'cpass' => [
                'rules' => 'required|matches[pass]',
                'errors' => [
                    'required' => 'Confirm Password field is required!',
                    'matches' => 'Passwords do not match!'
                ]
                ],
            'role' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please choose what type of user you are!'
                ]
                ],
            'terms' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'You must read and agree first to the terms and conditions, before signing up!'
                ]
            ]

        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $fname = $request->getPost('fname');
            $mname = $request->getPost('mname');
            $lname = $request->getPost('lname');
            $email = $request->getPost('email');
            $cpnum = $request->getPost('cpnum');
            $address = $request->getPost('address');
            $pass = $request->getPost('pass');
            $role = $request->getPost('role');

            $useraccountModel = new UseraccountModel();
            $insertAccount = $useraccountModel->insert([
                'userType' => $role,
                'userEmail' => $email,
                'userPassword' => password_hash($pass, PASSWORD_DEFAULT),
                'userStatus' => 'Unverified'
            ]);

            if($insertAccount){
                if($role == 'pet_owner'){
                    $fetchId = $useraccountModel->where('userEmail', $email)->first();
                    $userId = $fetchId['userId'];

                    $userEmail = $email;
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." a petowner has signed up successfully.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);

                    $petownerModel = new PetOwnerModel();
                    $insertOwner = $petownerModel->insert([
                        'userId' => $userId,
                        'ownerFname' => $fname,
                        'ownerMname' => $mname, 
                        'ownerSurname' => $lname,
                        'ownerCpnum' => $cpnum,
                        'ownerAddress' => $address
                    ]);

                    if($insertOwner){
                        return redirect()->to('/login')->with('success', 'Signup successful! Please wait for vet approval before accessing your account.');
                    }else{
                        return redirect()->back()->withInput()->with('error', 'Something went wrong. Try again!');
                    }
                }else{
                    $fetchId = $useraccountModel->where('userEmail', $email)->first();
                    $userId = $fetchId['userId'];
                    $vetstaffModel = new VetStaffModel();

                    $userEmail = $email;
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." a staff has signed up successfully.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);

                    $insertOwner = $vetstaffModel->insert([
                        'userId' => $userId,
                        'staffFname' => $fname,
                        'staffMname' => $mname, 
                        'staffSurname' => $lname,
                        'staffCpnum' => $cpnum,
                        'staffAddress' => $address
                    ]);

                    if($insertOwner){
                        return redirect()->to('/login')->with('success', 'You have successfully signed up, just wait for vets approval before gaining access of your account.');
                    }else{
                        return redirect()->back()->withInput()->with('error', 'Something went wrong. Try again!');
                    }
                }
            }else{
                return redirect()->back()->withInput()->with('error', 'Something went wrong. Try again!');
            }
        }     
    }


//new forgot password----------------------------------------------------------------------

    public function fgot_email(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        return view('pages/fgot-email', ['title' => 'Animal Access | Forgot Password']);
    }

    public function fgot_cpass(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        if(!session()->has('userCpass')){
            return redirect()->to('/forgotpass/email');
        }

        return view('pages/fgot-cpass', ['title' => 'Animal Access | Change your password']);
    }

    public function fgot_otp(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        if(!session()->has('userFgot')){
            return redirect()->to('/forgotpass/email');
        }

        return view('pages/fgot-otp', ['title' => 'Animal Access | Validate One time password']);
    }

    public function validateEmail(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        $request = $this->request;

        $validateForm = $this->validate([
            'email' => [
                'rules' => 'required|valid_email',
                'errors' => [   
                    'required' => 'Email field is required!',
                    'valid_email' => 'Email should be valid email!'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->withInput()->with('errors', $this->validator);
        }else{
            $emailU = $request->getPost('email');
            $useraccountModel = new UseraccountModel();
            $findUser = $useraccountModel->where('userEmail', $emailU)->first();

            if($findUser){
                $id = $findUser['userId'];
                $otp = rand(100000, 999999);

                $email = \Config\Services::email();
                $email->setFrom('animalaccess2025@gmail.com', 'Animal Access Veterinary Clinic'); 
                $email->setTo($emailU); 
                $email->setSubject('One Time Password');
                $email->setMailType('html');
                $email->setMessage("
                    <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
                        <h2 style='color: #2c3e50;'>Password Reset Request</h2>
                        <p>We received a request to reset your password. Use the One-Time Password (OTP) below to proceed:</p>
                        <p style='font-size: 2rem; font-weight: bold; color: #e74c3c; margin: 20px 0;'>
                            {$otp}
                        </p>
                        <p>Please do not share it with anyone.</p>
                        <p>If you did not request a password reset, you can safely ignore this email.</p>
                        <br>
                        <p>Best regards,<br>
                        <strong>Animal Access Veterinary Clinic</strong></p>
                    </div>
                ");
                if($email->send()){

                    $update = $useraccountModel->update($id, ['userOtp' => $otp]);
                    $userId = $id;
                    $userEmail = $emailU;
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." has request an OTP for password changing.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);
                    if($update){
                        session()->set('userFgot', $findUser);
                        return redirect()->to('/forgotpass/otp');
                    }else{
                        return redirect()->back()->with('error', 'Failed to set One Time Password!');
                    }
                }else{
                    return redirect()->back()->with('error', 'Failed to send One Time Password!');
                }
            }
        }
    }

    public function validateOtp(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }

        $request = $this->request;

        $validateForm = $this->validate([
            'otp' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Otp field is required!'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('errors', $this->validator);
        }else{
            $otp = $request->getPost('otp');
            $userId = session()->get('userFgot')['userId'];

            $useraccountModel = new UseraccountModel();
            $findUser = $useraccountModel->where('userId', $userId)->first();
            if($findUser){
                $userOtp = $findUser['userOtp'];
                if($otp == $userOtp){

                    session()->set('userCpass', [
                        'userId' => $userId,
                        'userEmail' => $findUser['userEmail']
                    ]);

                    
                    $userEmail = $findUser['userEmail'];
                    $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." has validated his/her OTP for password changing.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);

                    return redirect()->to('/forgotpass/cpass');
                }else{
                    return redirect()->back()->with('error', 'Invalid credentials!');
                }
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }
            
        }

    }

    public function validatePassword(){
        //middleware
        if(session()->has('user')){
            if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'){
                return redirect()->to('/clinic/dashboard');
            }else if(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'){
                return redirect()->to('/clinic/petowners');
            }else if(session()->get('user')['userType'] == 'pet_owner'){
                return redirect()->to('/petowner/home');
            }
        }
        $request = $this->request;

        $validateForm = $this->validate([
            'pass' => [
                'rules' => 'required|min_length[8]|max_length[255]|regex_match[/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/]',
                'errors' => [
                'required' => 'The password field is required.',
                'min_length' => 'Password must be at least 8 characters.',
                'regex_match' => 'Please create a password that has at least one capital letter, one number, and one special symbol (like @, #, or !)'
                ]
                ],
            'cpass' => [
                'rules' => 'required|matches[pass]',
                'errors' => [
                    'required' => 'Confirm Password field is required!',
                    'matches' => 'Passwords do not match!'
                ]
            ]
        ]);

        if(!$validateForm){
            return redirect()->back()->with('errors', $this->validator);
        }else{
            $userId = session()->get('userFgot')['userId'];
            $pass = $request->getPost('pass');

            $useraccountModel = new UseraccountModel();
            $updatePass = $useraccountModel->update($userId, ['userPassword' => password_hash($pass, PASSWORD_DEFAULT), 'userOtp' => '']);

            if($updatePass){

                $userEmail = session()->get('userCpass')['userEmail'];
                $actModel = new UseractivitiesModel();
                    $actLog = "User ".$userEmail." has successfully changed his/her password.";
                    $actModel->insert([
                        'userId' => $userId,
                        'actLog' => $actLog
                    ]);
                
                session()->remove('userFgot');
                session()->remove('userCpass');
                return redirect()->to('/login')->with('success', 'Password has been reset successfully!');
            }else{
                return redirect()->back()->with('error', 'Something went wrong, Try again!');
            }

        }
    }


    public function logout(){
        
        if(session()->has('user')){
            $userId = session()->get('user')['userId'];
            $userEmail = session()->get('user')['userEmail'];
            $actModel = new UseractivitiesModel();
            $actLog = "User ".$userEmail." has logged out.";
            $actModel->insert([
                'userId' => $userId,
                'actLog' => $actLog
            ]);
            session()->remove('user');
        }

        if(session()->has('userFgot')){
            session()->remove('userFgot');
        }

        if(session()->has('userCpass')){
            session()->remove('userCpass');
        }
        
        return redirect()->to('/login')->with('success', 'Logout Successful!');
    }
}
