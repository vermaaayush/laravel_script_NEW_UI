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
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">Manage Beneficiaries</a></li>
                  <li class="breadcrumb-item active text-white" aria-current="page">
                  Verify User</li>
               </ol>
            </nav>
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
                 @include('flash::message')
                                    @if ($errors->any())
                                    <div class="bg-error-container text-on-error-container p-4 rounded-lg">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li><br/>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2"> 
                  @if($Ba_beneficiary->bank_type == 1)
                   <h4 class="card-title mt-6">Transfer To <?= $confiG->bank_name ?></h4>
                    <p>Transfer to other customers of <?= $confiG->bank_name ?> <br/><small>* A transfer fee may apply if you use External Transfers .</small></p>
                    @else
                     <h4 class="card-title mt-6">Transfer To Other Bank</h4>
                    <p>Transfer funds from <?= $confiG->bank_name ?> to other banks ( External/ Foreign Transfer) <br/><small>* A transfer fee may apply if you use External Transfers .</small></p>
                    @endif

                  </div>
               </div>
               <div class="p-lg">
                   <form action="{{ asset('code-verification') }}" class="text-center mt-2" method="post">
           
               <input type = "hidden" name = "_token" value ="<?php echo csrf_token(); ?>">
              <input type = "hidden" name = "id" value = "{{$Ba_beneficiary->id}}">
                  
                              <!-- fieldsets -->
                             <fieldset>
                            <div class="form-card text-left">
                                    <div class="flex flex-wrap -mx-3">
                                       <div class="col-12">
                                          <h3 class="text-center">Enter OTP</h3>
                                          <p class="text-center">We have sent you Token OTP via Email ! Please add OTP to proceed!</p>
                                       </div>
                                    </div>
                                    <div class="row justify-content-center">
                                       <div class="w-full md:w-1/2 px-3">
                                          <div class="mb-6">
                                             <!-- <label class="block text-sm font-semibold text-on-surface-variant mb-2">First Name: *</label> -->
                                            <input type="text" class="form-control myinput" id="verification_code" name="verification_code" value="" placeholder="Enter OTP here">
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <button type="submit" name="next" class="btn btn-primary action-button float-right" value="Next">Next</button>
                                 <!-- <button type="button" name="previous" class="btn btn-dark previous action-button-previous float-right mr-3" value="Previous">Previous</button> -->
                                 <div class="clearfix"></div>
                                 <p class="text-center">Entering the wrong OTP more than 3 times will lead to suspension of the account.<br/> If you have any problems with acquiring the OTP, Please contact your account Officer, <br/>or visit our nearest Branch</p>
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
<!-- // Page Content -->
<!-- footer -->
@include('footer')
<!-- // footer -->