@extends('new_frontend.layouts.master')
@section('title',$package->name)

@section('content')

<style>

    /* Style the table */
.shop_table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    border: 1px solid #ddd;
}

/* Style the table header row */
.shop_table thead th {
    background-color: #f2f2f2;
    border-bottom: 2px solid #333;
    padding: 10px;
    text-align: left;
}

/* Style the table data rows */
.shop_table tbody tr {
    border-bottom: 1px solid #ddd;
}

/* Style alternating rows with different background colors */
.shop_table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Style the table data cells */
.shop_table tbody td {
    padding: 10px;
    vertical-align: top;
}

/* Style the product name link */
.shop_table tbody td.product-name a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
}

/* Style the product price */
.shop_table tbody td.product-price {
    font-weight: bold;
    color: #ff6600; /* Adjust the color to your preference */
}

/* Style the quantity input */
.shop_table tbody td.product-quantity input {
    width: 30px;
    padding: 5px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 5px;
}

/* Style the total price */
.shop_table tbody td.product-subtotal {
    font-weight: bold;
    color: #ff6600; /* Adjust the color to your preference */
}

/* Add some spacing at the bottom of the table header */
.shop_table thead {
    margin-bottom: 20px;
}

/**********************************************************/


/* Style the container for radio buttons */
.payment-options {
    /* max-width: 300px; Adjust the maximum width as needed */
    margin: 0 auto;
}

/* Style the radio button labels */
.payment-option {
    display: flex;
    align-items: center;
    margin-bottom: 10px; /* Add space between the radio buttons */
    font-size: 16px;
    cursor: pointer;
    color: #333;
}

/* Style the radio buttons to be hidden */
.payment-option input[type="radio"] {
    display: none;
}

/* Style the custom radio buttons */
.radio-custom {
    width: 20px;
    height: 20px;
    border: 2px solid #007BFF; /* Adjust the border color */
    border-radius: 50%; /* Make it round */
    margin-right: 10px;
    position: relative;
}

/* Style the checked state of the custom radio buttons */
.payment-option input[type="radio"]:checked + .radio-custom::before {
    content: '';
    width: 12px;
    height: 12px;
    background-color: #007BFF; /* Adjust the fill color */
    border-radius: 50%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}


/*************************************************************/

