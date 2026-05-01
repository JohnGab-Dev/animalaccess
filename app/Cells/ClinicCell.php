<?php

namespace App\Cells;

use App\Models\NotificationModel;
use App\Models\UseraccountModel;
use App\Models\VetOwnerModel;
use App\Models\VetStaffModel;

class ClinicCell
{
    public function index()
    {
        $notifModel = new NotificationModel();

        $data['notifs'] = $notifModel
            ->where('userId', session()->get('user')['userId'])
            ->orderBy('created_at', 'DESC')
            ->findAll(20);

        return view('components/notifOwner', $data);
    }

    public function countNotif(){
        $notifModel = new NotificationModel();

        $data['count'] = $notifModel
            ->where('userId', session()->get('user')['userId'])
            ->where('notifStatus', 'UNREAD')
            ->countAllResults();
        return view('partials/notifCount', $data);
    }

    public function petOwner(){
        $useraccountModel = new UseraccountModel();
        
        $find = $useraccountModel
        ->where('useraccount.userId', session()->get('user')['userId'])
        ->join('pet_owner', 'useraccount.userId = pet_owner.userId')
        ->first();

        return view('partials/petOwner', ['owner' => $find]);
    } 

    public function pet_owner(){
        $useraccountModel = new UseraccountModel();
        
        $find = $useraccountModel
        ->where('useraccount.userId', session()->get('user')['userId'])
        ->join('pet_owner', 'useraccount.userId = pet_owner.userId')
        ->first();

        return view('partials/petOwner', ['owner' => $find]);
    }

    public function pet_owner_profile(){
        $useraccountModel = new UseraccountModel();
        
        $find = $useraccountModel
        ->where('useraccount.userId', session()->get('user')['userId'])
        ->join('pet_owner', 'useraccount.userId = pet_owner.userId')
        ->first();

        return view('partials/petOwnerProfile', ['owner' => $find]);
    }


    public function user(){
        $useraccountModel = new UseraccountModel();
        
        $find = $useraccountModel
        ->where('useraccount.userId', session()->get('user')['userId'])
        ->first();

        $staffModel = new VetStaffModel();
        $staffAll = $staffModel->findAll();

        $vetownerModel = new VetOwnerModel();
        $findOwner = $vetownerModel->findAll();

        return view('partials/clinicP', ['user' => $find, 'staffs' => $staffAll, 'vetowner' => $findOwner]);  
    } 

    public function userName(){
        $useraccountModel = new UseraccountModel();
        
        $find = $useraccountModel
        ->where('useraccount.userId', session()->get('user')['userId'])
        ->first();

        $staffModel = new VetStaffModel();
        $staffAll = $staffModel->findAll();

        $vetownerModel = new VetOwnerModel();
        $findOwner = $vetownerModel->findAll();

        return view('partials/clinicU', ['user' => $find, 'staffs' => $staffAll, 'vetowner' => $findOwner]);
    } 

    
    public function userProfile(){
        $useraccountModel = new UseraccountModel();
        
        $find = $useraccountModel
        ->where('useraccount.userId', session()->get('user')['userId'])
        ->first();

        $staffModel = new VetStaffModel();
        $staffAll = $staffModel->findAll();

        $vetownerModel = new VetOwnerModel();
        $findOwner = $vetownerModel->findAll();

        return view('components/clinicPopup', ['user' => $find, 'staffs' => $staffAll, 'vetowner' => $findOwner]);
    } 

    public function ownerNotif(){
        $notifModel = new NotificationModel();

        $data['notifs'] = $notifModel
            ->where('userId', session()->get('user')['userId'])
            ->orderBy('created_at', 'DESC')
            ->findAll(20);

        return view('partials/notifOwner', $data);
    }
}

