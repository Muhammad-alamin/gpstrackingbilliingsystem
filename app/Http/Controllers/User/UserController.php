<?php

namespace App\Http\Controllers\User;

use App\AllUser;
use App\Assign_technician_device;
use App\Complain;
use App\order;
use App\Payment;
use App\User;
use App\user_logins;
use App\payment_history;
use App\Price_categaroy;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Library\SslCommerz\SslCommerzNotification;

class UserController extends Controller
{
    public function user_dashboard()
{
        $user = User::find(Auth::user()->id);
        $sessionid = Session::getId();

        if($user->login_status==0){
        $user->login_status = 1;
        $user->login_session = $sessionid;
        $user->update();

        $newlogin = new user_logins();
        $newlogin->user_id = Auth::user()->id;
        $newlogin->user_ip = request()->ip();
        $newlogin->login_session = $sessionid;
        $newlogin->save();

        return redirect()->to('https://www.technotrack.com.bd/user/first_time_login');

        }else{

            if($user->login_session !== $sessionid){

                $newlogin = new user_logins();
                $newlogin->user_id = Auth::user()->id;
                $newlogin->user_ip = request()->ip();
                $newlogin->login_session = $sessionid;
                $newlogin->save();

                $user->login_session = $sessionid;
                $user->update();
            }
        }

            $package_order = order::where('user_id',Auth::id())->latest()->get();
            $user_id = Auth::id();
            $user_info = AllUser::where('user_id',$user_id)->first();
            $payment = payment_history::where('user_id',$user_info->id)->orderBy('id','desc')->get();
            $orders = Assign_technician_device::where('user_id',$user_info->id)->orderBy('id','desc')->get();
            return view('frontend.user_dashboard',compact('user_info','payment','orders','package_order'));
    }

    public function first_time_login()
    {
        return view('frontend.first_time_login');
    }
    public function changePassword(Request $request){

        if (!(Hash::check($request->get('current-password'), Auth::user()->password))) {
            // The passwords matches
            Toastr::error('Your current password does not matches with the password you provided. Please try again.');
            return redirect()->back();
        }

        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            //Current password and new password are same
            Toastr::error('New Password cannot be same as your current password. Please choose a different password.');
            return redirect()->back();
        }

        $validatedData = $request->validate([
            'current-password' => 'required',
            'new-password' => 'required|string|min:6|confirmed',
        ]);

        //Change Password
        $user = Auth::user();
        $user->password = bcrypt($request->get('new-password'));
        $user->save();

