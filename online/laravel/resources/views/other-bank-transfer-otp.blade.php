 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->
 
        <?php 
            $confiG = DB::table('configs')->where('id','1')->first();
            $popupsN = DB::table('ba_pop_pages')->orderby('id','asc')->get();
        ?>


<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
            <!-- Header -->
            <div class="mb-lg">
                <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
                    <a class="hover:text-primary transition-colors" href="#">Transfer</a>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    <span class="text-on-surface font-medium">Transfer To Other Bank</span>
                </div>
                <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Transfer To Other Bank</h2>
            </div>
            
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg border-b border-outline-variant/30">
                  <h4 class="font-headline-md text-headline-md text-on-surface mb-xs">Transfer To Other Bank</h4>
                  <p class="text-on-surface-variant font-body-md">Transfer funds from <?= $confiG->bank_name ?> to other banks (External/ Foreign Transfer)</p>
                  <p class="text-error font-body-sm mt-2">* A transfer fee may apply if you use External Transfers.</p>
               </div>
                <div class="p-lg">
                    <div id="progress" class="w-full max-w-lg mx-auto bg-surface-container-high rounded-full h-4 mb-lg overflow-hidden shadow-inner mt-4">
                      <div id="bar" class="bg-primary h-4 rounded-full text-[10px] font-bold text-white text-center p-0.5 leading-none flex items-center justify-center transition-all duration-[10ms]" style="width: 10%">10%</div>
                    </div>
    
                    <form id="form-wizard1" class="text-center mt-2" method="POST" action="{{ asset('success-other-bank-transfer') }}">
                        <input type="hidden" name="_token" id="_token" value="<?php echo csrf_token(); ?>" />
                        <input type="hidden" name="tran_id" id="tran_id" value="{{ $tran_id }}" />
                        <input type="hidden" name="step" id="step" value="{{ $step }}" />
                              <!-- fieldsets -->
                        <fieldset class="w-full max-w-lg mx-auto">
                           <div class="text-center mb-lg">
                              <h3 class="font-display-sm text-display-sm text-on-surface mb-2">Enter OTP</h3>
                              <p class="text-on-surface-variant text-body-md">We have sent you Token OTP via Email! Please add OTP to proceed!</p>
                           </div>
                           
                           <div class="mb-lg">
                              <input type="text" class="bg-surface-container-lowest border border-outline/30 rounded-xl py-4 px-5 w-full text-center text-on-surface font-headline-md tracking-widest focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all shadow-sm" name="otp" id="otp" required value="" placeholder="Enter OTP here" />
                           </div>
                           
                           <div class="flex justify-end mb-lg">
                              <button type="submit" name="next" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-8 rounded-lg transition-colors shadow-sm" value="Next">Next</button>
                           </div>
                           
                           <div class="bg-error-container text-on-error-container p-4 rounded-xl text-body-sm text-center">
                              <p class="mb-2 font-medium">Entering the wrong OTP more than 3 times will lead to suspension of the account.</p>
                              <p>If you have any problems with acquiring the OTP, please contact your Account Officer or visit our nearest branch.</p>
                           </div>
                        </fieldset>
                            
                              <!-- <fieldset>
                                 <div class="form-card">
                                    <br><br>
                                    <h2 class="text-secondary text-center"><strong>SUCCESS !</strong></h2>
                                    <br>
                                    <div class="row justify-content-center">
                                       <div class="col-lg-2 col-md-3 col-sm-5 col-5"> <img src="images/page-img/img-success.png" class="fit-image" alt="fit-image"> </div>
                                    </div>
                                    <br><br>
                                    <div class="row justify-content-center">
                                       <div class="col-7 text-center">
                                          <h5 class="purple-text text-center">You  Successfully Signed Up</h5>
                                       </div>
                                    </div>
                                 </div>
                              </fieldset> -->
                    </form>
                 </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
    otp_verification_form = document.getElementById('form-wizard1');
    otp_verification_form.style.display = "none";
    progress = document.getElementById("progress");
    var i = 0;

    window.onload = function move() {
      if (i == 0) {
        i = 1;
        var elem = document.getElementById("bar");
        var width = 10;
        var id = setInterval(frame, 10);
        function frame() {
          if (width >= 80) {
            clearInterval(id);
            i = 0;
            setTimeout(function() {
                otp_verification_form.style.display = "block";
                progress.style.display = "none";
            }, 1000);
          } else {
            width++;
            elem.style.width = width + "%";
            elem.innerHTML = width  + "%";
          }
                
        }
      }
    }
    

    
</script>

<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->























