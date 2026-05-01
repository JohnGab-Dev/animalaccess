<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductStockInModel;
use App\Models\ProductStockOutModel;
use App\Models\ServiceConductedModel;
use App\Models\ServiceModel;
use CodeIgniter\HTTP\ResponseInterface;
use TCPDF;

class ReportController extends BaseController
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
    public function reports()
    {      
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;  

        $request = $this->request;
        $year = $request->getGet('year');
        
        $servconModel = new ServiceConductedModel();
        $total_count = $servconModel->groupBy('DATE(created_at)')->countAllResults();
        $total_service = $servconModel->countAllResults();

        $perMonths = $servconModel
            ->select('COUNT(*) AS ct, MONTH(created_at) AS mt')
            ->groupBy('MONTH(created_at)')
            ->orderBy('MONTH(created_at)', 'ASC')
            ->findAll();
        
        $years = $servconModel
            ->select('YEAR(created_at) as years')
            ->groupBy('YEAR(created_at)')
            ->orderBy('years', 'ASC')
            ->findAll();

        if($year){
            $perMonths = $servconModel
                ->select('COUNT(*) AS ct, MONTH(created_at) AS mt')
                ->where('YEAR(created_at)', $year)
                ->groupBy('MONTH(created_at)')
                ->orderBy('MONTH(created_at)', 'ASC')
                ->findAll();

            $total_count = $servconModel->where('YEAR(created_at)', $year)->groupBy('DATE(created_at)')->countAllResults();
            $total_service = $servconModel->where('YEAR(created_at)', $year)->countAllResults();
        }

        return view('clinic/reports', ['title' => 'Animal Access | Clinic Performance', 'total_count' => $total_count, 'total_service' => $total_service, 'perMonths' => $perMonths, 'years' => $years ]);
    }

    public function common_cases()
        {
            // middleware
            $check = $this->checkAccessOwner(); 
            if ($check) return $check;

            $servModel = new ServiceModel();

            
            $year  = $this->request->getGet('year');    
            $month = $this->request->getGet('month');
            $date  = $this->request->getGet('date');

            
            $servModel->select('service.*, COUNT(service_conducted.servId) as conducts')
                    ->join('service_conducted', 'service_conducted.servId = service.servId', 'left')
                    ->groupBy('service.servId')
                    ->orderBy('conducts', 'DESC')
                    ->limit(10);
            
            if ($year && $month) {
                
                $servModel->where('YEAR(service_conducted.created_at)', $year)
                        ->where('MONTH(service_conducted.created_at)', $month);

            } elseif ($date) {
                
                $servModel->where('DATE(service_conducted.created_at)', $date);
                
            }

            
            $servs = $servModel->findAll();
            $total_service = 0;
            if (!empty($servs)) {
                $total_service = max(array_column($servs, 'conducts'));
            }

            $servconModel = new ServiceConductedModel();
            $years = $servconModel->select('YEAR(created_at) as years')
                                ->groupBy('YEAR(created_at)')
                                ->orderBy('years', 'ASC')
                                ->findAll();

            return view(
                'clinic/common_cases',
                [
                    'title'         => "Animal Access | Pet's Most Common Cases",
                    'servs'         => $servs,
                    'years'         => $years,
                    'total_service' => $total_service
                ]
            );
        }


    public function prod_reports(){
        // middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check; 

        $request = $this->request;
        $prodModel = new ProductModel();
        $stockoutModel = new ProductStockOutModel();

        $year  = $request->getGet('year');
        $month = $request->getGet('month');
        $date  = $request->getGet('date');

        // Base query for products
        $prodModel->select('product.*, COALESCE(SUM(product_stock_out.stockoutQTY), 0) as checkouts')
                ->join('product_stock_out', 'product_stock_out.prodId = product.prodId', 'left')
                ->groupBy('product.prodId')
                ->orderBy('checkouts', 'DESC')
                ->limit(10);

        // Apply filters
        if($year && $month){
            $prodModel->join(
                        'product_stock_out',
                        'product_stock_out.prodId = product.prodId 
                        AND YEAR(product_stock_out.created_at) = ' . $year . 
                        ' AND MONTH(product_stock_out.created_at) = ' . $month,
                        'left'
                    )
                    ->join('product_category', 'product_category.prodcatId = product.prodcatId', 'left');
        } else if($date){
            $prodModel->groupStart()
                    ->where('DATE(product_stock_out.created_at)', $date)
                    ->orWhere('product_stock_out.prodId IS NULL')
                    ->groupEnd()
                    ->join('product_category', 'product_category.prodcatId = product.prodcatId', 'left');
        }

        // Fetch products
        $prods = $prodModel->findAll();

        // Get the highest checkout value
        $total_qty = 0;
        if (!empty($prods)) {
            $total_qty = max(array_column($prods, 'checkouts'));
        }

        // Years for filter dropdown
        $years = $stockoutModel->select('YEAR(created_at) as years')
                            ->groupBy('YEAR(created_at)')
                            ->orderBy('years', 'ASC')
                            ->findAll();

        return view('clinic/prodReports', [
            'title' => 'Animal Access | Product Reports',
            'prods' => $prods,
            'total_qty' => $total_qty,
            'years' => $years
        ]);
    }


    public function low_stocks(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check; 

        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }

        $prodModel = new ProductModel();
        $prods = $prodModel->join('product_category', 'product_category.prodcatId = product.prodcatId')->where('product.prodStatus', 'Low Stock')->orwhere('.product.prodStatus', 'Out of Stock')->orderBy('prodName', 'ASC')->findAll(10, $offset);

        $count_of_all = $prodModel->where('prodStatus', 'Low Stock')->orwhere('prodStatus', 'Out of Stock')->orderBy('prodName', 'ASC')->countAllResults();

        return view('clinic/low_stocks', ['title' => 'Animal Access | Low Stocks Products', 'prods' => $prods, 'count_of_all' => $count_of_all]);
    }

    public function expiring(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check; 

        $request = $this->request;
        $page = $request->getGet('page');
        $offset = 0;
        if($page){
            $offset = $page * 10;
        }

        $stockinModel = new ProductStockInModel();
        $prods = $stockinModel->join('product', 'product.prodId = product_stock_in.prodId')->where('product_stock_in.stockinStatus', 'Near Expiry')->orWhere('product_stock_in.stockinStatus', 'Expired')->findAll(10, $offset);

        $count_of_all = $stockinModel->join('product', 'product.prodId = product_stock_in.prodId')->where('product_stock_in.stockinStatus', 'Near Expiry')->orWhere('product_stock_in.stockinStatus', 'Expired')->countAllResults();

        return view('clinic/expiring', ['title' => 'Animal Access | Expiring Products', 'prods' => $prods, 'count_of_all' => $count_of_all]);
    }

    //processed
    public function processed(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check; 
        
        $request = $this->request;
        $id = $request->getGet('id');
        $stockinModel = new ProductStockInModel();

        $delete = $stockinModel->delete($id);

        if($delete){
            return redirect()->back()->with('success', 'Stock in products processed succesfully!');
        }else{
            return redirect()->back()->with('error', 'Something went wrong, try again');
        }
    }

    public function pdf_report()
    {
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $year = $request->getGet('year');
        
        $servconModel = new ServiceConductedModel();
        $total_service = $servconModel->countAllResults();

        $perMonths = $servconModel
            ->select('COUNT(*) AS ct, MONTH(created_at) AS mt')
            ->groupBy('MONTH(created_at)')
            ->orderBy('MONTH(created_at)', 'ASC')
            ->findAll();

        if($year){
            $perMonths = $servconModel
                ->select('COUNT(*) AS ct, MONTH(created_at) AS mt')
                ->where('YEAR(created_at)', $year)
                ->groupBy('MONTH(created_at)')
                ->orderBy('MONTH(created_at)', 'ASC')
                ->findAll();
        }
        
        $pdf = new \TCPDF();
        $pdf->SetCreator('Animal Access Veterinary Clinic');
        $pdf->SetAuthor('Animal Access');
        $pdf->SetTitle('Clinic Report');
        $pdf->SetMargins(20, 10, 20); 
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false); 
        $pdf->AddPage();

        $logoWidth = 15;   
        $fontSize  = 22;    
        $y = 12;         
        $logoX = 22; 

        $pdf->Image('assets/aavc_logoB.jpg', $logoX, $y, $logoWidth);

        $lineX = $logoX + $logoWidth + 2;
        $lineY1 = $y;                    
        $lineY2 = $y + 20;
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.6);  
        $pdf->Line($lineX, $lineY1, $lineX, $lineY2);
        $textX = $lineX + 2; 
        $pdf->SetXY($textX, $y);
        $pdf->SetFont('dejavusans', 'B', $fontSize);
        $pdf->Cell(0, 8, 'Animal Access Veterinary Clinic', 0, 1, 'L');
        $pdf->SetFont('dejavusans', '', 9);
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, 'Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines (3010)', 0, 1, 'L');
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, '+63 9055847896 | animal.access@gmail.com', 0, 1, 'L');
        $pdf->Ln(10);
        $yr = "";
        if($year){
            $yr = '('.$year.')';
        }
        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'Clinics Service Performance'.$yr, 0, 1, 'C');
        $pdf->Ln(3);

        $pdf->SetFont('dejavusans', '', 10);
        
        $html = '<table border="0.1" cellpadding="5">
                    <tr style="background-color:#2563EB; font-weight:bold; color:white;">
                        <th width="30%">Month</th>
                        <th width="40%">Number Conducted</th>
                        <th width="30%">Percentage</th>
                    </tr>';
        if(!empty($perMonths)){
        foreach ($perMonths as $row) {
            $cons = (int)($row['ct'] ?? 0);
            $total = (int)($total_service ?? 1);

            $percent = $total > 0 ? ($cons / $total) * 100 : 0;

            $html .= '<tr style="border-bottom: 1px solid black;">
                        <td>' . date('F', mktime(0, 0, 0, $row['mt'], 1)) . '</td>
                        <td>' . esc($row['ct']) . '</td>
                        <td>' . number_format($percent, 2, '.', '') . '%</td>
                    </tr>';
        }}else{
            $html .= '<td colspan=5 style="border-bottom: 1px solid black;">No results found!</td>';
        }
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, 'C');
        $pdf->Ln(20);

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdfContent = $pdf->Output('clinic_performance.pdf', 'S');

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="medical_record.pdf"')
            ->setBody($pdfContent);
    }

    public function pdf_cases(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;
        
        $servModel = new ServiceModel();
        $servs = $servModel
            ->select('service.*, COALESCE(COUNT(service_conducted.servId), 0) as conducts, service_category.*')
            ->join('service_conducted', 'service_conducted.servId = service.servId', 'left')
            ->join('service_category', 'service_category.servcatId = service.servcatId', 'left')
            ->groupBy('service.servId')
            ->orderBy('conducts', 'DESC')
            ->findAll();
        $servconModel = new ServiceConductedModel();
        $total_serv = $servconModel->countAllResults();
        
        $request = $this->request;
        $year = $request->getGet('year');
        $month = $request->getGet('month');
        $date = $request->getGet('date');

        if($year && $month){
            $servs = $servModel
                ->select('service.*, service_category.*, COALESCE(COUNT(service_conducted.servId), 0) as conducts')
                ->join(
                    'service_conducted',
                    'service_conducted.servId = service.servId 
                    AND YEAR(service_conducted.created_at) = ' . $year . 
                    ' AND MONTH(service_conducted.created_at) = ' . $month,
                    'left'
                )
                ->join('service_category', 'service_category.servcatId = service.servcatId', 'left')
                ->groupBy('service.servId')
                ->orderBy('conducts', 'DESC')
                ->findAll();
            $total_serv = $servconModel->where('YEAR(created_at)', $year)->where('MONTH(created_at)', $month)->countAllResults();
        }else if($date){
            $servs = $servModel
            ->select('service.*, service_category.*, COUNT(service_conducted.servId) as conducts')
            ->join('service_conducted', 'service_conducted.servId = service.servId', 'left')
            ->join('service_category', 'service_category.servcatId = service.servcatId', 'left')
            ->groupStart()  // <-- important
                ->where('DATE(service_conducted.created_at)', $date)
                ->orWhere('service_conducted.servId IS NULL')
            ->groupEnd()
            ->groupBy('service.servId')
            ->orderBy('conducts', 'DESC')
            ->findAll();
            $total_serv = $servconModel->where('DATE(created_at)', $date)->countAllResults();
        }
        
        $pdf = new \TCPDF();
        $pdf->SetCreator('Animal Access Veterinary Clinic');
        $pdf->SetAuthor('Animal Access');
        $pdf->SetTitle('Clinic Report');
        $pdf->SetMargins(20, 10, 20); 
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        $logoWidth = 15;   
        $fontSize  = 22;    
        $y = 12;         
        $logoX = 22; 

        $pdf->Image('assets/aavc_logoB.jpg', $logoX, $y, $logoWidth);

        $lineX = $logoX + $logoWidth + 2;
        $lineY1 = $y;                    
        $lineY2 = $y + 20;
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.6);  
        $pdf->Line($lineX, $lineY1, $lineX, $lineY2);
        $textX = $lineX + 2; 
        $pdf->SetXY($textX, $y);
        $pdf->SetFont('dejavusans', 'B', $fontSize);
        $pdf->Cell(0, 8, 'Animal Access Veterinary Clinic', 0, 1, 'L');
        $pdf->SetFont('dejavusans', '', 9);
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, 'Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines (3010)', 0, 1, 'L');
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, '+63 9055847896 | animal.access@gmail.com', 0, 1, 'L');
        $pdf->Ln(10);

        $mt = "";
        $txt = "";
        if($year && $month){
            $mt = date('F', strtotime('2025-'.$month.'-01'));
            $txt = '('.$mt.', '.$year.')';
        }else if($date){
            $mt = date('F j, Y', strtotime($date));
            $txt = '('.$mt.')';
        }

        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'Clinics Service Performance'.$txt, 0, 1, 'C');
        $pdf->Ln(3);

        $pdf->SetFont('dejavusans', '', 10);
        
        $html = '<table border="0.1" cellpadding="5">
                    <tr style="background-color:#2563EB; font-weight:bold; color:white;">
                        <th width="10%">No.</th>
                        <th width="30%">Service</th>
                        <th width="25%">Category</th>
                        <th width="15%">Numbers Conducted</th>
                        <th width="20%">Percentage</th>
                    </tr>';
        if(!empty($servs)){
            $count = 0;
        foreach ($servs as $row) {
            $cons = (int)($row['conducts'] ?? 0);
            $total = (int)($total_serv ?? 1);

            $percent = $total > 0 ? ($cons / $total) * 100 : 0;

            $html .= '<tr style="border-bottom: 1px solid black;">
                        <td>' . ++$count . '</td>
                        <td>' . $row['servName'] . '</td>
                        <td>' . $row['servType'] . '</td>
                        <td>' . $row['conducts'] . '</td>
                        <td>' . number_format($percent, 2, '.', '') . '%</td>
                    </tr>';
        }}else{
            $html .= '<td colspan=5 style="border-bottom: 1px solid black;">No results found!</td>';
        }
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, 'C');
        $pdf->Ln(20);

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdfContent = $pdf->Output('clinic_performance.pdf', 'S');

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="medical_record.pdf"')
            ->setBody($pdfContent);
    }

    public function pdf_products(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check; 
        
        $prodModel = new ProductModel();
        $prods = $prodModel
            ->select('product.*, COALESCE(SUM(product_stock_out.stockoutQTY), 0) as checkouts, product_category.*')
            ->join('product_stock_out', 'product_stock_out.prodId = product.prodId', 'left')
            ->join('product_category', 'product_category.prodcatId = product.prodcatId', 'left')
            ->groupBy('product.prodId')
            ->orderBy('checkouts', 'DESC')
            ->findAll();

        $stockoutModel = new ProductStockOutModel();

        $total_qty = $stockoutModel->selectSum('stockoutQTY')->first()['stockoutQTY'] ?? 0;

        $request = $this->request;
        $year = $request->getGet('year');
        $month = $request->getGet('month');
        $date = $request->getGet('date');

        if($year && $month){
            $prods = $prodModel
                ->select('product.*, product_category.*, COALESCE(SUM(product_stock_out.stockoutQTY), 0) as checkouts')
                ->join(
                    'product_stock_out',
                    'product_stock_out.prodId = product.prodId 
                    AND YEAR(product_stock_out.created_at) = ' . $year . 
                    ' AND MONTH(product_stock_out.created_at) = ' . $month,
                    'left'
                )
                ->join('product_category', 'product_category.prodcatId = product.prodcatId', 'left')
                ->groupBy('product.prodId')
                ->orderBy('checkouts', 'DESC')
                ->findAll();
            $total_qty = $stockoutModel->selectSum('stockoutQTY')->where('YEAR(created_at)', $year)->where('MONTH(created_at)', $month)->first()['stockoutQTY'] ?? 0;
        }else if($date){
            $prods = $prodModel
                ->select('product.*, product_category.*, COALESCE(SUM(product_stock_out.stockoutQTY), 0) as checkouts')
                ->join('product_stock_out', 'product_stock_out.prodId = product.prodId', 'left')
                ->join('product_category', 'product_category.prodcatId = product.prodcatId', 'left')
                ->groupStart()
                    ->where('DATE(product_stock_out.created_at)', $date)
                    ->orWhere('product_stock_out.prodId IS NULL')
                ->groupEnd()
                ->groupBy('product.prodId')
                ->orderBy('checkouts', 'DESC')
                ->findAll();
            $total_qty = $stockoutModel->selectSum('stockoutQTY')->where('DATE(created_at)', $date)->first()['stockoutQTY'] ?? 0;
        }

        $pdf = new \TCPDF();
        $pdf->SetCreator('Animal Access Veterinary Clinic');
        $pdf->SetAuthor('Animal Access');
        $pdf->SetTitle('Product Report');
        $pdf->SetMargins(20, 10, 20); 
        $pdf->setPrintHeader(false); 
        $pdf->setPrintFooter(false); 
        $pdf->AddPage();

        $logoWidth = 15;   
        $fontSize  = 22;    
        $y = 12;         
        $logoX = 22; 

        $pdf->Image('assets/aavc_logoB.jpg', $logoX, $y, $logoWidth);

        $lineX = $logoX + $logoWidth + 2;
        $lineY1 = $y;                    
        $lineY2 = $y + 20;
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.6);  
        $pdf->Line($lineX, $lineY1, $lineX, $lineY2);
        $textX = $lineX + 2; 
        $pdf->SetXY($textX, $y);
        $pdf->SetFont('dejavusans', 'B', $fontSize);
        $pdf->Cell(0, 8, 'Animal Access Veterinary Clinic', 0, 1, 'L');
        $pdf->SetFont('dejavusans', '', 9);
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, 'Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines (3010)', 0, 1, 'L');
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, '+63 9055847896 | animal.access@gmail.com', 0, 1, 'L');
        $pdf->Ln(10);

        $mt = "";
        $txt = "";
        if($year && $month){
            $mt = date('F', strtotime('2025-'.$month.'-01'));
            $txt = '('.$mt.', '.$year.')';
        }else if($date){
            $mt = date('F j, Y', strtotime($date));
            $txt = '('.$mt.')';
        }
        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'Clinics Product Performance'.$txt, 0, 1, 'C');
        $pdf->Ln(3);

    
        $pdf->SetFont('dejavusans', '', 10);
        
        $html = '<table border="0.1" cellpadding="5">
                    <tr style="background-color:#2563EB; font-weight:bold; color:white;">
                        <th width="10%">No.</th>
                        <th width="30%">Product</th>
                        <th width="25%">Category</th>
                        <th width="15%">Checkouts</th>
                        <th width="20%">Percentage</th>
                    </tr>';
        if(!empty($prods)){
            $count = 0;
        foreach ($prods as $row) {
            $cons = (int)($row['checkouts'] ?? 0);
            $total = (int)($total_qty ?? 1);

            $percent = $total > 0 ? ($cons / $total) * 100 : 0;

            $html .= '<tr style="border-bottom: 1px solid black;">
                        <td>' . ++$count . '</td>
                        <td>' . $row['prodName'] . '</td>
                        <td>' . $row['prodType'] . '</td>
                        <td>' . $row['checkouts'] . '</td>
                        <td>' . number_format($percent, 2, '.', '') . '%</td>
                    </tr>';
        }}else{
            $html .= '<td colspan=5 style="border-bottom: 1px solid black;">No results found!</td>';
        }
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, 'C');
        $pdf->Ln(20);
        
        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdfContent = $pdf->Output('product_performance.pdf', 'S');
        
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="medical_record.pdf"')
            ->setBody($pdfContent);
    }

    public function pdf_low_stocks(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check; 
        
        $prodModel = new ProductModel();
        $prods = $prodModel->join('product_category', 'product_category.prodcatId = product.prodcatId')->where('product.prodStatus', 'Low Stock')->orwhere('.product.prodStatus', 'Out of Stock')->orderBy('prodName', 'ASC')->findAll();

        $pdf = new \TCPDF();
        
        $pdf->SetCreator('Animal Access Veterinary Clinic');
        $pdf->SetAuthor('Animal Access');
        $pdf->SetTitle('Product Report');
        $pdf->SetMargins(20, 10, 20); 
        $pdf->setPrintHeader(false); 
        $pdf->setPrintFooter(false); 
        $pdf->AddPage();

        $logoWidth = 15;   
        $fontSize  = 22;    
        $y = 12;         
        $logoX = 22; 

        $pdf->Image('assets/aavc_logoB.jpg', $logoX, $y, $logoWidth);

        $lineX = $logoX + $logoWidth + 2;
        $lineY1 = $y;                    
        $lineY2 = $y + 20;
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.6);  
        $pdf->Line($lineX, $lineY1, $lineX, $lineY2);
        $textX = $lineX + 2; 
        $pdf->SetXY($textX, $y);
        $pdf->SetFont('dejavusans', 'B', $fontSize);
        $pdf->Cell(0, 8, 'Animal Access Veterinary Clinic', 0, 1, 'L');
        $pdf->SetFont('dejavusans', '', 9);
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, 'Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines (3010)', 0, 1, 'L');
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, '+63 9055847896 | animal.access@gmail.com', 0, 1, 'L');
        $pdf->Ln(10);

        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'Low stock products', 0, 1, 'C');
        $pdf->Ln(3);

    
        $pdf->SetFont('dejavusans', '', 10);
        
        $html = '<table border="0.1" cellpadding="5">
                    <tr style="background-color:#2563EB; font-weight:bold; color:white;">
                        <th width="10%">No.</th>
                        <th width="30%">Product</th>
                        <th width="25%">Category</th>
                        <th width="15%">Stocks Left</th>
                        <th width="20%">Status</th>
                    </tr>';
        if(!empty($prods)){
            $count = 0;
        foreach ($prods as $row) {
            $html .= '<tr style="border-bottom: 1px solid black;">
                        <td>' . ++$count . '</td>
                        <td>' . $row['prodName'] . '</td>
                        <td>' . $row['prodType'] . '</td>
                        <td>' . $row['prodStock'] . '</td>
                        <td>' . $row['prodStatus'] . '</td>
                    </tr>';
        }}else{
            $html .= '<td colspan=5 style="border-bottom: 1px solid black;">No results found!</td>';
        }
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, 'C');
        $pdf->Ln(20);
        
        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdfContent = $pdf->Output('product_low.pdf', 'S');
        
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="medical_record.pdf"')
            ->setBody($pdfContent);
    }

    public function pdf_expiring(){
        //middleware
        $check = $this->checkAccessAll();
        if ($check) return $check; 
        
        $stockinModel = new ProductStockInModel();
        $prods = $stockinModel->join('product', 'product.prodId = product_stock_in.prodId')->join('product_category', 'product.prodcatId = product_category.prodcatId')->where('product_stock_in.stockinStatus', 'Near Expiry')->orWhere('product_stock_in.stockinStatus', 'Expired')->findAll();

        $pdf = new \TCPDF();
        $pdf->SetCreator('Animal Access Veterinary Clinic');
        $pdf->SetAuthor('Animal Access');
        $pdf->SetTitle('Product Report');
        $pdf->SetMargins(20, 10, 20); 
        $pdf->setPrintHeader(false); 
        $pdf->setPrintFooter(false); 
        $pdf->AddPage();

        $logoWidth = 15;   
        $fontSize  = 22;    
        $y = 12;         
        $logoX = 22; 

        $pdf->Image('assets/aavc_logoB.jpg', $logoX, $y, $logoWidth);

        $lineX = $logoX + $logoWidth + 2;
        $lineY1 = $y;                    
        $lineY2 = $y + 20;
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.6);  
        $pdf->Line($lineX, $lineY1, $lineX, $lineY2);
        $textX = $lineX + 2; 
        $pdf->SetXY($textX, $y);
        $pdf->SetFont('dejavusans', 'B', $fontSize);
        $pdf->Cell(0, 8, 'Animal Access Veterinary Clinic', 0, 1, 'L');
        $pdf->SetFont('dejavusans', '', 9);
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, 'Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines (3010)', 0, 1, 'L');
        $pdf->SetX($textX);
        $pdf->Cell(0, 5, '+63 9055847896 | animal.access@gmail.com', 0, 1, 'L');
        $pdf->Ln(10);

        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'Products Expiring', 0, 1, 'C');
        $pdf->Ln(3);

        $pdf->SetFont('dejavusans', '', 10);
        
        $html = '<table border="0.1" cellpadding="5">
                    <tr style="background-color:#2563EB; font-weight:bold; color:white;">
                        <th width="7%">No.</th>
                        <th width="25%">Product</th>
                        <th width="20%">Category</th>
                        <th width="15%">Items</th>
                        <th width="20%">Expiry</th>
                        <th width="13%">Status</th>
                    </tr>';
        if(!empty($prods)){
            $count = 0;
        foreach ($prods as $row) {

            $html .= '<tr style="border-bottom: 1px solid black;">
                        <td>' . ++$count . '</td>
                        <td>' . $row['prodName'] . '</td>
                        <td>' . $row['prodType'] . '</td>
                        <td>' . $row['stockinQTY'] . '</td>
                        <td>' . date('F j, Y', strtotime($row['stockinExpiry'])) . '</td>
                        <td>' .  $row['stockinStatus'] . '</td>
                    </tr>';
        }}else{
            $html .= '<td colspan=5 style="border-bottom: 1px solid black;">No results found!</td>';
        }
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, 'C');
        $pdf->Ln(20);
        
        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdfContent = $pdf->Output('product_performance.pdf', 'S');
        
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="medical_record.pdf"')
            ->setBody($pdfContent);
    }


    public function filt_rep(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $validateForm = $this->validate([
            'year' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('error', 'Input something first before searching records!');
        }else{
            $year = $request->getPost('year');

            return redirect()->to('/clinic/reports?year='.$year);
        }
    }

        public function filt_com(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $validateForm = $this->validate([
            'year' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ],
            'month' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ],
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('error', 'Input something first before searching records!');
        }else{
            $year = $request->getPost('year');
            $month = $request->getPost('month');
            $day = $request->getPost('day');
            if($day != ''){
                if($month != '' && $year != ''){
                    $date = $year.'-'.$month.'-'.$day;
                    return redirect()->to('/clinic/common-cases?date='.$date);
                }else{
                    return  redirect()->back()->with('error', 'Filtering day requires to fill all field!');
                }
            }else if($month != '' && $year != '' && $day == ''){
                return redirect()->to('/clinic/common-cases?year='.$year.'&month='.$month);
            }
        }
    }

    public function filt_prod(){
        //middleware
        $check = $this->checkAccessOwner();
        if ($check) return $check;

        $request = $this->request;
        $validateForm = $this->validate([
            'year' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ],
            'month' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Input something first before searching records!'
                ]
            ]
        ]);

        if(!$validateForm){
            return  redirect()->back()->with('error', 'Input something first before searching records!');
        }else{
            $year = $request->getPost('year');
            $month = $request->getPost('month');
            $day = $request->getPost('day');
            if($day != ''){
                if($month != '' && $year != ''){
                    $date = $year.'-'.$month.'-'.$day;
                    return redirect()->to('/clinic/prod-reports?date='.$date);
                }else{
                    return  redirect()->back()->with('error', 'Filtering day requires to fill all field!');
                }
            }else if($month != '' && $year != '' && $day == ''){
                return redirect()->to('/clinic/prod-reports?year='.$year.'&month='.$month);
            }
        }
    }

}
