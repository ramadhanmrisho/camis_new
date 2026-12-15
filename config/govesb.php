<?php
   if(env('APP_ENV') == 'local') {
       return [
           "private-key" => env('GOVESB_LOCAL_PRIVATE_KEY'),
           "public-key" => env('GOVESB_LOCAL_PUBLIC_KEY'),
           "esb-public-key" => env('GOVESB_LOCAL_ESB_PUBLIC_KEY'),
           "client-id" => env('GOVESB_LOCAL_CLIENT_ID'),
           "client-secret" => env('GOVESB_LOCAL_CLIENT_SECRET'),
           "nida-user-id" => env('GOVESB_LOCAL_NIDA_USER_ID'),
           "esb-domain" => "https://esbdemo.gov.go.tz" ,

           "review_connection_code" => env('GOVESB_LOCAL_REVIEW_CONNECTION_CODE'),
           "verification_connection_code" => env('GOVESB_LOCAL_VERIFICATION_CONNECTION_CODE')
       ];
   }else{
       return [
           "private-key" => env('GOVESB_PRIVATE_KEY'),
           "public-key" => env('GOVESB_PUBLIC_KEY'),
           "esb-public-key" => env('GOVESB_ESB_PUBLIC_KEY'),
           "client-id" => env('GOVESB_CLIENT_ID'),
           "client-secret" => env('GOVESB_CLIENT_SECRET'),
           "nida-user-id" => env('GOVESB_NIDA_USER_ID'),
           "esb-domain" => "https://govesb.gov.go.tz" ,

           "review_connection_code" => env('GOVESB_REVIEW_CONNECTION_CODE'),
           "verification_connection_code" => env('GOVESB_VERIFICATION_CONNECTION_CODE')
       ];
   }

