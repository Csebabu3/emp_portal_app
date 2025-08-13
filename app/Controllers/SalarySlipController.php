<?php

namespace App\Controllers;
use App\Models\SalarySlipModel;
use CodeIgniter\Controller;
use Dompdf\Dompdf;

class SalarySlipController extends BaseController
{
    protected $salarySlipModel;

    public function __construct()
    {
        $this->salarySlipModel = new SalarySlipModel();
    }

    // List all salary slips
    public function index()
    {
        $data['slips'] = $this->salarySlipModel->orderBy('id', 'DESC')->findAll();
        return view('salary_slips/index', $data);
    }

    // View single salary slip
    public function view($id)
    {
        $slip = $this->salarySlipModel->find($id);

        if(!$slip) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Salary slip not found');
        }

        $data['slip'] = $slip;
        return view('salary_slips/view', $data);
    }

    // Download salary slip as PDF
    public function download($id)
    {
        $slip = $this->salarySlipModel->find($id);

        if(!$slip) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Salary slip not found');
        }

        $dompdf = new Dompdf();
        $html = view('salary_slips/pdf', ['slip' => $slip]);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Stream PDF to browser
        return $dompdf->stream("Salary_Slip_{$slip['employee_name']}.pdf", ["Attachment" => true]);
    }
}
