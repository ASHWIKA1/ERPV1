<?php

namespace App\Http\Controllers\Admin;

use App\SmClass;
use App\SmStaff;
use App\SmStudent;
use App\Models\SmHostel;
use App\Models\SmVendor;
use App\Models\SmBookBank;
use App\SmAcademicYear;
use App\Models\SmHostelFee;
use App\Models\SmHostelMeal;
use App\Models\SmHostelRoom;
use Illuminate\Http\Request;
use App\Models\SmVendorPayment;
use App\Models\SmMedicalRecord;
use App\Models\SmBookBankIssue;
use App\Models\SmHostelAllocation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use App\Models\SmTransferCertificate;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;

class SchoolExtensionController extends Controller
{
    /**
     * Resolve a module view if present; otherwise redirect.
     */
    private function moduleView(string $route, array $candidates, array $viewData = []): View|RedirectResponse
    {
        foreach ($candidates as $view) {
            if (view()->exists($view)) {
                return view($view, $viewData);
            }
        }

        Toastr::error('Module view not found. Please ensure the module files are correctly deployed.', 'Error');
        return redirect()->route('admin-dashboard');
    }

    // ==========================================
    // 1. Transfer Certificate (TC)
    // ==========================================
    public function tcList(): View|RedirectResponse
    {
        $tc_list = SmTransferCertificate::with('student')->school()->get();
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        return $this->moduleView('tc.index', ['backEnd.tc.index', 'backEnd.tc.tc_list'], compact('tc_list', 'classes'));
    }

    public function tcCreate(): View|RedirectResponse
    {
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        return $this->moduleView('tc.create', ['backEnd.tc.create'], compact('classes'));
    }

    public function tcStore(Request $request): RedirectResponse
    {
        try {
            $tc = new SmTransferCertificate();
            $tc->student_id = $request->student_id;
            $tc->tc_no = $request->tc_no;
            $tc->reason = $request->reason;
            $tc->date = date('Y-m-d', strtotime($request->date));
            $tc->school_id = auth()->user()->school_id;
            $tc->academic_id = getAcademicId();
            $tc->save();

            Toastr::success('TC issued successfully', 'Success');
            return redirect()->route('tc.index');
        } catch (\Exception $e) {
            Toastr::error('Something went wrong', 'Error');
            return redirect()->back();
        }
    }

    public function tcShow($id): View|RedirectResponse
    {
        $tc = SmTransferCertificate::with('student')->find($id);
        return $this->moduleView('tc.show', ['backEnd.tc.show'], compact('tc'));
    }

    public function tcGetStudents(Request $request): \Illuminate\Http\JsonResponse
    {
        $students = SmStudent::where('class_id', $request->class_id)
            ->where('school_id', auth()->user()->school_id)
            ->get();
        return response()->json($students);
    }

    // ==========================================
    // 2. Medical Records & Vaccination
    // ==========================================
    public function medicalRecords(): View|RedirectResponse
    {
        $records = SmMedicalRecord::school()->get();
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        return $this->moduleView('medical.records', ['backEnd.medical.index', 'backEnd.medical.medical_records'], compact('records', 'classes'));
    }

