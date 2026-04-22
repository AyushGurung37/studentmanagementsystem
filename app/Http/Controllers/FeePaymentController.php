<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeStructure;
use App\Models\FeePayment;
use App\Models\StudentDetails;
use Xentixar\EsewaSdk\Esewa;

class FeePaymentController extends Controller
{
        public function pay(Request $request)
    {
        $student = auth()->user()->studentDetails;

        $feeStructure = FeeStructure::findOrFail($request->fee_structure_id);

        // Calculate already paid amount
        $paid = FeePayment::where('student_id', $student->id)
            ->where('fee_structure_id', $feeStructure->id)
            ->sum('paid_amount');

        $dueAmount = $feeStructure->amount - $paid;

        if ($dueAmount <= 0) {
            return back()->with('error', 'No pending dues');
        }

        $transaction_uuid = strtoupper(bin2hex(random_bytes(10)));

        session([
            'fee_structure_id' => $feeStructure->id,
            'student_id' => $student->id,
            'amount' => $dueAmount,
            'transaction_code' => $transaction_uuid,
        ]);

        $esewa = new Esewa();

        $esewa->config(
            route('fee.esewa.check'),
            route('fee.esewa.check'),
            $dueAmount,
            $transaction_uuid
        );

        $esewa->init();
    }

        public function check(Request $request)
    {
        $esewa = new Esewa();
        $data = $esewa->decode();

        if ($data && $data["status"] === 'COMPLETE') {

            $studentId = session('student_id');
            $feeStructureId = session('fee_structure_id');
            $amount = session('amount');
            $transactionCode = $data['transaction_code'];

            // Save payment
            FeePayment::create([
                'student_id' => $studentId,
                'fee_structure_id' => $feeStructureId,
                'paid_amount' => $amount,
                'payment_date' => now(),
                'payment_method' => 'esewa',
                'transaction_code' => $transactionCode,
            ]);

            return view('payment.success', compact('amount', 'transactionCode'));
        }

        return redirect()->route('payment.failed')->with('error_message', 'Payment failed');
    }
}
