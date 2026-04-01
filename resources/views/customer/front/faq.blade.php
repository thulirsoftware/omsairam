@extends('layouts.app-front')
@section('content')

<style>
.accordion {
  background-color: #eee;
  color: #444;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
}

.active, .accordion:hover {
  background-color: #ccc;
}

.accordion:after {
  content: '\002B';
  color: #777;
  font-weight: bold;
  float: right;
  margin-left: 5px;
}

.active:after {
  content: "\2212";
}

.panel {
  padding: 0 18px;
  background-color: white;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
}
</style>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<main class="main">
    <div class="page-header" style="background-image: url(images/page-header.jpg)">
        <h1 class="page-title">Faq</h1>
    </div>
    <div class="page-content mt-10 pt-7">
        <section class="about-section">
            <div class="container">

                

                
                <h4>My Account</h4>

                <button class="accordion">How do I create an account?</button>
                <div class="panel"><br>
                  <p>You can set up your Margossa Home account in two easy ways - either from our Sign Up page or with your Social accounts (Google & Facebook)</p>
                                <h6>To set up your account using our Sign Up page, simply follow these steps:</h6>
                                <ol>
                                    <li>Click ‘Login' at the top of the page.</li>
                                    <li>Enter your name, phone number, email address and your password in the next screen.</li>
                                    <li>Click 'Sign Up'.</li>
                                </ol>
                                <h6>To set up your account with your Facebook or Google profile, follow these steps:</h6>
                                <ol>
                                    <li>Click ‘Login' at the top of the page.</li>
                                    <li>Click 'Sign In' with Facebook/ Google</li>
                                    <li>Margossa Home will use your Google/Facebook details to create your account</li>
                                </ol>
                </div>
                <button class="accordion">How do I change my email address?</button>
                <div class="panel"><br>
                  <p>We’re sorry, you will not be able to change the email address you’ve used to create your existing account. If you’d like to use a different  email address, you’ll have to sign up and create a new account.</p>
                </div>
                <button class="accordion">How do I change my password?</button>
                <div class="panel">
                  <ol>
                                    <li>Sign in to your Margossa Home account</li>
                                    <li>Go to the My Account section</li>
                                    <li>Go to your My Profile page</li>
                                    <li>Enter your current and new password and click the Save Changes button.</li>
                                </ol>
                </div>
                <button class="accordion">How do I change my billing address?</button>
                <div class="panel">
                  <ol>
                                    <li>Sign in to your Margossa Home account</li>
                                    <li>Go to the My Account section</li>
                                    <li>Click on the My Address tab on the left of the page</li>
                                    <li>Enter your new address in the space below Add New Address.</li>
                                    <li>Make your changes and save your new billing address.</li>
                                </ol>
                </div>
                <button class="accordion">Is my account and payment information secure?</button>
                <div class="panel"><br>
                 <p> Your account and address information are secured by best-in-class 256-bit SSL encryption. We do not store your credit card details in our servers. To keep your personal and payment details safe, we ensure that sensitive and private data exchanges between you and Margossa Home happen over a Secure Sockets Layer (SSL).</p>
                </div>
                <button class="accordion">How do I order products from Margossa Home?</button>
                <div class="panel">
                  <ol>
                                    <li>Find the products you want to buy by searching for them or by browsing our categories</li>
                                    <li>Add these products to your cart with the 'Add to Cart’ button</li>
                                    <li>Click your mini-cart from the top right of any page</li>
                                    <li>Enter your shipping information and payment information and complete the order by clicking ‘Pay Now’ for electronic payment methods</li>
                                </ol>
                </div>
                
                <button class="accordion">Can I place an order without opening an account?</button>
                <div class="panel"><br>
                  <p>Yes, you can. Simply skip the sign-in process and shop as a guest. But you’ll need to sign in or sign up and enter payment information when you check out.</p>
                </div>
                <button class="accordion">I was disconnected from the Internet while my order was being processed. How do I complete my order?</button>
                <div class="panel"><br>
                  <p>If a Thank You screen hasn't been displayed, it means your order hasn't been processed. Restart the process and try again. But check your bank account if the transaction has occurred or not.</p>
                </div>
                <br>

                <h4>Payments</h4>

                <button class="accordion">What payment methods do you accept?</button>
                <div class="panel"><br>
                  We accept a variety of payment methods:<br>
                                <ul>
                                    <li>Visa or MasterCard Debit and Credit Cards</li>
                                    <li>RuPay Debit Cards</li>
                                    <li>Net Banking</li>
                                </ul>
                </div>
                <button class="accordion">Is it safe to shop online with my Debit or Credit Card or net banking?</button>
                <div class="panel"><br>
                  <p>It is absolutely safe. We use best-in-class 256-bit SSL encryption to secure and protect your shopping experience.</p>
                </div>
                <button class="accordion">Are there any hidden charges?</button>
                <div class="panel"><br>
                  </p>No. Absolutely there are no hidden charges. We ensure the charges are transparent to our customers and we give information of the product taxes and delivery charges during check out.</p>
                </div>
                <button class="accordion">What should I do if my payment attempt fails?</button>
                <div class="panel"><br>
                  <p>If your payment has failed, please try again after checking whether your account details, billing address, Debit or Credit Card details, Net Banking details or any other payment-related information is accurate. <br>
                  Check that your internet connection is working.<br>
                  If any amount has been debited during the failed transaction, it will be credited back to your bank account, Credit Card within seven business days.</p>
                </div>

                <br>

                <h4>Shipping, Tracking & Delivery</h4>

                <button class="accordion">When will I receive the product?</button>
                <div class="panel"><br>
                  <p>Orders placed from Monday to Saturday will be delivered in 3 to 6 business days.<br>
                    During sales or promotional events, we do get a little busy and may require an additional two to three business days to deliver your order.</p>
                </div>

                <button class="accordion">What if I’m not at home when my order arrives ?</button>
                <div class="panel"><br>
                  <p>If you are unavailable when they arrive, they will make two more delivery attempts.</p>
                </div>
                

                <button class="accordion">What if I’m not at home when my order arrives ?</button>
                <div class="panel"><br>
                  <p>If you are unavailable when they arrive, they will make two more delivery attempts.</p>
                </div>
                <button class="accordion">I was unavailable each time your delivery partner tried to contact me. What should I do?</button>
                <div class="panel"><br>
                  <p>Do not worry our delivery partners will try to contact you once again and attempt to deliver the order to you.</p>
                </div>
                <button class="accordion">Can someone else receive the order on my behalf?</button>
                <div class="panel"><br>
                  <p>Yes, another person can receive your order on your behalf at the address specified on your order. Inform the delivery agent of it when he calls for delivering your order.</p>
                </div>

                <br>

                <h4>Return Process</h4>

                <button class="accordion">How do I return my products?</button>
                <div class="panel"><br>
                  <p>Only certain products sold through our website are eligible for return during the return window. Every product in display will display whether it is eligible for return, the eligible conditions for return and the duration of the return window. If the product is eligible for return, you can make a return and refund request from your 'Orders' page and every refund request will be processed within 15 days from the date of receipt of goods in original form and shape in our office. Refunds will be done through the original payment mode.</p>
                </div>
                <button class="accordion">What if the product is damaged or substandard?</button>
                <div class="panel"><br>
                  <p>No worries, call us through the customer care or mail us the photograph of the damage. Our quality control department will assess it and confirm your request. We’ll send you the replacement product free of cost.</p>
                </div>
                <button class="accordion">How about the quality of my product?</button>
                <div class="panel"><br>
                  <p>No worries, we usually ensure that the product is of good quality and the products go through a two way quality control measures to eliminate all the faults and substandard products.</p>
                </div>

                <br>

                <h4>Other Information</h4>

                <button class="accordion">How do I subscribe for your emails?.</button>
                <div class="panel"><br>
                  <p>To sign up for offers and updates, head to the bottom of any page and sign up from there..</p>
                </div>
                <button class="accordion">Do you run offers and sales online?</button>
                <div class="panel"><br>
                  <p>Yes. We regularly run offers and exclusive online sales on margossahome.com. Check the site regularly for new offers, or sign up for our newsletter to get all the latest deals delivered to your inbox.</p>
                </div>
                <br>


            </div>
        </section>
        <!-- End About Section-->

    </div>
</main>

<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight) {
      panel.style.maxHeight = null;
    } else {
      panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  });
}
</script>

@endsection