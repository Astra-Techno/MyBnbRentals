<?php

namespace App\Http\Controllers\Traveller;

use Auth;
use Session;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\BookingInformation;
use App\Models\Insurance;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use net\authorize\api\contract\v1 as AnetAPI;
use App\Http\Requests\Owner\CardDetailsRequest;
use App\Models\BookingPaymentTransactionHistory;
use net\authorize\api\constants\ANetEnvironment;
use App\Models\TravelerPaymentTransactionHistory;
use net\authorize\api\controller as AnetController;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard() {
        return view('traveller.dashboard');
    }

    public function chat(){
        return view('traveller.chat');
    }

    public function booking () {
        return view('traveller.booking');
    }

    public function bookingDetails($id) {
        $bookingDetails = BookingInformation::where('id',base64_decode($id))->first();
        return view('traveller.booking-details',compact('bookingDetails'));
    }

    public function payRemainingBalance($id) {
        $totalAmount = BookingInformation::where('id',base64_decode($id))->first()->dues_amount;
        return view('traveller.pay-remaining-balance',compact('totalAmount'));
    }


    public function makeReminingPayment(CardDetailsRequest $request) {
        
        $bookingInformation =  BookingInformation::where('id',base64_decode($request->input('id')))->first();
        $totalAmount =  BookingInformation::where('id',base64_decode($request->input('id')))->first()->dues_amount;
        $Insurance="";
        if($bookingInformation!==null){
            $InsuranceData=Insurance::where('booking_info_id',$bookingInformation->id)->first();
           $Insurance= $this->insurance($request->all(),$bookingInformation,$InsuranceData);
        }
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('MERCHANT_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('MERCHANT_TRANSACTION_KEY'));
        $refId = 'ref' . time();
        $cardNumber = preg_replace('/\s+/', '', $request->input('card_number'));
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($cardNumber);
        $creditCard->setExpirationDate($request->input('expiry_year') . "-" .$request->input('expiry_month'));
        $creditCard->setCardCode($request->input('cvv_pin'));
        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);
        // Create a TransactionRequestType object and add the previous objects to it
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($totalAmount);
        $transactionRequestType->setPayment($paymentOne);
        $requests = new AnetAPI\CreateTransactionRequest();
        $requests->setMerchantAuthentication($merchantAuthentication);
        $requests->setRefId($refId);
        $requests->setTransactionRequest($transactionRequestType);
        $controller = new AnetController\CreateTransactionController($requests);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::PRODUCTION);
        if($response !=null):
            
            if($response->getMessages()->getResultCode() == "Ok"):
                $tresponse = $response->getTransactionResponse();
                if ($tresponse != null && $tresponse->getMessages() != null) {
                    $message_text = $tresponse->getMessages()[0]->getDescription().", Transaction ID: " .$tresponse->getTransId() ;
                    $msg_type = "success_msg";    
                    $redirectUrl = route('traveller.booking');
                    BookingPaymentTransactionHistory::create([
                        'booking_information_id'=>$bookingInformation->id,
                        'pay_amount'=>$totalAmount,
                        'insurance_amount'=>$Insurance*2,
                        'transaction_id'=>$tresponse->getTransId(),
                        'payment_response'=>json_encode($tresponse),
                        'status'=>'success'
                    ]);
                    BookingInformation::where('id',$bookingInformation->id)->update([
                        'dues_amount'=>$bookingInformation->dues_amount-$totalAmount,
                        'insurance_amount'=>$Insurance*2,
                    ]);
                } else {
                    BookingPaymentTransactionHistory::create([
                        'booking_information_id'=>$bookingInformation->id,
                        'pay_amount'=>$totalAmount,
                        'transaction_id'=>$tresponse->getTransId(),
                        'payment_response'=>json_encode($tresponse),
                        'status'=>'failed'
                    ]);
                    $message_text = 'There were some issue with the payment. Please try again later.';
                    $msg_type = "error_msg";                                    

                    if ($tresponse->getErrors() != null) {
                        $message_text = $tresponse->getErrors()[0]->getErrorText();
                        $msg_type = "error_msg";                                    
                    }
                }
                // Or, print errors if the API request wasn't successful
            else:
                $message_text = 'There were some issue with the payment. Please try again later.';
                $msg_type = "error_msg";                                    
                $tresponse = $response->getTransactionResponse();
                BookingPaymentTransactionHistory::create([
                    'booking_information_id'=>$bookingInformation->id,
                    'pay_amount'=>$totalAmount,
                    'transaction_id'=>$tresponse->getTransId(),
                    'payment_response'=>json_encode($tresponse),
                    'status'=>'failed'
                ]);
                if ($tresponse != null && $tresponse->getErrors() != null) {
                    $message_text = $tresponse->getErrors()[0]->getErrorText();
                    $msg_type = "error_msg";                    
                } else {
                    $message_text = $response->getMessages()->getMessage()[0]->getText();
                    $msg_type = "error_msg";
                }  
            endif;
        else:
            $message_text = "No response returned";
            $msg_type = "error_msg";
        endif;
        return response()->json([
            'msg_type'=>$msg_type,
            'url'=>$redirectUrl??"",
            'msg'=>$message_text,
        ]);
    }


    public function bookingTransactionHistories(Request $request) {
        if($request->ajax()):
            $paymentTransaction = BookingPaymentTransactionHistory::when(auth()->user()->roles()->first()->name=='Traveller',function($traveller){
                $traveller->whereHas('bookingInformation',function($bookingInformation){
                    $bookingInformation->where('user_id',auth()->user()->id);
                });
            })->when(auth()->user()->roles()->first()->name=='Owner',function($owner){
                $owner->whereHas('property',function($property){
                    $property->where('user_id',auth()->user()->id);
                });
            })->where('status','success')->get();
            return DataTables::of($paymentTransaction)
            ->addIndexColumn()
            ->editColumn('created_at',function($row){
                return date('M dS Y',strtotime($row->created_at));
            })
            ->rawColumns(['paid_amount','action'])
            ->make(true);
        endif;
        return view('traveller.transaction-histories');
    }
    public function switchToHost() {
        auth()->user()->roles()->sync(['2']);
        return redirect()->route('owner.dashboard');
    }
     public function editProfile(){
        return view('traveller.edit-profile');
    }
    public function updateProfile(Request $request){
         $rules = ['firstName' => 'required'];
        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()){
           return redirect()->back()->with('error','Name is required');
        }
        if(($request->has('oldPassword')) && $request->input('oldPassword') !=null):
            if (!Hash::check($request->input('oldPassword'), auth()->user()->password)) { 
                $request->session()->flash('error', 'Your Old Password does not match');
                return redirect()->back();
             }
        endif;
        $path = storage_path('app/public/profile_image');
        if($request->hasFile('file')):
            $profileImage = time().uniqid().'.'.$request->file('file')->getClientOriginalExtension();
           $request->file('file')->move($path,$profileImage);

        endif;
        $user = User::find(Auth()->user()->id)->update([
            'name'=>$request->input('firstName'),
            'email'=>$request->input('email'),
            'phone'=>$request->input('phone'),
            'type'=>'Traveller',
            'image'=> $profileImage??auth()->user()->image,
            'password'=>$request->input('newPassword')!=null?Hash::make($request->input('newPassword')):auth()->user()->password,
            'show_password'=>$request->input('newPassword')!=null?$request->input('newPassword'):auth()->user()->show_password,
        ]);
        if($user):
            return redirect()->back()->with('success','Your Profile Updated Successfully');
        else:
            return redirect()->back()->with('error','Your Profile Not Updated. Please try again');
        endif;
    }
    
    public function insurance($data,$bookingInformation,$InsuranceData){
        $check_in=date('Y-m-d',strtotime($bookingInformation->check_in));
        $check_out=date('Y-m-d',strtotime($bookingInformation->check_out));
        $total_traveller=$bookingInformation->total_guest+$bookingInformation->total_children;
        // $next_payment_date=$bookingInformation->next_payment_date;
        $email=auth()->user()->email;
        $Insurance_amount=2*($bookingInformation->insurance_amount);
        $insurance_code=$InsuranceData->insurance_name;
        $xmlString=json_decode($InsuranceData->details,true);
        $xmlString = "<root>{$xmlString}</root>";
            // Attempt to load the XML string
            $xml = simplexml_load_string($xmlString);         
            $policyNumber = (string) $xml->response->purchaseresponse->policynumber;
        $total_Amount=2*($bookingInformation->total_amount);
        $url=env('Insurance_staging');
        $data='xmlrequeststring=<?xml version="1.0" encoding="UTF-8"?>
         <purchaserequest>
            <actioncode>MODIFY</actioncode>
            <policynumber>'.$policyNumber.'</policynumber>
            <aff>MYBNBREN</aff>
            <producer>MYBNBREN</producer>
            <productclass>'.$insurance_code.'</productclass>
            <bookingreservno>'.$bookingInformation->id.'</bookingreservno>
            <numinsured>'.$total_traveller.'</numinsured>
            <departdate>'.$check_in.'</departdate>
            <returndate>'.$check_out.'</returndate>
            <tripcost>'.$total_Amount.'</tripcost>
           <travelers>
             <traveler>
                <travelerfirstname>'.$data['traveler_first_name'].'</travelerfirstname>
                <travelerlastname>'.$data['traveler_last_name'].'</travelerlastname>
              </traveler>
          </travelers>
        <emailaddress>'.$email.'</emailaddress>
          <address1>'.$data['traveler_address'].'</address1>
          <city>'.$data['traveler_city'].'</city>
         <state>'.$data['traveler_state'].'</state>
         <zipcode>'.$data['traveler_zip_code'].'</zipcode>
         <telephonehome>'.$data['traveler_phone_number'].'</telephonehome>
         <printpolconfltr>3</printpolconfltr>
         <price>'.$Insurance_amount.'</price>
         <paymentmethod>AR</paymentmethod>
         </purchaserequest>';
      $headers = array(
      'Content-Type: application/x-www-form-urlencoded',
       'Cookie:AWSALB=gqPegw9yrH9oojS1rX5hJE7r6pwlx3zS0um51ymtzDZFF646iGYJUo120DEaKBQgbC1ekWye1yAI9LR47WnqrMm0iTK6RAkpvQy2zXOhExJcp+AogiQQRz7q6nMi; AWSALBCORS=gqPegw9yrH9oojS1rX5hJE7r6pwlx3zS0um51ymtzDZFF646iGYJUo120DEaKBQgbC1ekWye1yAI9LR47WnqrMm0iTK6RAkpvQy2zXOhExJcp+AogiQQRz7q6nMi; JSESSIONID=lZEoDX76GSeI9UBauqHy9JYf'
       );
   
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($ch);
    //    $policyNumber = (string) $xml->policynumber; 
         if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
            $data=curl_error($ch);
            dd($data);
           } else {
          
           $data= Insurance::where('booking_info_id',$bookingInformation->id)->update([
                'insurance_name'=>$insurance_code,
                'property_id'=>$bookingInformation->property_id,
                'booking_info_id'=>$bookingInformation->id,
                'payment_date'=>Carbon::now(),
                'start_date'=> $check_in,
                'end_date'=> $check_out,
                'check_in'=> $check_in,
                'check_out'=>$check_out,
                 'status'=>'update',
                'details'=>json_encode($response),
            ]);
             return $Insurance_amount;
            }
        
        curl_close($ch);
    }
}
