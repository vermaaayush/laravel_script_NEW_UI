 <!-- Header -->
@include('header')
 <!-- // Header -->

<style type="text/css">
  .selected{
    border:3px solid #1e3d73;
    padding: 6px;
  }
</style>
 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->

<!-- content -->
<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">User Withdrawal</a></li>
               </ol>
            </nav>
           <!--  <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">Request Cheque Book</h4>
                  </div>
               </div>
               <div class="p-lg">
                    
               </div>
            </div> -->
            <div class="iq-card iq-card-block  mb-6 d-block" >
                        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                           <div class="mb-2">
                              <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">Account Withdrawal</h4>
                           </div>
                        </div>
                        <div class="p-lg">
                                <form action="{{ asset('withdrawl-detail') }}" method="post">
                                   <input type = "hidden" name = "_token" value ="<?php echo csrf_token(); ?>">
                                    <input type = "hidden" name = "id" value = "{{$User_Withdrawl->id}}">


                                   <div class="row align-items-end">
                                    <div class="col-12">
                                      <div class="card">
                                        <table class="w-full text-left border-collapse">
                                        <tbody>
                                          <tr>
                                              <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Sub Total</th>
                                              <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">${{$User_Withdrawl->amount}}</th>
                                               <input type = "hidden" name ="amount" value = "{{$User_Withdrawl->amount}}">
                                           </tr>
                                           <tr>
                                            @php

                                             $amount = $User_Withdrawl->amount;

                                             $res = $amount*5 / 100;
                                            
                                            @endphp
                                              <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="row">Processing Charge </th>
                                              <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">${{$res}}</td>
                                              <input type = "hidden" name = "transfer_percentage" 
                                              value = "{{$res}}">
                                           </tr>
                                           {{-- <tr>
                                              <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="row">Join eGifter Insider Club</th>
                                              <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">$9.25</td>
                                           </tr> --}}
                                            <tr class="table-active">
                                               @php

                                             
                                             $Grand = $amount + $res;
                                            
                                            @endphp
                                              <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="row">Order Total:</th>
                                              <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">${{$Grand}}</td>
                                           </tr>
                                        </tbody>
                                     </table>
                                      </div>
                                    </div>
                                    <div class="col-12 py-4">
                                      <h5>Select Withdrawal Method</h5>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Withdrawal Method</label>
                                            <select class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="pay_method" id="pay_method" required>
                                                <option value="">-- Select --</option>
                                                 
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Wallet Id/User Id</label>
                                            <input type="" name="wallet_id" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" value="" required>
                                        </div>
                                    </div>
                                     <div class="col-md-12">
                                       <div class="mb-6">
                                       <button type="submit" style="float: right;position: relative;right: 70px;"  class="btn btn-primary btn-lg">Submit </button>
                                    </div>
                                    </div> 
                                   
                                 </div>
                                </form>
             </div>
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->
<!-- end  content -->


<!-- large modal -->
<div class="modal fade" id="otpModal" tabindex="-1" role="dialog" aria-labelledby="otpModal" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">Confirmation</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <h4>Enter OTP</h4>
        <p class="text-center">We have sent you Token OTP via Email xxxxxxxx@gmail.com ! Please add OTP to proceed!</p>
        <div class="row justify-content-center">
            <div class="w-full md:w-1/2 px-3">
               <div class="mb-6">
                  <!-- <label class="block text-sm font-semibold text-on-surface-variant mb-2">First Name: *</label> -->
                  <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="fname" placeholder="Enter OTP here">
               </div>
               <button type="button" class="btn btn-default text-error" data-dismiss="modal">Cancel</button>
                <button type="button" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Confirm</button>
            </div>
         </div>


      </div>
    </div>
  </div>
</div>


<script>
  $('#bit').click(function(){
     var bit= "0";

   var v=  $("input[type=hidden][name=pay_method]").val(bit);
 
  $('#bit').addClass("selected");
  $('#pal').removeClass("selected");

   
})
   $('#pal').click(function(){
    var pals= "1";

   var v=  $("input[type=hidden][name=pay_method]").val(pals);
   $('#pal').addClass("selected");
  $('#bit').removeClass("selected");

})
</script>
 <!-- footer -->

@include('footer')

<!-- // footer -->