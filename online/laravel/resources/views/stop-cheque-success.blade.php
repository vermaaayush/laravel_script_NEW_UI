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
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">Cheques</a></li>
                  <li class="breadcrumb-item active text-white" aria-current="page">Stop Cheque</li>
               </ol>
            </nav>
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">Stop Cheque</h4>
                  </div>
               </div>
               <div class="p-lg">
                     <div class="col-md-12 p-0">
                                       <h3 class="mb-6 text-center">SUCESS</h3>
                                       <div class="row justify-content-center">
                                          <div class="col-lg-2 col-md-3 col-sm-4 col-5"> <img src="images/check.gif" class="fit-image" alt="img-success"> </div>
                                       </div>
                                        <div class="row justify-content-center">
                                          <div class="col-sm-6 col-12 text-center mt-6"> <h4>
                                                Stop Cheque Requested Successfully
                                             </h4>
</div>
                                       </div>
                                    </div>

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