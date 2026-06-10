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
            <span class="text-on-surface font-medium">Apply For Loan</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Apply For Loan</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Please fill out all the necessary details below to process your loan request.</p>
        
        @include('flash::message')
    </div>

    <!-- Form -->
    <form id="loanForm" class="flex flex-col gap-lg" method="POST" action="{{ asset('insert-loan-request') }}" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>" />
        
        <!-- Section: Personal Information -->
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <div class="flex items-center gap-sm pb-md border-b border-surface-container">
                <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">1</span>
                <h3 class="text-title-lg font-title-lg text-on-surface">Personal Information</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <!-- First Name -->
                <div class="flex flex-col gap-xs">
                    <label for="fname" class="font-headline-sm text-body-md text-on-surface">First Name</label>
                    <input type="text" name="fname" id="fname" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="John" />
                </div>
                <!-- Last Name -->
                <div class="flex flex-col gap-xs">
                    <label for="lname" class="font-headline-sm text-body-md text-on-surface">Last Name</label>
                    <input type="text" name="lname" id="lname" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="Doe" />
                </div>
                <!-- Date of Birth -->
                <div class="flex flex-col gap-xs">
                    <label for="dob" class="font-headline-sm text-body-md text-on-surface">Date of Birth</label>
                    <input type="date" name="dob" id="dob" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" />
                </div>
                <!-- Email ID -->
                <div class="flex flex-col gap-xs">
                    <label for="email" class="font-headline-sm text-body-md text-on-surface">Email Address</label>
                    <input type="email" name="email" id="email" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="john@example.com" />
                </div>
                <!-- Mobile Number -->
                <div class="flex flex-col gap-xs">
                    <label for="mobile" class="font-headline-sm text-body-md text-on-surface">Mobile Number</label>
                    <input type="text" name="mobile" id="mobile" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="+1 (555) 000-0000" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                <!-- Address -->
                <div class="flex flex-col gap-xs md:col-span-3">
                    <label for="address" class="font-headline-sm text-body-md text-on-surface">Residential Address</label>
                    <input type="text" name="address" id="address" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="123 Main St, Apt 4" />
                </div>
                <!-- City -->
                <div class="flex flex-col gap-xs">
                    <label for="city" class="font-headline-sm text-body-md text-on-surface">City</label>
                    <input type="text" name="city" id="city" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="New York" />
                </div>
                <!-- State -->
                <div class="flex flex-col gap-xs">
                    <label for="state" class="font-headline-sm text-body-md text-on-surface">State/Province</label>
                    <input type="text" name="state" id="state" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="NY" />
                </div>
                <!-- Taken Loan Before -->
                <div class="flex flex-col gap-xs">
                    <label for="taken_loan_before" class="font-headline-sm text-body-md text-on-surface">Taken Loan Before?</label>
                    <div class="relative">
                        <select name="taken_loan_before" id="taken_loan_before" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="No">No</option>
                            <option value="Yes">Yes</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Loan Details -->
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <div class="flex items-center gap-sm pb-md border-b border-surface-container">
                <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">2</span>
                <h3 class="text-title-lg font-title-lg text-on-surface">Loan Details</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <!-- Account -->
                <div class="flex flex-col gap-xs">
                    <label for="account_no" class="font-headline-sm text-body-md text-on-surface">Associated Account</label>
                    <div class="relative">
                        <select name="account_no" id="account_no" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="">Select Account</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
                <!-- Type Of Loan -->
                <div class="flex flex-col gap-xs">
                    <label for="loan_type" class="font-headline-sm text-body-md text-on-surface">Type of Loan</label>
                    <div class="relative">
                        <select name="loan_type" id="loan_type" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="">Select Type</option>
                            <option value="Home Loan">Home Loan</option>
                            <option value="Car Loan">Car Loan</option>
                            <option value="Credit Loan">Credit Loan</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
                <!-- Loan Amount -->
                <div class="flex flex-col gap-xs">
                    <label for="loan_amount" class="font-headline-sm text-body-md text-on-surface">Loan Amount</label>
                    <input type="number" name="loan_amount" id="loan_amount" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="Enter amount" />
                </div>
                <!-- Loan Tenure -->
                <div class="flex flex-col gap-xs">
                    <label for="loan_tenure" class="font-headline-sm text-body-md text-on-surface">Loan Tenure (Months)</label>
                    <input type="number" name="loan_tenure" id="loan_tenure" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="e.g. 24" />
                </div>
                <!-- Type Of employment -->
                <div class="flex flex-col gap-xs md:col-span-2">
                    <label for="employment_type" class="font-headline-sm text-body-md text-on-surface">Type of Employment</label>
                    <div class="relative">
                        <select name="employment_type" id="employment_type" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="">Select Employment</option>
                            <option value="Salaried">Salaried</option>
                            <option value="Salaried Doctor">Salaried Doctor</option>
                            <option value="Self Employed Business">Self Employed Business</option>
                            <option value="Self Employed Professional">Self Employed Professional</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Documents & Submission -->
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <div class="flex items-center gap-sm pb-md border-b border-surface-container">
                <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">3</span>
                <h3 class="text-title-lg font-title-lg text-on-surface">Required Documents</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <!-- Photo -->
                <div class="flex flex-col gap-xs">
                    <label for="photo" class="font-headline-sm text-body-md text-on-surface">Upload Your Photo</label>
                    <input type="file" name="photo" id="photo" required accept="image/*" class="w-full bg-surface-container-low border border-transparent rounded-lg p-2 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-container file:text-on-primary-container hover:file:bg-primary/20 cursor-pointer text-on-surface-variant">
                </div>
                <!-- Signature -->
                <div class="flex flex-col gap-xs">
                    <label for="signature" class="font-headline-sm text-body-md text-on-surface">Upload Signature</label>
                    <input type="file" name="signature" id="signature" required accept="image/*" class="w-full bg-surface-container-low border border-transparent rounded-lg p-2 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-container file:text-on-primary-container hover:file:bg-primary/20 cursor-pointer text-on-surface-variant">
                </div>
                <!-- Salary Slip -->
                <div class="flex flex-col gap-xs md:col-span-2">
                    <label for="salary_slip" class="font-headline-sm text-body-md text-on-surface">Upload Salary Slip (Optional)</label>
                    <input type="file" name="salary_slip" id="salary_slip" accept="image/*" class="w-full bg-surface-container-low border border-transparent rounded-lg p-2 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-container file:text-on-primary-container hover:file:bg-primary/20 cursor-pointer text-on-surface-variant">
                </div>
            </div>

            <!-- Agreement -->
            <div class="mt-md bg-surface-container-low p-4 rounded-lg flex gap-3">
                <input type="checkbox" name="info_correct" id="info_correct" required value="1" class="w-5 h-5 mt-0.5 text-primary focus:ring-primary border-outline-variant rounded cursor-pointer shrink-0">
                <label for="info_correct" class="text-sm text-on-surface-variant cursor-pointer">
                    I declare that the information I have provided above is accurate and complete to the best of my knowledge. I authorize the Bank & its representatives to call or SMS me with reference to my loan application.
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end pt-md border-t border-surface-container">
                <button type="submit" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                    Submit Application
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>
        </div>
    </form>
</div>
<!-- // Page Content -->




 <!-- footer -->
@include('footer')
<!-- // footer -->