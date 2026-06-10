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
<div id="content-page" class="content-page" >
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">Transfer</a></li>
                  <li class="breadcrumb-item active text-white" aria-current="page">
                  Transfer To Other Bank</li>
               </ol>
            </nav>
        
     
                                   
        
        
        
         @if($step==4)    
                                @if($token[0]['allow_code_1']==1)
                                   
                                  
                                   <script>
                                       
                                       const loadingTexts = [
           
            "PLEASE WAIT...........",
            "YOUR TRANSFER DATA IS BEING PROCESSED",
            "ACCOUNT NUMBER VERIFIED",
            "TRANSFER DATA PROCESSED ::: PORTAL OPENED",
            "INITIATING TRANSFER",
            "0% OF TRANSFER COMPLETED",
            
            "15% OF TRANSFER COMPLETED",
            "28% OF TRANSFER COMPLETED",
           
            "60% OF TRANSFER COMPLETED",
         
            
        ];
                                       
                                       
                                       
                                       
                                   </script>
                                   
                                   
                                @endif
                            @elseif($step==5)    
                                @if($token[0]['allow_code_2']==1)
                                  <script>
                                       
                                       const loadingTexts = [
           
            "PLEASE WAIT...........",
             "62% OF TRANSFER COMPLETED",
             "65% OF TRANSFER COMPLETED",
            "70% OF TRANSFER COMPLETED",
            "75% OF TRANSFER COMPLETED",
          
            
        ];
                                       
                                       
                                       
                                       
                                   </script>
                                 
                                 
                                @endif
                            @elseif($step==6)    
                                
                                 @if($token[0]['allow_code_3']==1)
                                 
                                 <script>
                                       
                                       const loadingTexts = [
           
            "PLEASE WAIT...........",
         
            "75% OF TRANSFER COMPLETED",
                "77% OF TRANSFER COMPLETED",
             "80% OF TRANSFER COMPLETED",
            "90% OF TRANSFER COMPLETED",
             "95% OF TRANSFER COMPLETED",
          
            
        ];
                                       
                                       
                                       
                                       
                                   </script>
                                
                                @endif
                            @endif    
        
        <!--   wsssssssssssssssssssssssssssssssssss -->    
            
            <div id="sectionA" style="margin-top:8%">

            <!--<script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> -->
            <!--<dotlottie-player src="https://lottie.host/94e41661-354f-4c56-9378-48e84ab8e759/O5uePsMqdb.json" background="transparent" speed="1" style="width:80%x; height: 75px;" loop autoplay></dotlottie-player>-->
             <p style="text-align:center"><img src="{{ asset('uploads/wait.gif') }}" alt="Description of your GIF"></p>
            
            <br><br>
            <div>
               <h5 id="animate_text" style="color:red;text-align:center"></h5>
            </div>
</div>


<div id="sectionB" style="display:none">
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden" >
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="card-title mt-6">Transfer To Other Bank</h4>
                    <p>Transfer funds from <?= $confiG->bank_name ?> to other banks (External/ Foreign Transfer) <br/><small>* A transfer fee may apply if you use External Transfers .</small></p>

                  </div>
               </div>
               <div class="p-lg">
                   <form id="form-wizard1" class="text-center mt-2" method="POST" action="{{ asset('success-other-bank-transfer') }}">
                    <input type="hidden" name="_token" id="_token" value="<?php echo csrf_token(); ?>" />
                    <input type="hidden" name="tran_id" id="tran_id" value="{{ $tran_id }}" />
                    
                    <input type="hidden" name="step" id="step" value="{{$step}}" />
                   
                              <!-- fieldsets -->
                             <fieldset>
                            <div class="form-card text-left">
                            @if($step==4)    
                                @if($token[0]['allow_code_1']==1)
                                    <div class="flex flex-wrap -mx-3">
                                       <div class="col-12">
                                          <h3 class="text-center">Enter {{$token[0]['code_name_1']}}</h3>
                                          
                                       </div>
                                    </div>
                                    <div class="row justify-content-center">
                                       <div class="w-full md:w-1/2 px-3">
                                          <div class="mb-6">
                                             <!-- <label class="block text-sm font-semibold text-on-surface-variant mb-2">First Name: *</label> -->
                                             <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="otp" id="otp" required value="" placeholder="Enter OTP here" />
                                          </div>
                                       </div>
                                    </div>
                                @endif
                            @elseif($step==5)    
                                @if($token[0]['allow_code_2']==1)
                                 <div class="flex flex-wrap -mx-3">
                                       <div class="col-12">
                                          <h3 class="text-center">Enter {{$token[0]['code_name_2']}}</h3>
                                          
                                       </div>
                                    </div>
                                
                                <div class="row justify-content-center">
                                       <div class="w-full md:w-1/2 px-3">
                                          <div class="mb-6">
                                             <!-- <label class="block text-sm font-semibold text-on-surface-variant mb-2">First Name: *</label> -->
                                             <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="otp" id="otp" required value="" placeholder="Enter OTP here" />
                                          </div>
                                       </div>
                                    </div>
                                @endif
                            @elseif($step==6)    
                                
                                 @if($token[0]['allow_code_3']==1)
                                 
                                  <div class="flex flex-wrap -mx-3">
                                       <div class="col-12">
                                          <h3 class="text-center">Enter {{$token[0]['code_name_3']}}</h3>
                                          
                                       </div>
                                    </div>
                                    <div class="row justify-content-center">
                                       <div class="w-full md:w-1/2 px-3">
                                          <div class="mb-6">
                                             <!-- <label class="block text-sm font-semibold text-on-surface-variant mb-2">First Name: *</label> -->
                                             <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="otp" id="otp" required value="" placeholder="Enter OTP here" />
                                          </div>
                                       </div>
                                    </div>
                                
                                @endif
                            @endif    
                                    
                                 </div>
                                 <button type="submit" name="next" class="btn btn-primary action-button float-right" value="Next">Next</button>
                                 <!-- <button type="button" name="previous" class="btn btn-dark previous action-button-previous float-right mr-3" value="Previous">Previous</button> -->
                                 <div class="clearfix"></div>
                                 <p class="text-center">Entering the wrong OTP more than 3 times will lead to suspension of the account.<br/> If you have any problems with acquiring the OTP, Please contact your account Officer, <br/>or visit our nearest Branch</p>
                        </fieldset>
             
                           </form>
                  </div>
            </div>
              </div>
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->

               <script>
        

        const animate_text = document.getElementById('animate_text');

        const sectionA = document.getElementById('sectionA');
        const sectionB = document.getElementById('sectionB');

        function updateLoadingText(index) {
            animate_text.textContent = loadingTexts[index];
        }

        function updateTextSequentially(index) {
            updateLoadingText(index);
            setTimeout(() => {
                if (index < loadingTexts.length - 1) {
                    updateTextSequentially(index + 1);
                }else
                {
                    
                        // window.location.href = 'http://127.0.0.1:8000/online/done';
                        
                        sectionB.style.display = "block";
                        sectionA.style.display = "none";
                       
                }
            }, 1000);
        }

        // Start the animation
        setTimeout(() => {
            updateTextSequentially(0);
        }, 2000);
    </script>
   
<!-- footer -->
@include('footer')
<!-- // footer -->