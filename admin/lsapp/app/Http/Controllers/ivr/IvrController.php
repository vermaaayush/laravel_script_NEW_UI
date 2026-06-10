<?php

namespace App\Http\Controllers\ivr;

use App\Http\Controllers\Controller;
use DB;
use Session;
use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Twilio\TwiML\VoiceResponse;
use Mail;
use App\Config;
use App\Ivr_message;
use App\ivr_purchase_numbers;
use App\Ivr_Support_number;
use App\CallLog;
use App\BaAccountHolders;
use App\BaUserAccounts;
use App\Ivr_Msg;
use App\BaTransactions;
use App\Http\Controllers\ivr\IvrLanguageController;


class IvrController extends Controller
{
	
	public function index(Request $request){
		
		$response = new VoiceResponse();	
		$input = $request->all();
			
		$dataArray['callerid']     = $input['CallSid'];
		$dataArray['accountid']    = $input['AccountSid'];
		$dataArray['callfrom']     = $input['From'];
		$dataArray['callto']       = $input['To'];
		$dataArray['callstatus']   = $input['CallStatus'];
		$dataArray['apiversion']   = $input['ApiVersion'];
		$dataArray['direction']    = $input['Direction'];
		$dataArray['fromcity']     = $input['FromCity'];
		$dataArray['fromstate']    = $input['FromState'];
		$dataArray['fromzip']      = $input['FromZip'];
		$dataArray['fromcountry']  = $input['FromCountry'];
		$dataArray['tocity']       = $input['ToCity'];
		$dataArray['tostate']      = $input['ToState'];
		$dataArray['tozip']        = $input['ToZip'];
		$dataArray['tocountry']    = $input['ToCountry'];
		
		CallLog::create($dataArray);
		
		$Settings       = Config::get();
	    $ivrs       = Config::get();
		$ivr_url = $ivrs[0]->ivr_url;
		 
	    $language       = $Settings[0]['ivr_lang'];
        $default_bank = $Settings[0]['bank_name'];
		$languages      = explode(',',$language);
		
		$ivrBankData = DB::table('ivr_bank_name')->first();
      
        $response->play('https://".$config[0]->bank_url."/admin/images/pp2.mp3', ['loop' => 2]);

        
        if ($ivrBankData) 
        {
             $gatherCustomerID = $response->gather(['action' => $ivr_url.'/handle_customer_id', 'method' => 'GET']);
             $gatherCustomerID->say('Please enter your customer ID, followed by the pound key.');
            
        }
        else{
  
          

         $enabledLanguages = DB::table('language_control')
         ->where('status', 1)
         ->whereIn('language', ['English', 'Spanish', 'German', 'Italian']) // Use proper case
         ->pluck('language'); // Get only the language names

         if (strcasecmp(trim($default_bank), 'BANCO ALIADO PANAMA') === 0) {
             $response->say('Welcome to', ['voice' => 'alice', 'language' => 'en-US']);
             $response->say('Banco Aliado Panama.', ['voice' => 'Polly.Lupe', 'language' => 'es-MX']);
         } else {
             $response->say('Welcome to '.$default_bank, ['voice' => 'alice', 'language' => 'en-US']);
         }
         $gather = $response->gather(['action' => $ivr_url.'/handle-language-input', 'method' => 'GET']);

         foreach ($enabledLanguages as $lang) {
    if ($lang == 'English') {
        $gather->say('If you want to listen in English, Please Press 1', ['voice' => 'alice', 'language' => 'en']);
    }
    if ($lang == 'Spanish') {
        $gather->say('Si desea hablar en español, presione 2', ['voice' => 'alice', 'language' => 'es-ES']);
    }
    if ($lang == 'German') {
        $gather->say('Wenn Sie auf DEUTSCH sprechen möchten, drücken Sie 3', ['voice' => 'alice', 'language' => 'de-DE']);
    }
    if ($lang == 'Italian') {
        $gather->say('Se vuoi parlare in ITALIANO, premi 4', ['voice' => 'alice', 'language' => 'it']);
    }
}

		
        }
		
		$response->say("Sorry, I didn't get your response");
		
		echo $response;
		
	}

