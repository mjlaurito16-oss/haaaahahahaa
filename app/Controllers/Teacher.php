<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\LogModel;
use App\Models\TeacherModel;

class Teacher extends Controller
{
    public function index(){
        return view('teacher/index');
    }

    public function save(){
        $name = $this->request->getPost('name');
        $model = new TeacherModel();
        $logModel = new LogModel();
        
        $data = [
            'name'       => $name,
            'bday'       => $this->request->getPost('bday'),
            'address'    => $this->request->getPost('address')
        ];

        if ($model->insert($data)) {
            $logModel->addLog('New Teacher added: ' . $name, 'ADD');
            return $this->response->setJSON(['status' => 'success']);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to save teacher']);
    }

    public function update(){
        $model = new TeacherModel();
        $logModel = new LogModel();
        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');

        $data = [
            'name'       => $name,
            'bday'       => $this->request->getPost('bday'),
            'address'    => $this->request->getPost('address')
        ];

        if ($model->update($id, $data)) {
            $logModel->addLog('Teacher updated: ' . $name, 'UPDATED');
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false]);
    }

    public function edit($id){
        $model = new TeacherModel();
        $data = $model->find($id);
        return $data ? $this->response->setJSON(['data' => $data]) : $this->response->setStatusCode(404);
    }

    public function delete($id){
        $model = new TeacherModel();
        $logModel = new LogModel();
        if ($model->delete($id)) {
            $logModel->addLog('Deleted teacher ID: '.$id, 'DELETED');
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false]);
    }

    public function fetchRecords()
    {
        $request = service('request');
        $model = new TeacherModel();
        $start = $request->getPost('start') ?? 0;
        $length = $request->getPost('length') ?? 10;
        $searchValue = $request->getPost('search')['value'] ?? '';
        
        $totalRecords = $model->countAll();
        $result = $model->getRecords($start, $length, $searchValue);
        
        $data = [];
        $counter = $start + 1;
        foreach ($result['data'] as $row) {
            $row['row_number'] = $counter++;
            $data[] = $row;
        }

        return $this->response->setJSON([
            'draw' => intval($request->getPost('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $result['filtered'],
            'data' => $data,
        ]);
    }
}