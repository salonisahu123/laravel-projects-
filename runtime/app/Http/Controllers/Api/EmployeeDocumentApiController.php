<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\EmployeeDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;

class EmployeeDocumentApiController extends Controller
{
    public function index($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = \App\Models\Employee::resolveForApi($id, request('business_id'), 'user_id');
        $scopedEmpId = $employee ? $employee->id : $id;

        $documents = EmployeeDocument::with('documentType')
            ->where(function($q) use ($employee, $scopedEmpId) {
                $q->where('employee_id', $scopedEmpId);
                if ($employee) {
                    $q->orWhere('employee_id', $employee->user_id);
                }
            })
            ->where('is_hidden', false)
            ->latest()
            ->get();

        $mappedDocuments = $documents->map(function($d) {
            $typeName = $d->documentType ? $d->documentType->name : ($d->document_name ?? $d->document_type ?? 'Document');
            return [
                'id' => $d->id,
                'document_type' => $typeName,
                'document_type_id' => $d->document_type_id,
                'file_url' => asset($d->document_file ?? $d->file),
                'verification_status' => $d->status ?? $d->verification_status ?? 'Pending'
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Employee documents fetched successfully',
            'data' => $mappedDocuments
        ]);
    }
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required_without:employee_id',
            'employee_id' => 'required_without:user_id',
            'document_type_id' => 'required_without_all:document_type,document_name|exists:document_types,id',
            'document_type' => 'required_without_all:document_type_id,document_name|string|max:100',
            'document_name' => 'required_without_all:document_type_id,document_type|string|max:100',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx,txt|max:10240',
            'description' => 'nullable|string',
            'is_hidden' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = $request->user_id ?? $request->employee_id;
        $employee = \App\Models\Employee::resolveForApi($userId, $request->business_id, 'user_id');
        $scopedEmpId = $employee ? $employee->id : $userId;

        $docType = $request->document_type ?? $request->document_name ?? 'Uploaded Document';

        $uploadedFile = $request->file('file');

        $filename = time().'_'.$uploadedFile->getClientOriginalName();

        $uploadedFile->move(public_path('assets/employee_documents'), $filename);

        $document = EmployeeDocument::create([
            'employee_id' => $scopedEmpId,
            'document_type_id' => $request->document_type_id,
            'document_name' => $docType,
            'document_file' => 'assets/employee_documents/'.$filename,
            'file' => 'assets/employee_documents/'.$filename,
            'description' => $request->description,
            'is_hidden' => $request->is_hidden ?? false,
        ]);

    return response()->json([
        'status' => true,
        'message' => 'Document uploaded successfully',
        'data' => [
            'id' => $document->id,
            'document_type_id' => $document->document_type_id,
            'document_type' => $document->documentType ? $document->documentType->name : $document->document_name,
            'file_url' => asset($document->document_file),
            'verification_status' => 'Pending'
        ]
    ]);
    }

    public function documentTypes($business_id)
    {
        $documentTypes = DocumentType::where('business_id', $business_id)
            ->orWhere('is_default', 1)
            ->select('id', 'name', 'is_default')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Document types fetched successfully',
            'data' => $documentTypes
        ]);
    }
}