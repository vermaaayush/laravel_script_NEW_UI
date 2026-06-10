 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- Main Content Wrapper -->
<div class="max-w-4xl mx-auto w-full">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
            <a class="hover:text-primary transition-colors" href="#">Loans</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Request Loan</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Request Loan</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Access competitive loan products designed for your personal and business needs.</p>
    </div>

    <!-- Intro Card -->
    <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-primary to-primary-container"></div>
        <div class="p-xl flex flex-col items-center text-center gap-lg">
            <div class="w-20 h-20 bg-primary-container rounded-full flex items-center justify-center text-primary mb-2">
                <span class="material-symbols-outlined text-[40px]">real_estate_agent</span>
            </div>
            
            <h3 class="text-headline-lg font-headline-lg text-on-surface">Ready to apply for a loan?</h3>
            
            <div class="prose prose-on-surface text-on-surface-variant max-w-2xl text-body-lg">
                <?php $content = DB::table('ba_extras')->where('id','1')->first(); ?>
                @if($content && $content->loan_landing_text)
                    <?= $content->loan_landing_text ?>
                @else
                    <p>We offer flexible financing options with competitive rates. Applying takes only a few minutes, and you can track your status right from your dashboard.</p>
                @endif
            </div>

            <div class="mt-4">
                <a href="{{ asset('request-loan-form') }}" class="px-8 py-4 rounded-xl bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-lg shadow-primary/30 transition-all flex items-center justify-center gap-sm hover:-translate-y-1">
                    Apply Now
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- // Page Content -->




 <!-- footer -->
@include('footer')
<!-- // footer -->