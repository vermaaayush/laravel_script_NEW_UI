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
        <div class="mb-lg flex flex-col gap-xs">
            <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Account Statement</h2>
            <p class="text-body-lg font-body-lg text-on-surface-variant">View and download your account statements.</p>
        </div>

            <div class="bg-surface rounded-2xl soft-shadow border border-surface-container-high mb-lg overflow-hidden">
               <div class="p-lg border-b border-surface-container-high flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="text-title-lg font-title-lg text-on-surface font-bold">Generate Statement</h4>
                  </div>
               </div>
               <div class="p-lg">
                  <h5 class="text-title-md font-title-md font-semibold text-on-surface mb-4">Select an account</h5>
                    <form role="form" method="POST" action="{{ asset('get-account-statement') }}">
                    <input type = "hidden" name = "_token" value = "<?php echo csrf_token(); ?>">
                   <div class="table-responsive">
                        <table class="w-full text-left border-collapse">
                              <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                 <tr>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-left" scope="col">Account No. / Nick Name</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-left" scope="col">Account Type</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-left" scope="col">Branch</th>
                                 </tr>
                              </thead>
                              <tbody>
                                @foreach($accounts as $key => $row)
                                <tr>
                                    <td class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap">
                                      <div class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="account" id="account<?=$key+1;?>" class="w-4 h-4 text-primary bg-surface-container-low border-outline-variant focus:ring-primary focus:ring-2 cursor-pointer" @if($key == 0) checked @endif value="{{ $row->id }}">
                                        <label for="account<?=$key+1;?>" class="text-sm font-semibold text-on-surface cursor-pointer mb-0">{{ $row->account_no }}</label>
                                      </div>
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $row->account_type }}</td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $row->branch_name }}</td>
                                </tr>
                                @endforeach
                              </tbody>
                           </table>
                     </div>

                     <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-base mb-6">
                        <div>
                           <h5 class="text-title-md font-title-md font-semibold text-on-surface mb-4">Select statement period</h5>
                           <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                 <div>
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">From</label>
                                    <input type="date" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all cursor-pointer" name="start" id="start" required value="" />
                                 </div>
                                 <div>
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">To</label>
                                    <input type="date" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all cursor-pointer" name="end" id="end" required value="" />
                                 </div>
                           </div>
                        </div>

                        <div>
                           <h5 class="text-title-md font-title-md font-semibold text-on-surface mb-4">Select option for the statement</h5>
                           <div>
                             <select class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all cursor-pointer" name="type" id="type">
                                 <option value="view">View</option>
                                 <option value="excel">Download in MS Excel</option>
                                 <option value="pdf">Download PDF</option>
                              </select>
                           </div>
                        </div>
                     </div>
                     <!-- <h5 class="text-dark my-3 ">Select options for the statement period</h5> -->

                   <!--   <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="periodStatment" name="periodStatment" class="custom-control-input" checked="" value="dateradio">
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> By Date </label>
                     </div>  -->
                    <!--  <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="periodStatment" name="periodStatment" class="custom-control-input" checked="">
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> Recent </label>
                     </div> -->
                    <!--  <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="periodStatment6month" name="periodStatment" class="custom-control-input" >
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> Last Month </label>
                     </div>

                     <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="periodStatmentFY" name="periodStatment" class="custom-control-input" >
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> FY(PPF Account) </label>
                     </div> -->
                    <!-- <div id="periodStatmentDate" class="">
                              <div class="datebox row mt-6">
                                 <div class="form-group col-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">From</label>
                                    <input type="date" name="" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all">
                                 </div>
                                 <div class="form-group col-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">To</label>
                                    <input type="date" name="" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all">
                                 </div>
                              </div>
                           </div> -->
                      <!-- <h5 class="text-dark my-3 ">Select appropriate options to view, print or download the statment</h5> -->

                    <!--  <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="viewStatment" name="viewStatment" class="custom-control-input" checked="">
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> View </label>
                     </div>

                     <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="viewStatmentExcel" name="viewStatment" class="custom-control-input" >
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> Download in MS Excel Format </label>
                     </div> -->

                     <!-- <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="viewStatmentPdf" name="viewStatment" class="custom-control-input" >
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2"> Download PDF format </label>
                     </div> -->


                     <div class="text-right py-4 mt-4 border-t border-surface-container-high">
                           <button type="submit" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2 ml-auto">
                              <span class="material-symbols-outlined text-[20px]">description</span>
                              Generate Statement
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
      

      <script type="text/javascript">
         $('input[name="periodStatment"]').click(function(){
              var inputValue = $(this).attr("value");
             if(inputValue == 'dateradio'){
               $('#periodStatmentDate').addClass('d-block');
             }
             else{
               $('#periodStatmentDate').addClass('d-none');
             }
          });
      </script>
<!-- footer -->
@include('footer')
<!-- // footer -->