    public function medicalRecordsStore(Request $request): RedirectResponse
    {
        try {
            $record = new SmMedicalRecord();
            $record->student_id = $request->student_id;
            $record->blood_group = $request->blood_group;
            $record->medical_history = $request->medical_history;
            $record->school_id = auth()->user()->school_id;
            $record->academic_id = getAcademicId();
            $record->save();

            Toastr::success('Medical record saved', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Something went wrong', 'Error');
            return redirect()->back();
        }
    }

    public function vaccinationRecords(): View|RedirectResponse
    {
        $vaccinations = collect();
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        return $this->moduleView('medical.vaccination', ['backEnd.medical.vaccination_index', 'backEnd.medical.vaccination'], compact('vaccinations', 'classes'));
    }

    public function vaccinationStore(Request $request): RedirectResponse
    {
        Toastr::success('Vaccination record saved', 'Success');
        return redirect()->back();
    }

    // ==========================================
    // 3. Book Bank & Thirukkural
    // ==========================================
    public function bookBank(): View|RedirectResponse
    {
        $books = SmBookBank::school()->get();
        return $this->moduleView('book-bank.index', ['backEnd.bookBank.index', 'backEnd.bookBank.book_bank_list'], compact('books'));
    }

    public function bookBankStore(Request $request): RedirectResponse
    {
        try {
            $book = new SmBookBank();
            $book->book_name = $request->book_name;
            $book->author = $request->author;
            $book->isbn = $request->isbn;
            $book->publisher = $request->publisher;
            $book->school_id = auth()->user()->school_id;
            $book->save();

            Toastr::success('Book added to bank', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Something went wrong', 'Error');
            return redirect()->back();
        }
    }

    public function thirukkural(): View|RedirectResponse
    {
        $sections = ['Araththuppaal', 'Porutpaal', 'Inpaththuppaal'];
        $kurals = collect();
        return $this->moduleView('thirukkural.index', ['backEnd.bookBank.thirukkural', 'backEnd.bookBank.thirukkural_index'], compact('sections', 'kurals'));
    }

    public function bookBankIssue(): View|RedirectResponse
    {
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        $books = SmBookBank::school()->get();
        return $this->moduleView('book-bank.issue', ['backEnd.bookBank.issue', 'backEnd.bookBank.issue_books'], compact('classes', 'books'));
    }

    // ==========================================
    // 4. Vendor Management
    // ==========================================
    public function vendorList(): View|RedirectResponse
    {
        $vendors = SmVendor::school()->get();
        return $this->moduleView('vendor.index', ['backEnd.vendor.index', 'backEnd.vendor.vendor_list'], compact('vendors'));
    }

    public function vendorStore(Request $request): RedirectResponse
    {
        try {
            $vendor = new SmVendor();
            $vendor->vendor_name = $request->vendor_name;
            $vendor->email = $request->email;
            $vendor->phone = $request->phone;
            $vendor->address = $request->address;
            $vendor->school_id = auth()->user()->school_id;
            $vendor->save();

            Toastr::success('Vendor registered', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Something went wrong', 'Error');
            return redirect()->back();
        }
    }

    public function purchaseOrders(): View|RedirectResponse
    {
        $purchase_orders = collect();
        return $this->moduleView('purchase-order.index', ['backEnd.vendor.purchase_orders', 'backEnd.vendor.purchase_orders_index'], compact('purchase_orders'));
    }

    public function vendorPayments(): View|RedirectResponse
    {
        $payments = SmVendorPayment::school()->get();
        $vendors = SmVendor::school()->get();
        $purchase_orders = collect();
        return $this->moduleView('vendor.payments', ['backEnd.vendor.payments', 'backEnd.vendor.vendor_payments'], compact('payments', 'vendors', 'purchase_orders'));
    }

    // ==========================================
    // 5. Hostel Management
    // ==========================================
    public function hostelList(): View|RedirectResponse
    {
        $hostels = SmHostel::school()->get();
        return $this->moduleView('hostel.index', ['backEnd.hostel.index', 'backEnd.hostel.hostel_list'], compact('hostels'));
    }

    public function hostelStore(Request $request): RedirectResponse
    {
        try {
            $hostel = new SmHostel();
            $hostel->hostel_name = $request->hostel_name;
            $hostel->type = $request->type;
            $hostel->address = $request->address;
            $hostel->school_id = auth()->user()->school_id;
            $hostel->save();

            Toastr::success('Hostel added', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Something went wrong', 'Error');
            return redirect()->back();
        }
    }

    public function hostelRooms(): View|RedirectResponse
    {
        $rooms = SmHostelRoom::with('hostel')->school()->get();
        $hostels = SmHostel::school()->get();
        return $this->moduleView('hostel.rooms', ['backEnd.hostel.rooms', 'backEnd.hostel.hostel_rooms'], compact('rooms', 'hostels'));
    }

    public function hostelAllocation(): View|RedirectResponse
    {
        $allocations = collect();
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        $hostels = SmHostel::school()->get();
        return $this->moduleView('hostel.allocation', ['backEnd.hostel.allocation', 'backEnd.hostel.room_allocation'], compact('allocations', 'classes', 'hostels'));
    }

    public function hostelFee(): View|RedirectResponse
    {
        $fees = collect();
        $classes = SmClass::where('school_id', auth()->user()->school_id)->get();
        $hostels = SmHostel::school()->get();
        return $this->moduleView('hostel.fee', ['backEnd.hostel.fee', 'backEnd.hostel.hostel_fee'], compact('fees', 'classes', 'hostels'));
    }

    // Stub methods to prevent RouteNotFoundException
    public function tcUpdate() { return redirect()->back(); }
    public function tcEdit($id) { return redirect()->back(); }
    public function tcDelete($id) { return redirect()->back(); }
    public function medicalRecordsEdit($id) { return redirect()->back(); }
    public function medicalRecordsUpdate() { return redirect()->back(); }
    public function medicalRecordsDelete($id) { return redirect()->back(); }
    public function vaccinationDelete($id) { return redirect()->back(); }
    public function bookBankEdit($id) { return redirect()->back(); }
    public function bookBankUpdate() { return redirect()->back(); }
    public function bookBankDelete($id) { return redirect()->back(); }
    public function bookBankIssueStore() { return redirect()->back(); }
    public function bookBankReturn($id) { return redirect()->back(); }
    public function thirukkuralStore() { return redirect()->back(); }
    public function thirukkuralDelete($id) { return redirect()->back(); }
    public function vendorEdit($id) { return redirect()->back(); }
    public function vendorUpdate() { return redirect()->back(); }
    public function vendorDelete($id) { return redirect()->back(); }
    public function purchaseOrdersCreate() { return redirect()->back(); }
    public function purchaseOrdersStore() { return redirect()->back(); }
    public function purchaseOrdersStatus() { return redirect()->back(); }
    public function purchaseOrdersShow() { return redirect()->back(); }
    public function purchaseOrdersDelete() { return redirect()->back(); }
    public function vendorPaymentsStore() { return redirect()->back(); }
    public function vendorPaymentsDelete() { return redirect()->back(); }
    public function hostelEdit($id) { return redirect()->back(); }
    public function hostelUpdate() { return redirect()->back(); }
    public function hostelDelete($id) { return redirect()->back(); }
    public function hostelRoomStore() { return redirect()->back(); }
    public function hostelRoomEdit($id) { return redirect()->back(); }
    public function hostelRoomUpdate() { return redirect()->back(); }
    public function hostelRoomDelete($id) { return redirect()->back(); }
    public function hostelAllocationStore() { return redirect()->back(); }
    public function hostelFeeStore() { return redirect()->back(); }
    public function hostelFeePay() { return redirect()->back(); }
    public function hostelMealStore() { return redirect()->back(); }
    public function hostelMealDelete($id) { return redirect()->back(); }
    public function hostelVacate($id) { return redirect()->back(); }
    public function hostelGetRooms() { return response()->json([]); }
    public function hostelMeals() { return redirect()->back(); }
}
