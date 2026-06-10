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
                  <li class="breadcrumb-item"><a href="#" class="text-white">Transfer</a></li>
                  <!-- <li class="breadcrumb-item active text-white" aria-current="page">
                  Transfer To Other Bank</li> -->
               </ol>
            </nav>
            <!-- animation widget by aayush -->
            
            <div id="sectionA" style="margin:auto">

            <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 

    <dotlottie-player src="https://lottie.host/20c4526c-864f-460b-8e63-85ebf6736d15/GJ3TKMrgid.json" background="transparent" speed="1" style="width: 250px; height: 250px;margin:auto" loop autoplay></dotlottie-player>
            
            <br><br>
            <div>
               <h5 id="animate_text" style="color:red;text-align:center"></h5>
            </div>

            <script>
        const loadingTexts = [
            "TRANSFER FORM SUBMITTED",
            "PLEASE WAIT...........",
            "YOUR TRANSFER DATA IS BEING PROCESSED",
            "ACCOUNT NUMBER VERIFIED",
            "TRANSFER DATA PROCESSED ::: PORTAL OPENED",
            "INITIATING TRANSFER",
            "10% OF TRANSFER COMPLETED",
            "12% OF TRANSFER COMPLETED",
            "15% OF TRANSFER COMPLETED",
            "28% OF TRANSFER COMPLETED",
            "59% OF TRANSFER COMPLETED",
            "99% OF TRANSFER COMPLETED",
            
        ];

        const animate_text = document.getElementById('animate_text');

        const sectionA = document.getElementById('sectionA');
        const sectionB = document.getElementById('sectionB');

        function updateLoadingText(index) {
            animate_text.textContent = loadingTexts[index];
        }

        function updateTextSequentially(index) {
            updateLoadingText(index);
            setTimeout(() => {
                if (index < loadingTexts.length - 1) {
                    updateTextSequentially(index + 1);
                }else
                {
                    
                        window.location.href = 'http://127.0.0.1:8000/online/done';
                     
                }
            }, 2000);
        }

        // Start the animation
        setTimeout(() => {
            updateTextSequentially(0);
        }, 1500);
    </script>

            </div>
            <!-- animation widget by aayush -->

           

          
             
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->

      
   
      
<!-- footer -->
@include('footer')
<!-- // footer -->