        Toastr::success('Password changed successfully !','success');
        return redirect()->back()->with("success","Password changed successfully !");

    }

    public function payment($id)
    {
        $package = Price_categaroy::find($id);
        $user = Auth::user();
        return view('new_frontend.payment',compact('user','package'));
    }


    public function post_complain(Request $request,$id)
    {
        $complain = new Complain();
        $complain->user_id = $id;
        $complain->description = $request->Complain_description;
        $complain->save();

        Toastr::success('Your Complain Placed Successfully','success');
        return redirect()->back();
    }


    public function cash_on_delevery(Request $request)
    {
        // return $request;
        if($request->pay_method == "cash")
        {
            $package = Price_categaroy::find($request->package_id);

            $all_user = AllUser::where('user_id',$request->user_id)->first();
            $all_user->order_status = 1;
            $all_user->alter_phone = $request->alter_phone;
            $all_user->installation_date = $request->installation_date;
            $all_user->update();


            $payments = new Payment();
            $payments->name = $all_user->name;
            $payments->user_id = $all_user->user_id;
            $payments->email = $all_user->email;
            $payments->phone = $all_user->phone;
            $payments->amount = $package->monthly_charge + $package->device_price;
            $payments->status = 'Processing';
            $payments->address = $all_user->par_add;
            $payments->transaction_id = uniqid();
            $payments->currency = 'BDT';
            $payments->save();



            $order = new order();
            $order->user_id = $all_user->user_id;
            $order->order_status = 0;
            $order->payment_status = 'cash_on_delivery';
            $order->package_id = $request->package_id;
            $order->transaction_id  =$payments->id;
            $order->save();


            Toastr::success('New Order Placed Successfully','Success');
            return redirect()->route('user.user_dashboard');

        }
        else
        {
                $package = Price_categaroy::find($request->package_id);
                $total_amount = $package->device_price + $package->monthly_charge;

                $all_user = AllUser::where('user_id',$request->user_id)->first();
                $all_user->order_status = 2;
                $all_user->alter_phone = $request->alter_phone;
                $all_user->installation_date = $request->installation_date;
                $all_user->update();

                // $for_user_table = new User();
                // $for_user_table->name = $request->name;
                // $for_user_table->email = $request->email;
                // $for_user_table->phone = $request->phone;
                // $for_user_table->password = Hash::make($request->password);
                // $for_user_table->role = 2;
                // $for_user_table->type = 'user';
                // $for_user_table->save();


                // $user = new AllUser();
                // $user->name = $request->name;
                // $user->phone = $request->phone;
                // $user->user_id = auth()->user()->id;
                // $user->alter_phone = $request->alter_phone;
                // $user->email = $request->email;
                // $user->par_add = $request->par_add;
                // $user->user_type = 2;

                // $user->car_number = $request->car_number;
                // $user->car_model = $request->car_model;
                // $user->installation_date = $request->installation_date;
                // $user->due_date = $request->due_date;
                // $user->monthly_bill = $request->monthly_bill;
                // $user->total_due = $request->total_due;
                // $user->next_payment_date = '-';
                // $user->total_paied = $request->total_paied;
                // $user->save();


                $post_data = array();
                $post_data['total_amount'] = $total_amount; # You cant not pay less than 10
                $post_data['currency'] = "BDT";
                $post_data['tran_id'] = uniqid(); // tran_id must be unique

                # CUSTOMER INFORMATION
                $post_data['cus_name'] = $request->name;
                $post_data['cus_email'] = $request->email;
                $post_data['cus_add1'] = $request->par_add;
                $post_data['cus_add2'] = "";
                $post_data['cus_city'] = "";
                $post_data['cus_state'] = "";
                $post_data['cus_postcode'] = "";
                $post_data['cus_country'] = "Bangladesh";
                $post_data['cus_phone'] = $request->phone;
                $post_data['cus_fax'] = "";

                # SHIPMENT INFORMATION
                $post_data['ship_name'] = "Store Test";
                $post_data['ship_add1'] = "Dhaka";
                $post_data['ship_add2'] = "Dhaka";
                $post_data['ship_city'] = "Dhaka";
                $post_data['ship_state'] = "Dhaka";
                $post_data['ship_postcode'] = "1000";
                $post_data['ship_phone'] = "";
                $post_data['ship_country'] = "Bangladesh";

                $post_data['shipping_method'] = "NO";
                $post_data['product_name'] = "Computer";
                $post_data['product_category'] = "Goods";
                $post_data['product_profile'] = "physical-goods";

                # OPTIONAL PARAMETERS
                $post_data['value_a'] = "ref001";
                $post_data['value_b'] = "ref002";
                $post_data['value_c'] = "ref003";
                $post_data['value_d'] = "ref004";

                #Before  going to initiate the payment order status need to insert or update as Pending.
                $update_product = DB::table('payments')
                    ->where('transaction_id', $post_data['tran_id'])
                    ->updateOrInsert([
                        'name' => $post_data['cus_name'],
                        'user_id' => auth()->user()->id,
                        'email' => $post_data['cus_email'],
                        'phone' => $post_data['cus_phone'],
                        'amount' => $post_data['total_amount'],
                        'status' => 'Pending',
                        'address' => $post_data['cus_add1'],
                        'transaction_id' => $post_data['tran_id'],
                        'currency' => $post_data['currency']
                    ]);


                    $transaction_id = DB::table('payments')->where('transaction_id',$post_data['tran_id'])->first();


                        $order = new order();
                        $order->user_id = auth()->user()->id;
                        $order->transaction_id = $transaction_id->id;
                        $order->package_id = $request->package_id;
                        $order->payment_status = 'incomplete';
                        $order->order_status = 0;//0=pending,1=process,2=complete
        //                    $order->device_quantity = ;
                        $order->save();


                        $sslc = new SslCommerzNotification();
                        # initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
                        $payment_options = $sslc->makePayment($post_data, 'hosted');

                        if (!is_array($payment_options)) {
                            print_r($payment_options);
                            $payment_options = array();
                        }
                     }

    }



}
