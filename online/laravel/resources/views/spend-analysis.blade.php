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
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-lg">
        <div>
            <h1 class="text-display-lg font-display-lg text-on-surface mb-xs">Spend Analysis</h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Track and analyze your spending habits.</p>
        </div>
    </div>

                <div class="bg-surface rounded-2xl soft-shadow border border-surface-container-high mb-lg overflow-hidden">
                    <div class="p-lg border-b border-surface-container-high flex justify-between items-center">
                        <div class="mb-2">
                            <h4 class="text-title-lg font-title-lg text-on-surface font-bold">Overview</h4>
                        </div>
                    </div>
                    <div class="p-lg flex flex-col items-center justify-center text-center py-12">
                        <div class="bg-surface-container w-24 h-24 rounded-full flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant">analytics</span>
                        </div>
                        <h5 class="text-title-md font-title-md text-on-surface font-semibold mb-2">No Data Available</h5>
                        <p class="text-body-lg font-body-lg text-on-surface-variant max-w-sm">You haven't made enough transactions yet to generate a spend analysis. Check back later once you have more account activity.</p>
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