 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')>
 <!-- // top navbar -->


<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">Manage Benificiary</a></li>
                  <li class="breadcrumb-item active text-white" aria-current="page">Edit Benificiary</li>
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
                                    <br><br>
                                 <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
              
               <div class="p-lg">    
           
                       <form class="" method="POST" action="{{ asset('update-beneficary-same') }}">
                                        <input type = "hidden" name = "_token" value ="<?php echo csrf_token(); ?>">
                                    <input type = "hidden" name = "id" value = "{{$Ba_beneficiary->id}}">
                                        
                                      <div class="col-md-12">
                                       
                                         <div class="flex flex-wrap -mx-3">
                                             <div class="col-md-4">
                                        
                                           <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Account Number :</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_account" id="ext num" required 
                                             value="{{$Ba_beneficiary->beneficiary_account}}"
                                            placeholder="Account Number" />
                                         </div>
                                             </div>
                                            
                                         </div>
                                         
                                      </div>

                                      <button type="submit" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Edit Beneficiary </button>
                                      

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