/* Base styles for the button */
.responsive-button {
            display: inline-block;
            padding: 15px 150px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Media query for smaller screens (adjust as needed) */
        @media (max-width: 768px) {
            .responsive-button {
                font-size: 14px; /* Decrease font size for smaller screens */
                padding: 10px 50px; /* Adjust padding */
            }
        }


</style>


         <!----header end----->
         <div class="page_header_default style_one">
            <div class="parallax_cover">
               <div class="simpleParallax"><img src="{{ asset('assets/new_frontend/assets/images/banner.webp') }}" alt="bg_image" class="cover-parallax"></div>
            </div>
            <div class="page_header_content">
               <div class="auto-container">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="banner_title_inner">
                           <div class="title_page">
                              Checkout
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="breadcrumbs creote">
                           <ul class="breadcrumb m-auto">
                              <li><a href="index.html">Home</a></li>
                              <li class="active">Checkout</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!----header----->
         <!----page-CONTENT----->
         <div id="content" class="site-content ">
            <div class="auto-container">
               <div class="row default_row">
                  <div class="full_width_box">

                     <!--===============spacing==============-->
                     <div class="pd_top_90"></div>
                     <!--===============spacing==============-->

                        <form name="checkout" method="post" class="checkout woocommerce-checkout" action="{{route('guest_customer_order_with_package_id',$package->id)}}" novalidate="novalidate">
                            @csrf
                            <div class="row gutter_30px">
                              <div class="col-lg-6">
                                 <div class="woocommerce-billing-fields">
                                    <h3>Billing details</h3>
                                    <div class="woocommerce-billing-fields__field-wrapper">
                                       <p class="form-row form-row-first validate-required" id="billing_first_name_field">
                                        <label for="name">Your name<font color="red">*</font></label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" value="{{ old('name') }}">
                                        @if ($errors->has('name'))
                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                        @endif
                                       </p>
                                       <p class="form-row form-row-last validate-required" id="billing_last_name_field">
                                        <label for="par_add">Address details<font color="red">*</font></label>
                                        <input type="text" class="form-control" id="par_add" name="par_add" placeholder="Enter your address details"  autocomplete="off" value="{{ old('par_add') }}">
                                        @if ($errors->has('par_add'))
                                            <span class="text-danger">{{ $errors->first('par_add') }}</span>
                                        @endif
                                       </p>
                                       <p class="form-row form-row-wide" id="billing_company_field">
                                        <label for="email">Email address<font color="red">*</font></label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your valid email address" value="{{ old('email') }}" autocomplete="off">
                                        @if ($errors->has('email'))
                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                        @endif
                                       </p>
                                       <p class="form-row address-field validate-required form-row-wide" id="billing_address_1_field">
                                        <label for="phone">Mobile Number<font color="red">*</font></label>
                                            <input type="text" pattern=".{11,11}" max="11" class="form-control" id="phone" name="phone" placeholder="017XXXXXXXX" autocomplete="off">

                                        @if ($errors->has('phone'))
                                        <span class="text-danger">{{ $errors->first('phone') }}</span>
                                        @endif
                                       </p>
                                       <p class="form-row address-field form-row-wide" id="billing_address_2_field">
                                            <label for="password">Password (Min 4 character)<font color="red">*</font></label>
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Your password" autocomplete="off">

                                        @if ($errors->has('password'))
                                                <span class="text-danger">{{ $errors->first('password') }}</span>
                                        @endif
                                       </p>
                                       <p class="form-row address-field validate-required form-row-wide" id="billing_city_field">
                                        <label for="password-confirm">Confirm password<font color="red">*</font></label>
                                        <input type="password" class="form-control" id="password-confirm" name="password_confirmation" placeholder="Confirm password" autocomplete="new-password">

                                       </p>
                                       <p class="form-row address-field validate-required validate-state form-row-wide" id="billing_state_field">
                                        <label>Vehicle Registration Number</label>
                                        <input type="text" class="form-control"  placeholder="Vehicle Registration Number"  name="car_number">

                                       </p>
                                       <p class="form-row address-field validate-required validate-postcode form-row-wide" id="billing_postcode_field">
                                        <label for="car_model">Vehicle Brand & Model<font color="red">*</font></label>
                                        <input type="text" class="form-control"  placeholder="Vehicle Brand & Model" id="car_model" name="car_model" value="{{ old('car_model') }}">
                                        @if ($errors->has('car_model'))
                                            <span class="text-danger">{{ $errors->first('car_model') }}</span>
                                        @endif
                                       </p>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="woocommerce-additional-fields">
                                    <h3>Package information</h3>
                                    <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
                                        <thead style="margin-bottom: 50px">
                                           <tr>
                                              <th class="product-name">Package Name</th>
                                              <th class="product-price">Price</th>
                                              <th class="product-quantity">Quantity</th>
                                              <th class="product-subtotal">Total</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <tr class="woocommerce-cart-form__cart-item cart_item">
                                              <td class="product-name" data-title="Product">
                                                 <a href="javascript:void(0)">{{$package->name}}</a>
                                              </td>
                                              <td class="product-price" data-title="Price">
                                                 <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">৳ </span>{{number_format($package->device_price)}}</bdi></span>
                                              </td>
                                              <td class="product-quantity" data-title="Quantity">
                                                 <div class="quantity">
                                                    <label class="screen-reader-text" for="quantity_637c9d01773f8">Quantity</label>
                                                    <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol"></span>1</bdi></span>
                                                </div>
                                              </td>
                                              <td class="product-subtotal" data-title="Subtotal">
                                                 <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">৳ </span>{{number_format($package->device_price)}}</bdi></span>
                                              </td>
                                           </tr>
                                        </tbody>
                                     </table>
                                 </div>
                                 <div id="order_review" class="woocommerce-checkout-review-order">
                                    <h3 id="order_review_heading">Your order</h3>
                                    <div class="your_order_box">
                                       <table class="shop_table woocommerce-checkout-review-order-table">
                                          <thead>
                                             <tr>
                                                <th class="product-name">Package</th>
                                                <th class="product-total">Subtotal</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <tr class="cart_item">
                                                <td class="product-name">
                                                    {{$package->name}}&nbsp;<strong class="product-quantity">×&nbsp;1</strong>
                                                </td>
                                                <td class="product-total">
                                                   <span class="woocommerce-Price-amount amount">
                                                      <bdi><span class="woocommerce-Price-currencySymbol">৳ </span>{{number_format($package->monthly_charge + $package->device_price)}}</bdi>
                                                   </span>
                                                </td>
                                             </tr>
                                          </tbody>
                                          <tfoot>
                                            <tr class="cart_item">
                                                <td class="product-name">
                                                   Device Price
                                                </td>
                                                <td class="product-total">
                                                   <span class="woocommerce-Price-amount amount">
                                                      <bdi style="color: black; font-size: 13px"><span class="woocommerce-Price-currencySymbol">৳ </span>{{number_format($package->device_price)}}</bdi>
                                                   </span>
                                                </td>
                                             </tr>
                                             <tr class="cart_item">
                                                <td class="product-name">
                                                   Monthly Charge
                                                </td>
                                                <td class="product-total">
                                                   <span class="woocommerce-Price-amount amount">
                                                      <bdi style="color: black; font-size: 13px"><span class="woocommerce-Price-currencySymbol">৳ </span>{{number_format($package->monthly_charge)}}</bdi>
                                                   </span>
                                                </td>
                                             </tr>
                                             <tr class="cart-subtotal">
                                                <th>Total</th>
                                                <td>
                                                   <span class="woocommerce-Price-amount amount">
                                                      <bdi><span class="woocommerce-Price-currencySymbol">৳ </span>{{number_format($package->monthly_charge + $package->device_price)}}</bdi>
                                                   </span>
                                                </td>
                                             </tr>
                                          </tfoot>
                                       </table>
                                    </div>
                                 </div>
                                 <!--===============spacing==============-->
                                <div class="pd_top_50"></div>
                                <!--===============spacing==============-->
                                <div class="woocommerce-additional-fields">
                                    <h3>Select Payment Method</h3>
                                    <div class="payment-options">
                                        <label class="payment-option">
                                            <input type="radio" name="pay_method" value="cash" checked>
                                            <span class="radio-custom"></span>
                                            Cash on Delivery
                                        </label>

                                        <label class="payment-option">
                                            <input type="radio" name="pay_method" value="card">
                                            <span class="radio-custom"></span>
                                            Online Payment
                                        </label>
                                    </div>
                                </div>
                                <button class="responsive-button">Place an Order</button>
                              </div>
                           </div>
                        </form>
                     <!--===============spacing==============-->
                     <div class="pd_bottom_90"></div>
                     <!--===============spacing==============-->
                  </div>
               </div>
            </div>
         </div>
      </div>

      <script>
        (function (window, document) {
            var loader = function () {
                var script = document.createElement("script"), tag = document.getElementsByTagName("script")[0];
                script.src = "https://sandbox.sslcommerz.com/embed.min.js?" + Math.random().toString(36).substring(7);
                tag.parentNode.insertBefore(script, tag);
            };

            window.addEventListener ? window.addEventListener("load", loader, false) : window.attachEvent("onload", loader);
        })(window, document);
    </script>

@endsection
