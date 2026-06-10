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
                  <li class="breadcrumb-item"><a href="#" class="text-white">Transfer</a></li>
                  <!-- <li class="breadcrumb-item active text-white" aria-current="page">
                  Transfer To Other Bank</li> -->
               </ol>
            </nav>
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="card-title mt-6">Transfer To Other Bank</h4>
                    <p><p>Transfer funds from <?= $confiG->bank_name ?> to other banks (External/ Foreign Transfer) <br/><small>* A transfer fee may apply if you use External Transfers .</small></p>

                  </div>
               </div>
               <div class="p-lg">
                   <form id="form-wizard1" class="text-center mt-2" method="POST" action="">
                              <!-- fieldsets -->
                            
                              <fieldset>
                                 <div class="form-card">
                                    <br><br>
                                    <h2 class="text-secondary text-center"><strong>OTP Verified<!--SUCCESS !--></strong></h2>
                                    <br>
                                    <!--<div class="row justify-content-center">
                                       <div class="col-lg-2 col-md-3 col-sm-5 col-5"> <img src="{{ asset('images/page-img/img-success.png')}}" class="fit-image" alt="fit-image"> </div>
                                    </div>-->
                                     <!--<div class="row justify-content-center">
                                       <div class="col-lg-2 col-md-3 col-sm-5 col-5"> 
                                       
                                       </div>
                                    </div>-->
                                    <br><br>
                            
                                    
                                    <div class="row justify-content-center">
                                       <div class="col-7 text-center">
                                          <h5 class="purple-text text-center">Your Code has been matched successfully</h5>
                                       </div>
                                    </div>
                                    <div class="row justify-content-center">
                                       <div class="col-7 text-center">
                                          <h5 class="purple-text text-center"><a  name="next" href="{{ url('other-bank-transfer-otp-new/' . $tran_id . '/' . $step) }}" class="btn btn-primary action-button float-right">Complete Process</a></h5>
                                       </div>
                                    </div>
                                 </div>
                              </fieldset>
                           </form>
                  </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->
      <script>
          
          function openModal(id){
              $('.bankPopup'+id).modal('show');
          }
          
      </script>
<!-- footer -->
@include('footer')
<!-- // footer -->