<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\NotificationModel;
use App\Models\PetModel;
use App\Models\PetOwnerModel;
use App\Models\ProductModel;
use App\Models\ProductStockInModel;
use App\Models\ScheduleModel;
use App\Models\UseraccountModel;
use CodeIgniter\HTTP\ResponseInterface;

class AppsendController extends BaseController
{
    public function scan_send()
    {
        ignore_user_abort(true);
        set_time_limit(0);
        $appModel = new AppointmentModel();
        $notifModel = new NotificationModel();

        $date = date('Y-m-d');
        $apps = $appModel->select('appointment.*, pet.*, pet_owner.userId as userid, pet_owner.ownerSurname, useraccount.*, service.*')->join('pet_owner', 'pet_owner.ownerId = appointment.ownerId')->join('pet', 'pet.petId = appointment.petId')->join('service', 'service.servId = appointment.servId')->join('useraccount', 'useraccount.userId = pet_owner.userId')->where('appDate', $date)->where('email_sent', '0')->findAll();

        if(!empty($apps)){
            foreach($apps as $app){
                $serv = $app['servName'];
                $Uemail = $app['userEmail'];
                $pet = $app['petName'];
                $owner = $app['ownerSurname'];
                $userId = $app['userid'];
                $appStart = date('g:i A', strtotime($app['appStart']));
                $appEnd = date('g:i A', strtotime($app['appEnd']));
                $appDate = date('F j, Y', strtotime($app['appDate']));

                $msg = "
                    <p>Dear Mr/Mrs {$owner},</p>
                    <p>This is a friendly reminder about your upcoming appointment:</p>
                    <ul>
                        <li><strong>Date:</strong> {$appDate}</li>
                        <li><strong>Time:</strong> {$appStart} – {$appEnd}</li>
                        <li><strong>Pet:</strong> {$pet}</li>
                        <li><strong>Service Availed:</strong> {$serv}</li>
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
                $email->setTo($Uemail); 
                $email->setSubject('Appointment Reminder');
                $email->setMessage($msg);
                $email->setMailType('html');

                if($email->send()) {
                    $appModel->update($app['appId'], ['email_sent' => 1]);
                    $notifMsg = "Reminder: You have appointment this ".$appDate." which will start from ".$appStart." to ".$appEnd;
                    $notifModel->insert([
                        'userId' => $userId,
                        'notifTitle' => "Appointment Reminder",
                        'notifMsg' => $notifMsg
                    ]);

                    return $this->response->setJSON(['status' => 'success', 'message' => 'Email sent']);
                }else{
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Email failed']);
                }
            }
        }
    }

    public function expiry_scan(){
        ignore_user_abort(true);
        set_time_limit(0);

        $userId = session()->get('user')['userId'];
        $stockinModel = new ProductStockInModel();
        $stockins = $stockinModel->where('notif_sent', '0')->findAll();

        $limitDate = date('Y-m-d', strtotime('+150 days')); // today + 150 days
        $today = date('Y-m-d');

        $title = '';
        $msg = '';
        $expStatus = '';
        $expiring = false;
        
        if(!empty($stockins)){
                foreach($stockins as $stockin){
                    $expStatus = 'Good';
                    $expiry = $stockin['stockinExpiry'];
                if($expiry <= $limitDate && $expiry > $today) {
                    $expStatus = 'Near Expiry';
                    $title = 'Product Expiring';
                    $msg = 'Expiring products detected — check inventory.';
                    $expiring = true;
                    $stockinId = $stockin['stockinId'];
                    $stockinModel->update($stockinId, [
                        'notif_sent' => '1',
                        'stockinStatus' => $expStatus
                    ]);
                }else if($expiry == $today){
                    $expStatus = 'Expired';
                    $title = 'Product Expired';
                    $msg = 'Expired products detected — check inventory.';
                    $expiring = true;
                    $stockinId = $stockin['stockinId'];
                    $stockinModel->update($stockinId, [
                        'notif_sent' => '1',
                        'stockinStatus' => $expStatus
                    ]);
                }
            }   
        }
         
        if($expiring == true){
            $notifModel = new NotificationModel();
            $notifModel->insert([
                'userId'    => $userId,
                'notifTitle'=> $title,
                'notifMsg'  => $msg
            ]);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Notification sent']);
        }else{
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to send notification']);
        }      
    }

    public function app_scan(){
        ignore_user_abort(true);
        set_time_limit(0);
        $date = date('Y-m-d');

        $appModel = new AppointmentModel();

       $update = $appModel
            ->where('appStatus', 'Pending')
            ->where('appDate <', $date)
            ->set(['appStatus' => 'Missed'])
            ->update();

        if($update){
            return $this->response->setJSON(['status' => 'success', 'message' => 'Appointments updated successfully!']);
        }else{
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update appointment status']);
        }
    }


    public function sched_scan(){
        ignore_user_abort(true);
        set_time_limit(0);
        $date = date('Y-m-d');

        $schedModel = new ScheduleModel();

       $delete = $schedModel
            ->groupStart()
                ->where('schedDate <', $date)
                ->orGroupStart()
                    ->where('schedDate', $date)
                    ->where('schedStart <', date('H:i:s'))
                ->groupEnd()
            ->groupEnd()
            ->where('schedStatus', 'Available')
            ->delete();


        if($delete){
            return $this->response->setJSON(['status' => 'success', 'message' => 'Schedules updated successfully!']);
        }else{
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update schedules status']);
        }
    }

    public function pet_scan(){
        ignore_user_abort(true);
        set_time_limit(0);
        $petModel = new PetModel();
        $notifModel = new NotificationModel();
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

            $pets = $petModel
                ->where('petBday >=', $minDate)
                ->where('petBday <=', $maxDate)
                ->where('petClinicState', 'Unverified')
                ->findAll();

            foreach ($pets as $pet) {
                $petowner = $ownerModel->where('ownerId', $pet['ownerId'])->first();
                $userId = $petowner['userId'];
                $notifData = [
                    'userId' => $userId,
                    'notifTitle'   => 'Announcement',
                    'notifMsg' => "Hello {$petowner['ownerFname']}, Your pet {$pet['petName']} is now about {$months} months old. This is the recommended time for their anti-rabies vaccination. Please visit our clinic at your earliest convenience. Our team will be happy to assist and take great care of your pet.",
                    'notifStatus'  => 'UNREAD',
                ];

                $exists = $notifModel
                    ->where('userId', $userId)
                    ->where('notifMsg', "Hello {$petowner['ownerFname']}, Your pet {$pet['petName']} is now about {$months} months old. This is the recommended time for their anti-rabies vaccination. Please visit our clinic at your earliest convenience. Our team will be happy to assist and take great care of your pet.")
                    ->first();

                if (!$exists) {
                    $notifModel->insert($notifData);
                }
            }
        }

    }

}
