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
            
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="card-title mt-6">Success</h4>
                    <!-- <p>Transfer funds between one of {Bank Name} and another Bank holder <br/><small>* A transfer fee may apply if you use External Transfers .</small></p> -->
                  </div>
               </div>
               <div class="p-lg">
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
                                          <h5 class="purple-text text-center">{{ $msg }}</h5>
                                       </div>
                                    </div>
                                 </div>
                              </fieldset>
                           </form>
                  </div>
            </div>

            <?php 
                    $confiG = DB::table('configs')->where('id','1')->first();
                    $popupsN = DB::table('ba_pop_pages')->orderby('id','asc')->get();
                ?>
                
              <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg">
                  <div class="mt-6">
                     <ul class="post-opt-block d-flex align-items-center list-inline mb-6 p-0">
                        <?php foreach($popupsN as $popup){ ?>
                            <li class="iq-bg-primary rounded p-2 pointer mr-3">
                               <a href="javascript:;" onclick="openModal('<?= $popup->id ?>');" data-target=".bd-example-modal-lg"><?= $popup->title ?></a>
                                <div class="modal fade bankPopup<?= $popup->id ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel"><?= $popup->title ?></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <?= $popup->content ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php } ?>
                     </ul>
                     
                     <p>
                        <?= $confiG->bank_name ?> Limited Finance is a trading name of <?= $confiG->bank_name ?> Limited Ltd. <?= $confiG->bank_name ?> Limited Ltd, Registered Office, 3A Berrymead Gardens, Acton, London, W3 8AA United Kingdom (registered in England and Wales, no. IP00486C) is authorised by the Prudential Regulation Authority and regulated by the Financial Conduct Authority and the Prudential Regulation Authority.
                     </p>
                     </div>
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