    public function handle_customer_id(Request $request){
		
		
		$Settings       = Config::get();
	    $ivrs       = Config::get();
		$ivr_url = $ivrs[0]->ivr_url;
		 
	    $language       = $Settings[0]['ivr_lang'];
        $default_bank = $Settings[0]['bank_name'];
		$languages      = explode(',',$language);

    
        $response = new VoiceResponse();

   		$LanguageController = new IvrLanguageController();
		$input 			    = $request->all();

        $enteredCustomerID = $input['Digits'] ?? null;	
        
        $xxt = DB::table('ba_account_holders')->where('customer_id', $enteredCustomerID)->first();

        if ($xxt) {
		$ivrBankData = DB::table('ivr_bank_name')->where('customer_id', $enteredCustomerID)->first();      
		
		if ($ivrBankData) {
			$customerBankName = $ivrBankData->bank_name;
		} else {
			$customerBankName = $default_bank;
		}
        
        session(['enteredCustomerID' => $enteredCustomerID]);
        
        $enabledLanguages = DB::table('language_control')
         ->where('status', 1)
         ->whereIn('language', ['English', 'Spanish', 'German', 'Italian']) // Use proper case
         ->pluck('language'); // Get only the language names

         if (strcasecmp(trim($customerBankName), 'BANCO ALIADO PANAMA') === 0) {
             $response->say('Welcome to', ['voice' => 'alice', 'language' => 'en-US']);
             $response->say('Banco Aliado Panama.', ['voice' => 'Polly.Lupe', 'language' => 'es-MX']);
         } else {
             $response->say('Welcome to '.$customerBankName, ['voice' => 'alice', 'language' => 'en-US']);
         }
         $gather = $response->gather(['action' => $ivr_url.'/handle-language-input', 'method' => 'GET']);

         foreach ($enabledLanguages as $lang) {
    if ($lang == 'English') {
        $gather->say('If you want to listen in English, Please Press 1', ['voice' => 'alice', 'language' => 'en']);
    }
    if ($lang == 'Spanish') {
        $gather->say('Si desea hablar en español, presione 2', ['voice' => 'alice', 'language' => 'es-ES']);
    }
    if ($lang == 'German') {
        $gather->say('Wenn Sie auf DEUTSCH sprechen möchten, drücken Sie 3', ['voice' => 'alice', 'language' => 'de-DE']);
    }
    if ($lang == 'Italian') {
        $gather->say('Se vuoi parlare in ITALIANO, premi 4', ['voice' => 'alice', 'language' => 'it']);
    }
}
        
        } else {
      
            $gather = $response->gather(['action' => $ivr_url.'/handle_customer_id', 'method' => 'GET','finishOnKey'=>'#']);
			$gather->say('Invalid customer ID', ['voice' => 'alice','language' => 'en']);
			$gather->say('Please re-enter customer ID', ['voice' => 'alice','language' => 'en']);
			$response->say($LanguageController->index('en','dontGetResponse'), ['voice' => 'alice','language' => 'en']);	

        }
        

        
		
		echo $response;


        
 }
	
