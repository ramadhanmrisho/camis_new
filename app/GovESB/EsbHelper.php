<?php

namespace App\GovEsb;

use App\GovEsb\ArrayToXml;

class EsbHelper
{
    public static function getEsbAccessToken($clientId, $clientSecret, $esbTokenUrl)
    {
        $curl = curl_init();
        $usernamePassword = $clientId . ":" . $clientSecret;
        curl_setopt_array($curl, array(
            CURLOPT_URL => $esbTokenUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => '10',
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'grant_type' => 'client_credentials',
                'client_id' => $clientId,
                'client_secret' => $clientSecret),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Basic ' . base64_encode($usernamePassword) . ''
            ),
        ));

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error = 'Curl error: ' . curl_error($curl);
        }
        curl_close($curl);

        if (isset($error)) {
            return $error;
        }
        return json_decode($response, true);
    }

    public static function pushRequest($apiCode, $accessToken, $payload, $format, $privateKey, $esbRequestUrl,$esbPublicKey)
    {
        $esbRequestBody = EsbHelper::createEsbRequest($apiCode, $accessToken, $payload, $privateKey, $format,true, null);

        $response = self::esbCurlRequest($esbRequestBody, $accessToken, $format, $esbRequestUrl);

        return self::verifyAndGetData($response, $format, $esbPublicKey);
    }

    /*
     * Returns payload with the following format(the ones marked with '*' are always present
     * ["success"]* = true/false
     * ["requestId"]* = govesb's requestid reference
     * ["esbBody"]* = expected response from esb(main payload)
     * ["message"] = if 'success' is false, the producer will provide a message of why the request failed, i.e invalid NIN,nin not found etc
     * ["validationErrors"] = string array of all failed request parameters validation, i.e NIN must contain 20 characters, invalid email, vote_code is required etc
     * ["errors"] = contains an array of integer that represent GovEsb error codes
     *
     *
     * Return null if payload's signature validation fails
     * */
    public static function esbRequest($apiCode, $accessToken, $payload, $format, $privateKey, $esbRequestUrl,$esbPublicKey, $userId=null)
    {
        $esbRequestBody = EsbHelper::createEsbRequest($apiCode, $accessToken, $payload, $privateKey, $format,false, $userId);

        $response = self::esbCurlRequest($esbRequestBody, $accessToken, $format, $esbRequestUrl);

        return self::verifyAndGetData($response, $format, $esbPublicKey);
    }

    public static function verifyAndGetData($esbRequestBody, $format, $esbPublicKey)
    {
        if ($format == DataFormat::json) {
            $jsonPayload = EsbHelper::jsonDecode($esbRequestBody);
            $data = $jsonPayload["data"];
            $signature = $jsonPayload["signature"];

            $signedData = EsbHelper::jsonEncode($data);
        } else {
            $array = json_decode(json_encode((array)simplexml_load_string($esbRequestBody)), true);
            $data = $array["data"];
            $signedData = EsbHelper::convertToXml($data, "data");
            $signature = $array["signature"];
        }

        $valid = EsbHelper::verifyPayload($signedData, $signature, $esbPublicKey);

        if ($valid==-1) {
            return null;
        }

        return $data;
    }

    public static function esbCurlRequest($requestBody, $accessToken, $format, $esbRequestUrl)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $esbRequestUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_TIMEOUT => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $requestBody,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/' . $format
            ),
        ));
        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error = 'Curl error: ' . curl_error($curl);
        }
        curl_close($curl);

        if (isset($error)) {
            return $error;
        }

        return $response;
    }

    public static function createEsbRequest($apiCode, $accessToken, $payload, $privateKey, $format,  $isPushRequest = false, $userId = null)
    {
        $esbRequest = "";
        $data = [];
        if ($payload){
            $data["esbBody"] = $payload;
        }
        if ($isPushRequest){
            $data["pushCode"] = $apiCode;
        } else {
            $data["apiCode"] = $apiCode;
        }
        if ($userId){
            $data["userId"] = $userId;
            $data["esbBody"] = [
                "Payload" => $payload
            ];
        }
        if ($format == DataFormat::json) {
            $esbRequest = self::getJsonPayload($data, $privateKey);
        } else if ($format == DataFormat::xml) {
            $esbRequest = self::getXmlPayload($data, $privateKey, 'esbrequest');
        }
        return $esbRequest;
    }

    public static function esbResponse(bool $success, $data, $privateKey, $format)
    {
        $payload["success"] = $success;
        if ($success) {
            $payload["esbBody"] = $data;
        } else {
            $payload["message"] = $data;
        }
        if ($format == DataFormat::json) {
            $response = self::getJsonPayload($payload, $privateKey);
        } else {
            $response = self::getXmlPayload($payload, $privateKey, 'esbresponse');
        }

        return $response;
    }

    public static function successResponse(array $data, $privateKey, $format)
    {
        return self::esbResponse(true, $data, $privateKey, $format);
    }

    public static function failureResponse($message, $privateKey, $format)
    {
        return self::esbResponse(false, $message, $privateKey, $format);
    }

    public static function esbAsyncResponse(bool $success, $requestId, $data, $privateKey, $format, $accessToken, $esbRequestUrl)
    {
        $payload["success"] = $success;
        $payload["requestId"] = $requestId;
        if ($success) {
            $payload["esbBody"] = $data;
        } else {
            $payload["message"] = $data;
        }
        if ($format == DataFormat::json) {
            $response = self::getJsonPayload($payload, $privateKey);
        } else {
            $response = self::getXmlPayload($payload, $privateKey, 'esbresponse');
        }

        return self::esbCurlRequest($response, $accessToken, $format, $esbRequestUrl);
    }

    public static function asyncSuccessResponse($requestId, $payload, $privateKey, $format, $accessToken, $esbRequestUrl)
    {
        return self::esbAsyncResponse(true, $requestId, $payload, $privateKey, $format, $accessToken, $esbRequestUrl);
    }

    public static function asyncFailureResponse($requestId, $payload, $privateKey, $format, $accessToken, $esbRequestUrl)
    {
        return self::esbAsyncResponse(false, $requestId, $payload, $privateKey, $format, $accessToken, $esbRequestUrl);
    }

    public static function getXmlPayload(array $data, $privateKey, $payloadRootName)
    {
        $dataXml = self::convertToXml($data, 'data');
        $signature = EsbHelper::signPayload($dataXml, $privateKey);
        $payload = [
            "data" => $data,
            "signature" => $signature
        ];
        return self::convertToXml($payload, $payloadRootName);
    }

    public static function getJsonPayload(array $data, $privateKey)
    {
        $data = self::jsonEncode($data);
        $signature = EsbHelper::signPayload($data, $privateKey);
        $esbRequest = [
            "data" => json_decode($data),
            "signature" => $signature
        ];
        $esbRequest = self::jsonEncode($esbRequest);
        return $esbRequest;
    }

    public static function signPayload($payload, $key)
    {
        $signature = "";
        $privateKey = EsbHelper::getPrivateKey($key);
        openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }

    public static function verifyPayload($payload, $signature, $publicKey)
    {
        $publicKey = EsbHelper::getPublicKey($publicKey);
        $signature = base64_decode($signature);
        return openssl_verify($payload, $signature, $publicKey, OPENSSL_ALGO_SHA256);
    }

    static function getPrivateKey($privKey)
    {
        $privKey = "-----BEGIN EC PRIVATE KEY-----\n" . $privKey . "\n-----END EC PRIVATE KEY-----\n";
        return openssl_get_privatekey($privKey);
    }

    static function getPublicKey($pubKey)
    {
        $pubKey = "-----BEGIN PUBLIC KEY-----\n" . $pubKey . "\n-----END PUBLIC KEY-----\n";
        return openssl_get_publickey($pubKey);
    }

    static function convertToXml($array, $rootElement, $xml = null)
    {
        $xml = new ArrayToXml($array, $rootElement);
        return $xml->dropXmlDeclaration()->toXml();
    }

    public static function jsonEncode(array $data)
    {
        return json_encode($data, JSON_UNESCAPED_LINE_TERMINATORS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function jsonDecode(string $data)
    {
        return json_decode($data, true, 512, JSON_UNESCAPED_LINE_TERMINATORS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
