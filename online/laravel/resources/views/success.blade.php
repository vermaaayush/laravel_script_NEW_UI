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
                    <p> Transfer funds from <?= $confiG->bank_name ?> to other banks ( External/ Foreign Transfer) <br/><small>* A transfer fee may apply if you use External Transfers .</small></p>

                  </div>
               </div>

                <style>
                    #progress {
                      width: 100%;
                      background-color: #ddd;
                    }
                    
                    #bar {
                      width: 80%;
                      height: 30px;
                      background-color: #04AA6D;
                      text-align: center;
                      line-height: 30px;
                      color: white;
                    }
                </style>
                
               <div class="p-lg">
                    <div id="progress">
                      <div id="bar">80%</div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="flex flex-wrap -mx-3">
                            <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                <div class="flex flex-wrap -mx-3">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-6"></div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-6" style="margin-left:;">
                                <form id="form-wizard1" class="text-center mt-2" method="POST" action="">
                                    <!-- fieldsets -->
                            
                                  <fieldset>
                                     <div class="form-card" style="margin-left:70px;">
                                        <h2 class="text-secondary text-center"><strong style="color:#16821f">SUCCESS</strong></h2>
                                        <br>
                                        
                                        <div class="row justify-content-center">
                                           <div class="col-lg-5 col-md-5 col-sm-5 col-5"> <img src="images/page-img/img-success.png" class="fit-image" width="100%" alt="fit-image"> </div>
                                        </div>

                                        <br><br><br>
                                        <div class="row justify-content-center">
                                           <div class="col-12 text-center">
                                              <h5 style="color:#16821f" class="purple-text text-center">Transfer Successfull</h5>
                                           </div>
                                        </div>
                                     </div>
                                  </fieldset>
                                </form>         
                                    </div>
                                </div>                                
                                
                                
                                <div class="card-action font-size-14 p-3" id="summary">
                                    <h4 style="color: #685e5e;" class="pl-4"> Transaction Summary </h4>
                                    <div class="row p-4">
                                        @foreach ($transaction_summary as $t_summary)
                                            <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Transactions Reference  :</b>{{$t_summary->tran_id}}</p>                                
                                            </div>
                                            <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Transaction Type   :</b>{{$t_summary->type}}</p>                                
                                            </div>
                                             <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Date/Time :</b>{{$t_summary->datetime}}</p>                                
                                            </div>
                                            <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Account Number :</b>{{$acno}}</p>                                
                                            </div>
                                        
                                            
                                            
                                                   <?php 
                      $x = DB::table('ba_other_transfers')->where('user',$t_summary->user_id)->latest('id')->first();                               
                                           
                    $benefi_name = DB::table('ba_beneficiary')->where('id',$x->benefe)->first();
                    
                ?>
                
                
                                            
                                            <hr>
                                            <h4 style="color: #685e5e;" class="pl-4"> Beneficiary </h4>
                                             <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Beneficiary Name :</b>{{$benefi_name->beneficiary_name}}</p>                                
                                            </div>
                                             <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Beneficiary Bank :</b>{{$benefi_name->beneficiary_bank_name}}</p>                                
                                            </div>
                                            <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Beneficiary Account Number :</b>{{$benefi_name->beneficiary_account}}</p>                                
                                            </div>
                                        <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Debited Amount :</b>{{$t_summary->amount}}</p>                                
                                            </div>
                                            <div class="col-md-12">
                                                <p style="margin-bottom: 0px;"><b> Available Balance :</b> <span class="text-secondary"><?= number_format($balance, 2, '.', ',') ?></span> </p>                                
                                            </div>
                                           
                                        @endforeach
                                    </div>    
                                </div>            
                            </div>
                            <div  class="col-lg-5 col-md-5 col-sm-5 col-5">
                                {{--
                                <div class="col-lg-2 col-md-3 col-sm-5 col-5"> <img src="images/page-img/entrust_ssl.png" class="fit-image" alt="fit-image"> </div>
                                <div class="col-lg-2 col-md-3 col-sm-5 col-5"> <img src="images/page-img/norton_lifelock.png" class="fit-image" alt="fit-image"> </div>   --}}                             
                                <div class="col-lg-7 col-md-7 col-sm-7 col-7 float-right p-4"> <img src="images/page-img/entrust_ssl.png" width="50%" alt="fit-image"> </div>
                                <div class="col-lg-7 col-md-7 col-sm-7 col-7 float-right p-4"> <img src="images/page-img/norton_lifelock.png" class="fit-image" alt="fit-image"> </div>                                
                            </div>
                             <a href="print_summary" style="margin:auto;width:10%" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">PRINT</a>
                        </div>
                       

                    </div>

                    
                    {{--    
                   <form id="form-wizard1" class="text-center mt-2" method="POST" action="">
                              <!-- fieldsets -->
                            
                              <fieldset>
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
                                          <h5 class="purple-text text-center">Transfer Successfull</h5>
                                       </div>
                                    </div>
                                 </div>
                              </fieldset>
                           </form> 
                           --}}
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
      
    <script>
        // success_form = document.getElementById('form-wizard1');
        trans_summary = document.getElementById('summary');
        // success_form.style.display = "none";
        trans_summary.style.display = "none";
        progress = document.getElementById("progress");
        var i = 0;
    
        window.onload = function move() {
          if (i == 0) {
            i = 1;
            var elem = document.getElementById("bar");
            var width = 80;
            var id = setInterval(frame, 20);
            function frame() {
              if (width >= 100) {
                clearInterval(id);
                i = 0;
                setTimeout(function() {
                    // success_form.style.display = "block";
                    trans_summary.style.display = "block";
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
      
<!-- footer -->
@include('footer')
<!-- // footer -->