	public function handle_language_input(Request $request){
		
		$response 		    = new VoiceResponse();	
		$LanguageController = new IvrLanguageController();
		$input 			    = $request->all();	

		$access_onoff = DB::select('select * from configs');
	

		$ivrs       = Config::get();
		$ivr_url = $ivrs[0]->ivr_url;

		$selectedOption    = $input['Digits'];
       
            
		if($selectedOption == 1){ $language = 'en'; }
		else if($selectedOption == 2){ $language = 'es-ES'; }
		else if($selectedOption == 3){ $language = 'de-DE'; }
		else if($selectedOption == 4){ $language = 'it'; }
		
		else{ $language = 'en'; }
				
		for ($i=1; $i<=3; $i++) {


			if($access_onoff[0]->access_token_status==1)
			{
				$gather = $response->gather(['action' => $ivr_url.'/access_token/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
			    $gather->say('Please enter your Access Token', ['voice' => 'alice','language' => $language]);
			
			    $response->say($LanguageController->index($language,'dontGetResponse'), ['voice' => 'alice','language' => $language]);

			}
			else
			{
				$gather = $response->gather(['action' => $ivr_url.'/handle-input/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
			    $gather->say($LanguageController->index($language,'handle1'), ['voice' => 'alice','language' => $language]);
			    $gather->say($LanguageController->index($language,'handle2'), ['voice' => 'alice','language' => $language]);
			    $response->say($LanguageController->index($language,'dontGetResponse'), ['voice' => 'alice','language' => $language]);	

			}
			
			
		}
		$response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);
		$response->hangup();
		
		echo $response;
	
	}


	public function access_token($language,Request $request){
		
		$response 		    = new VoiceResponse();	
		$LanguageController = new IvrLanguageController();
		$input 			    = $request->all();	
		$selectedOption     = $input['Digits'];
		$a_token =  $selectedOption;
		$Access_token      = DB::table('access_token')->where('token', $a_token);
		$token_status= DB::table('access_token')->where('token', $a_token)->get();
		$ivrs       = Config::get();
        $ivr_url = $ivrs[0]->ivr_url;


		
		
		if($Access_token->exists()){	
			
		    if($token_status[0]->status==1)
			{
			for ($i=1; $i<=3; $i++) {
			
				$gather = $response->gather(['action' => $ivr_url.'/handle-input/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
				$gather->say($LanguageController->index($language,'handle1'), ['voice' => 'alice','language' => $language]);
				$gather->say($LanguageController->index($language,'handle2'), ['voice' => 'alice','language' => $language]);
				$response->say($LanguageController->index($language,'dontGetResponse'), ['voice' => 'alice','language' => $language]);	
			}
			$response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);
			$response->hangup();
		    }
			else
			{
				
				
					$gather = $response->gather(['action' => $ivr_url.'/access_token/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
					$gather->say($token_status[0]->msg, ['voice' => 'alice','language' => $language]);
					
					
					
					
					
                        
			}
		}else{		
			for ($i=1; $i<=3; $i++) {
				
			$gather = $response->gather(['action' => $ivr_url.'/access_token/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
			$gather->say('The Access token is invalid', ['voice' => 'alice','language' => $language]);
			$gather->say('Please re-enter your Access Token', ['voice' => 'alice','language' => $language]);
			$response->say($LanguageController->index($language,'dontGetResponse'), ['voice' => 'alice','language' => $language]);	
			}
			$response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);			
		}
		echo $response;
		exit;
	}
	
	public function handle_input($language,Request $request){
		\Log::info('Entered Customer ID: hello dear');
		$response 		    = new VoiceResponse();	
		$LanguageController = new IvrLanguageController();
		$Settings            = Config::get();
		$input 			    = $request->all();	
        $selectedOption     = $input['Digits'];
        $ivrs       = Config::get();
        $ivr_url = $ivrs[0]->ivr_url;
        
		if($selectedOption == 1){
$enteredCustomerID = session('enteredCustomerID');
\Log::info('Entered Customer ID: ' . $enteredCustomerID);
if ($enteredCustomerID) {
    // If the customer ID is already available in the session, redirect the user immediately
     return redirect()->route('customerID-login', ['lang' => $language]);

} else {
    // If the customer ID is not available in the session, proceed with the loop to gather input
    for ($i = 1; $i <= 3; $i++) {
        $gather = $response->gather(['action' => $ivr_url.'/customerID-login/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
        $gather->say($LanguageController->index($language,'handle3'), ['voice' => 'alice','language' => $language]);
        $response->say($LanguageController->index($language,'dontGetResponse'), ['voice' => 'alice','language' => $language]);
    }

    // If the loop completes without the user providing the customer ID, inform the user about the limit.
    $response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);
    $response->hangup();
}

		}elseif($selectedOption == 2){

				$response->say($LanguageController->index($language,'handle4'), ['voice' => 'alice','language' => $language]);			
				$gather = $response->gather(['action' => $ivr_url.'/handle-input-mapped/'.$language, 'method' => 'GET','finishOnKey'=>'#','numDigits'=>4]);
				$gather->say($LanguageController->index($language,'handle5').$Settings[0]['bank_name'], ['voice' => 'alice','language' => $language]);
				$gather->say($LanguageController->index($language,'handle6'), ['voice' => 'alice','language' => $language]);
				
				if($Settings[0]['admin_support_phone']!=''){
												
					$response->say($LanguageController->index($language,'handle7'), ['voice' => 'alice','language' => $language]);
					$response->say($LanguageController->index($language,'handle8'), ['voice' => 'alice','language' => $language]);
					$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);
				//	$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
				//	$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');		
					$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);		
					$response->dial($Settings[0]['admin_support_phone']);
				}else{
					$response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);
				}
				$response->hangup();
			
		}else{
					
				$this->handle_not_get_response($language,$response);	
		}
		
		echo $response;
		exit;
	
	}
	   	
   	public function handle_input_mapped($language,Request $request){
		
		$response 		    = new VoiceResponse();	
		$LanguageController = new IvrLanguageController();
		$input 			    = $request->all();	
		$selectedOption     = $input['Digits'];
		$SupportNumbers     = Ivr_Support_number::where('ext_number',$selectedOption)->get();
		 $ivrs       = Config::get();
        $ivr_url = $ivrs[0]->ivr_url;

		
		if($SupportNumbers->count()){
	
			$response->say($LanguageController->index($language,'handle8'), ['voice' => 'alice','language' => $language]);
			$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);
		//	$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
		//	$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
			$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);			
			$response->dial($SupportNumbers[0]['support_number']);
			$response->hangup();				
		}else{
			
			$response->say($LanguageController->index($language,'handle_map'), ['voice' => 'alice','language' => $language]);
			for ($i=1; $i<=2; $i++) {
				
				$gather = $response->gather(['action' => $ivr_url.'/handle-input-mapped-1/'.$language, 'method' => 'GET','finishOnKey'=>'#']);
				$gather->say($LanguageController->index($language,'handle_map2'), ['voice' => 'alice','language' => $language]);
				$response->say($LanguageController->index($language,'dontGetResponse'), ['voice' => 'alice','language' => $language]);
			}
			$response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);	
			$response->hangup();	
		}
		echo $response;
		exit;
		
	}
	
	public function handle_input_mapped_1($language,Request $request){
		
		$response 		    = new VoiceResponse();	
		$LanguageController = new IvrLanguageController();
		$input 			    = $request->all();	
		$selectedOption     = $input['Digits'];
		$SupportNumbers     = Ivr_Support_number::where('ext_number',$selectedOption)->get();
		$Settings           = Config::get();

		
		if($SupportNumbers->count()){
	
			$response->say($LanguageController->index($language,'handle8'), ['voice' => 'alice','language' => $language]);
			$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);
			$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
			$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
			$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);			
			$response->dial($SupportNumbers[0]['support_number']);
			$response->hangup();				
		}else{
			
			if($Settings[0]['admin_support_phone']!=''){
												
				$response->say($LanguageController->index($language,'handle7'), ['voice' => 'alice','language' => $language]);
				$response->say($LanguageController->index($language,'handle8'), ['voice' => 'alice','language' => $language]);
				$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);
				$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
				$response->play('https://dubaiallier.ae/tele/ivr/includes/pp.wav');	
				$response->say($LanguageController->index($language,'handle9'), ['voice' => 'alice','language' => $language]);			
				$response->dial($Settings[0]['admin_support_phone']);
			}else{
				$response->say($LanguageController->index($language,'ExceedLimit'), ['voice' => 'alice','language' => $language]);
			}
			$response->hangup();
		}
		echo $response;
		exit;
		
	}
	
	public function handle_not_get_response($language,$response){
		
		$ivrs       = Config::get();
        $ivr_url = $ivrs[0]->ivr_url;
        
		$gather = $response->gather(['action' => $ivr_url.'/handle-input', 'method' => 'GET','finishOnKey'=>'#']);
		$gather->say($LanguageController->index($language,'invalidInput'), ['voice' => 'alice','language' => $language]);
		$gather->say($LanguageController->index($language,'handle1'), ['voice' => 'alice','language' => $language]);
		$gather->say($LanguageController->index($language,'handle2'), ['voice' => 'alice','language' => $language]);
		echo $response;
		exit;
		
	}
 
	public function ivr_status(Request $request){
	    
	    $input 			    = $request->all();
		
		$dataArray['callerid']     = $input['CallSid'];
		$dataArray['accountid']    = $input['AccountSid'];
		$dataArray['callfrom']     = $input['From'];
		$dataArray['callto']       = $input['To'];
		$dataArray['callstatus']   = $input['CallStatus'];
		$dataArray['apiversion']   = $input['ApiVersion'];
		$dataArray['direction']    = $input['Direction'];
		$dataArray['fromcity']     = $input['FromCity'];
		$dataArray['fromstate']    = $input['FromState'];
		$dataArray['fromzip']      = $input['FromZip'];
		$dataArray['fromcountry']  = $input['FromCountry'];
		$dataArray['tocity']       = $input['ToCity'];
		$dataArray['tostate']      = $input['ToState'];
		$dataArray['tozip']        = $input['ToZip'];
		$dataArray['tocountry']    = $input['ToCountry'];
		

		CallLog::where('callerid',$input['CallSid'])->update($dataArray);
		
		echo 'done'; exit;
	}
		
	public function ivr_fail(Request $request){
		
		$response 		    = new VoiceResponse();	
		$response->say('Sorry for any inconvenience, system temporarily down for maintenance reason please try again after some time. Thank you', ['voice' => 'alice','language' =>'en-US']);
		echo $response;
		exit;
		
	}

		
}
