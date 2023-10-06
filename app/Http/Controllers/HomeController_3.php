<?php

namespace App\Http\Controllers;

use App\AllUser;
use App\order;
use App\Payment;
use App\Price_categaroy;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Library\SslCommerz\SslCommerzNotification;

class HomeController_3 extends Controller
{
    public function guest_customer_order($id)
    {
        $package = Price_categaroy::find($id);
        return view('new_frontend.guest_user_registration',compact('package'));
    }

    public function guest_customer_order_with_package_id(Request $request,$id)
    {

            $request->validate([
                    'name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'string', 'email', 'max:255',],
                    'password' => ['required', 'string', 'min:4', 'confirmed'],
                    'phone' => ['required','unique:users'],
                    'car_model' => 'required',
                    'par_add' => 'required',
             ]);

             if($request->pay_method == "cash")
             {
                $package = Price_categaroy::find($id);
                $for_user_table = new User();
                $for_user_table->name = $request->name;
                $for_user_table->email = $request->email;
                $for_user_table->phone = $request->phone;
                $for_user_table->password = Hash::make($request->password);
                $for_user_table->role = 2;
                $for_user_table->type = 'user';
                $for_user_table->save();


                $user = new AllUser();
                $user->name = $request->name;
                $user->phone = $request->phone;
                $user->user_id = $for_user_table->id;
                $user->alter_phone = $request->alter_phone;
                $user->email = $request->email;
                $user->par_add = $request->par_add;
                $user->user_type = 1;
                $user->order_status = 1;

                $user->car_number = $request->car_number;
                $user->car_model = $request->car_model;
                $user->monthly_bill = $request->monthly_charge;
                $user->next_payment_date = '-';
                $user->save();

                $payments = new Payment();
                $payments->name = $user->name;
                $payments->user_id = $user->user_id;
                $payments->email = $user->email;
                $payments->phone = $user->phone;
                $payments->amount = $package->monthly_charge + $package->device_price;
                $payments->status = 'Processing';
                $payments->address = $user->par_add;
                $payments->transaction_id = uniqid();
                $payments->currency = 'BDT';
                $payments->save();

                $order = new order();
                $order->user_id = $for_user_table->id;
                $order->order_status = 0;
                $order->payment_status = 'completed';
                $order->package_id = $id;
                $order->transaction_id  =$payments->id;
                $order->save();


                Toastr::success('New Order created Successfully','Success');
                return redirect()->route('user_login');
             }
             else
             {
                $package = Price_categaroy::find($id);
                $total_amount = $package->device_price + $package->monthly_charge;

                $for_user_table = new User();
                $for_user_table->name = $request->name;
                $for_user_table->email = $request->email;
                $for_user_table->phone = $request->phone;
                $for_user_table->password = Hash::make($request->password);
                $for_user_table->role = 2;
                $for_user_table->type = 'user';
                $for_user_table->save();


                $user = new AllUser();
                $user->name = $request->name;
                $user->phone = $request->phone;
                $user->user_id = $for_user_table->id;
                $user->alter_phone = $request->alter_phone;
                $user->email = $request->email;
                $user->par_add = $request->par_add;
                $user->user_type = 2;

                $user->car_number = $request->car_number;
                $user->car_model = $request->car_model;
                $user->installation_date = $request->installation_date;
                $user->due_date = $request->due_date;
                $user->monthly_bill = $request->monthly_bill;
                $user->total_due = $request->total_due;
                $user->next_payment_date = '-';
                $user->total_paied = $request->total_paied;
                $user->save();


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
                        'user_id' => $for_user_table->id,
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
                        $order->user_id = $for_user_table->id;
                        $order->transaction_id = $transaction_id->id;
                        $order->package_id = $id;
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

    public function guest_user_registration(Request $request)
    {
              $validator =   $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255',],
                'password' => ['required', 'string', 'min:4', 'confirmed'],
                'phone' => ['required','unique:users'],
                'car_model' => 'required',
                'par_add' => 'required',
         ]);


        $for_user_table = new User();
        $for_user_table->name = $request->name;
        $for_user_table->email = $request->email;
        $for_user_table->phone = $request->phone;
        $for_user_table->password = Hash::make($request->password);
        $for_user_table->role = 2;
        $for_user_table->type = 'user';
        $for_user_table->save();


        $user = new AllUser();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->user_id = $for_user_table->id;
        $user->alter_phone = $request->alter_phone;
        $user->email = $request->email;
        $user->par_add = $request->par_add;
        $user->user_type = 2;

        $user->car_number = $request->car_number;
        $user->car_model = $request->car_model;
        $user->installation_date = $request->installation_date;
        $user->due_date = $request->due_date;
        $user->monthly_bill = $request->monthly_bill;
        $user->total_due = $request->total_due;
        $user->next_payment_date = '-';
        $user->total_paied = $request->total_paied;
        $user->save();

        Toastr::success('You have Successfully registered ','Registration Successfull');
         return redirect()->route('user_login')->with('message','You have Successfully registered');


    }
}
