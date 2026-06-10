 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-lg">
        <div>
            <h1 class="text-display-lg font-display-lg text-on-surface mb-xs">Send Statement To Third Party</h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Securely share your account statements with third parties.</p>
        </div>
    </div>

    @include('flash::message')

    <div class="bg-primary/10 text-primary p-4 rounded-lg flex gap-3 items-center mb-lg" role="alert">
        <div class="material-symbols-outlined">info</div>
        <div>With the internet banking platform, our Customers can send statements to a third party</div>
    </div>

                     <div class="bg-surface rounded-2xl soft-shadow border border-surface-container-high mb-lg overflow-hidden">
                        <div class="p-lg border-b border-surface-container-high flex justify-between items-center">
                           <div class="mb-2">
                              <h4 class="text-title-lg font-title-lg text-on-surface font-bold">Request Details</h4>
                           </div>
                        </div>
                        <div class="p-lg">
                           <form class="needs-validation" role="form" method="POST" action="{{ asset('send-statement-to-thirdparty') }}" id="statement-to-thirdparty-form">
                              <input type="hidden" name="_token" id="_token" value="<?php echo csrf_token(); ?>" />
                              <div class="grid grid-cols-1 md:grid-cols-2 gap-base mt-2">
                                 <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Destination</label>
                                    <select class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all cursor-pointer" name="destination" id="destination" required>
                                       <option value="">-- Destination-- </option>
                                       <option value="email">Email</option>
                                    </select>
                                 </div>
                                 <div class="mb-6 email-div" style="display: none;">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Email</label>
                                    <input type="email" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="email" id="email" value="">
                                 </div>
                                 <div class="mb-6 fax-div" style="display: none;">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Fax</label>
                                    <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="fax" id="fax" value="">
                                 </div>
                                 <div class="mb-6 address-div" style="display: none;">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Address</label>
                                    <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="address" id="address" value="">
                                 </div>
                                 <div class="mb-6 sms-div" style="display: none;">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Number</label>
                                    <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="sms" id="sms" value="">
                                 </div>
                                 <div class="mb-6 whatsapp-div" style="display: none;">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">WhatsApp Number</label>
                                    <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="whatsapp" id="whatsapp" value="">
                                 </div>
                                 <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Statement Account</label>
                                    <select class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all cursor-pointer" name="account" id="account" required>
                                       <option value="">--Select A/c--</option>
                                       @foreach($accounts as $account)
                                       <option value="{{ $account->id }}" data-account-title="{{ $account->account_title }}">{{ $account->account_no }}</option>
                                       @endforeach
                                    </select>
                                 </div>
                                 <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Start Date </label>
                                    <input type="date" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="start_date" id="start_date" required value="">
                                 </div>
                                 <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">End Date </label>
                                    <input type="date" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="end_date" id="end_date" required value="">
                                 </div>
                              </div>
                              <div class="text-right py-4 mt-2 border-t border-surface-container-high">
                                 <button class="bg-primary hover:bg-primary/90 text-on-primary font-semibold py-3 px-8 rounded-lg transition-colors flex items-center justify-center gap-2 ml-auto" type="submit">
                                    <span class="material-symbols-outlined text-[20px]">send</span>
                                    Send Statement
                                 </button>
                              </div>
                           </form>
                        </div>
                     </div>
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->