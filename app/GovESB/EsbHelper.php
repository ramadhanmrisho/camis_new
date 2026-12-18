<?php

namespace App\Helpers;

use DOMDocument;
use DOMException;
use Exception;
use SimpleXMLElement;
use Throwable;
use Log;

class EsbHelper
{

    public static function init($apiCode = null, $requestBody = null, $format = null)
    {
        self::$clientId = config("govesb.client-id");
        self::$clientSecret = config("govesb.client-secret");
        self::$clientPrivateKey = config("govesb.private-key");
        self::$esbPublicKey = config("govesb.esb-public-key");
        self::$esbTokenUrl = env("GOVESB_TOKEN_URL");
        self::$esbEngineUrl = env("GOVESB_ENGINE_URL");
        self::$nidaUserId = "EGA";
        self::$format = "json";
        self::$apiCode = $apiCode;
        self::$requestBody = $requestBody;
    }


    public static $clientPrivateKey;
    public static $esbPublicKey;
    public static $clientId;
    public static $clientSecret;
    public static $esbTokenUrl;
    public static $esbEngineUrl;
    public static $nidaUserId;
    public static $apiCode;
    public static $requestBody;
    public static $format;
    public static $accessToken;

    public function __toString()
    {
        $object = [
            "apiCode" => self::$apiCode,
            "esbBody" => self::$requestBody,
            "format" => self::$format,
            "access_token" => self::$accessToken,
            "clientId" => self::$clientId,
            "clientSecret" => self::$clientSecret,
            "clientPrivateKey" => self::$clientPrivateKey,
            "esbPublicKey" => self::$esbPublicKey,
            "esbTokenUrl" => self::$esbTokenUrl,
            "esbEngineUrl" => self::$esbEngineUrl,
            "nidaUserId" => $this->nidaUserId,
        ];

        return self::jsonEncode($object);
    }

    /**
     * @throws EsbHelperException
     * @throws Exception
     */
    public static function getEsbAccessToken()
    {
        if (!self::$clientId || !self::$clientSecret) {
            throw new EsbHelperException("clientId or clientSecret is null");
        }
        $curl = curl_init();
        $usernamePassword = self::$clientId . ":" . self::$clientSecret;
        curl_setopt_array($curl, array(
            CURLOPT_URL => self::$esbTokenUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => '10',
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'grant_type' => 'client_credentials',
                'client_id' => self::$clientId,
                'client_secret' => self::$clientSecret),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Basic ' . base64_encode($usernamePassword)
            ),
        ));
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error = 'Curl error: ' . curl_error($curl);
        }
        curl_close($curl);

        if (isset($error)) {
            throw new Exception($error);
        }
        $esbTokenResponse = json_decode($response, true);

        if (!array_key_exists("access_token", $esbTokenResponse)) {
            throw new EsbHelperException("Could not get token from GovESB");
        }

        self::$accessToken = $esbTokenResponse["access_token"];

        return $esbTokenResponse;
    }

    /**
     * @throws EsbHelperException
     */
    public static function requestData($apiCode = null, $esbBody = null, $§§§format = null)
    {
        return self::request(self::$esbEngineUrl . "/request", false, false, $apiCode, $esbBody, $format);
    }

    /**
     * @throws EsbHelperException
     */
    public static function requestNida($apiCode = null, $esbBody = null, $format = null)
    {
        return self::request(self::$esbEngineUrl . "/nida-request", true, false, $apiCode, $esbBody, $format);
    }


    /**
     * @throws EsbHelperException
     */
    public static function pushData($apiCode = null, $payload = null, $format = null)
    {
        return self::request(self::$esbEngineUrl . "/push-request", false, true, $apiCode, $payload, $format);
    }

    /**
     * @throws EsbHelperException|DOMxception
     */
    private static function request($esbUrl, $isNidaRequest, $isPushRequest, $apiCode = null, $esbBody = null, $format = null)
    {
        if (!self::$accessToken) {
            self::getEsbAccessToken();
        }
        self::validateRequestParameters($apiCode, $format, $esbBody);
        $esbRequestBody = self::createEsbRequest($isPushRequest, $isNidaRequest ? self::$nidaUserId : null);
        Log::debug('Request ----'.$esbUrl);
        $response = self::esbCurlRequest($esbRequestBody, $esbUrl);
        Log::debug('Response ----'.$response);
        return self::verifyAndGetData($response);
    }

    private static function esbCurlRequest($requestBody, $esbRequestUrl)
    {
        $esbHeaders = ['Authorization: Bearer ' . self::$accessToken,
            'Content-Type: application/' . self::$format];
//        if ($headers) {
//            foreach ($headers as $header => $index) {
//                array_push($esbHeaders, "$header: $index");
//            }
//        }
        Log::debug("request-body".$requestBody);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $esbRequestUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_TIMEOUT => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $requestBody,
            CURLOPT_HTTPHEADER => $esbHeaders,
        ));
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
        curl_setopt($curl, CURLINFO_HEADER_OUT, true);
        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error = 'Curl error: ' . curl_error($curl);
        }
        curl_close($curl);

        if (isset($error)) {
            Log::debug("error".$error);
            return $error;
        }
        Log::debug("curl-response -->".$response);
        return $response;
    }

    /**
     * @throws EsbHelperException|DOMException
     */
    private static function createEsbRequest($isPushRequest = false, $userId = null)
    {
        if (self::$format == DataFormat::json) {
            return self::createJsonRequest($isPushRequest, $userId);
        } else if (self::$format == DataFormat::xml) {
            return self::createXmlRequest($isPushRequest, $userId);
        }
        return null;
    }

    /**
     * @throws EsbHelperException
     * @throws DOMException
     */
    private static function response(bool $success, $data, $format = null)
    {
        if ($format) {
            self::$format = $format;
        }
        if (!self::$format) {
            throw new EsbHelperException("Data format not set");
        }
        if (self::$format == DataFormat::json) {
            return self::createJsonResponse($success, $data, false);
        } else {
            return self::createXmlResponse($success, $data, false);
        }
    }

    /**
     * @throws EsbHelperException|DOMException
     */
    public static function laravelHttpResponse($resp)
    {
        //    Log::debug('*************');
        //    Log::debug("response: ".$resp);
        //    Log::debug('****************');

        return $resp->successful() ? self::successResponse($resp->json(), 'json'): self::failureResponse($resp->json(), 'json');

//        Log::debug('*************');
//        Log::debug($resp);
//        Log::debug('****************');
//
//        // Check if $resp is an object
//        if (is_object($resp)) {
//            // Check if the object has the `successful()` method
//            if (method_exists($resp, 'successful')) {
//                return $resp->successful() ? self::successResponse($resp->json(), 'json') : self::failureResponse($resp->json(), 'json');
//            } else {
//                // Handle the case where `successful()` method doesn't exist
//                return self::failureResponse('Method successful() does not exist on the object', 'json');
//            }
//        } else {
//            // Handle the case where $resp is not an object
//            return self::failureResponse('Invalid response format. Expected an object.', 'json');
//        }



    }

    /**
     * @throws EsbHelperException|DOMException
     */
    public static function successResponse($data, $format = null)
    {
        return self::response(true, $data, $format);
    }

    /**
     * @throws EsbHelperException|DOMException
     */
    public static function failureResponse($message, $format = null)
    {
        return self::response(false, $message, $format);
    }

    /**
     * @throws EsbHelperException
     * @throws DOMException
     */
    private static function createXmlRequest($isPushRequest, $userId)
    {
        $doc = new DOMDocument();
        $esbRequestRoot = $doc->createElement('esbrequest');

        $data = $doc->createElement("data");
        if ($isPushRequest) {
            $data->appendChild($doc->createElement("pushCode", self::$apiCode));
        } else {
            $data->appendChild($doc->createElement("apiCode", self::$apiCode));
        }
        if ($userId) {
            $data->appendChild($doc->createElement("userId", $userId));
        }

        if (self::$requestBody) {
            if (!$this->_isValidXML(self::$requestBody)) {
                throw new EsbHelperException("Invalid xml");
            }
            self::$requestBody = self::$format_xml(self::$requestBody);

            if ($userId) {
                self::$requestBody = "<Payload>" . self::$format_xml(self::$requestBody) . "</Payload>";
            }

            $fragment = $doc->createDocumentFragment();
            $fragment->appendXml("<esbBody>" . self::$requestBody . "</esbBody>");
            $data->appendChild($fragment);
        }
        $esbRequestRoot->appendChild($data);
        $dataString = $data->ownerDocument->saveXML($data, LIBXML_NOEMPTYTAG);
        $signature = self::signPayload($dataString);
        $esbRequestRoot->appendChild($doc->createElement("signature", $signature));
        $doc->appendChild($esbRequestRoot);
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = false;
        return $doc->saveXML($doc->documentElement, LIBXML_NOEMPTYTAG);
    }

    /**
     * @throws EsbHelperException
     */
    private static function createJsonRequest($isPushRequest, $userId)
    {
        $data = [];
        if (self::$requestBody) {
            if (is_string(self::$requestBody)) {
                self::$requestBody = self::jsonDecode(self::$requestBody);
            }

            if (!is_array(self::$requestBody)) {
                throw new EsbHelperException("Invalid esbBody");
            }
        }

        if ($isPushRequest) {
            $data["pushCode"] = self::$apiCode;
        } else {
            $data["apiCode"] = self::$apiCode;
        }
        if ($userId) {
            $data["userId"] = $userId;
            $data["esbBody"] = [
                "Payload" => self::$requestBody
            ];
        } else {
            $data["esbBody"] = self::$requestBody;
        }

        return self::signJsonData($data);
    }

    private static function createJsonResponse($isSuccess, $array, $isAsyncResponse)
    {
        $data["success"] = $isSuccess;
        if (!$isSuccess) {
            if (is_array($array)) {
                $data["esbBody"] = $array;
            }
            if (is_string($array)) {
                $data["message"] = $array;
            }
        } else {
            $data["esbBody"] = $array;
        }
        if ($isAsyncResponse) {
            $data["requestId"] = self::$apiCode;
        }
        return self::signJsonData($data);
    }

    private static function signJsonData($array)
    {
        $data = self::jsonEncode($array);
        $signature = self::signPayload($data);
        $esbRequest = [
            "data" => json_decode($data),
            "signature" => $signature
        ];
        return self::jsonEncode($esbRequest);
    }

    /**
     * @throws EsbHelperException
     * @throws DOMException
     */
    private static function createXmlResponse($isSuccess, $xmlString, $isAsyncResponse)
    {
        if (!is_string($xmlString)) {
            throw new EsbHelperException("Invalid response body, expected xml string or message");
        }
        if ($isSuccess && !$this->_isValidXML($xmlString)) {
            throw new EsbHelperException("Invalid xml");
        }
        $doc = new DOMDocument();
        $esbRequestRoot = $doc->createElement('esbresponse');

        $data = $doc->createElement("data");
        $data->appendChild($doc->createElement("success", $isSuccess ? "true" : "false"));
        if ($isAsyncResponse) {
            $data->appendChild($doc->createElement("requestId", self::$apiCode));
        }
        if (!$isSuccess && !$this->_isValidXML($xmlString)) {
            $data->appendChild($doc->createElement("message", $xmlString));
        } else {
            $xml = self::$format_xml($xmlString);
            $fragment = $doc->createDocumentFragment();
            $fragment->appendXml("<esbBody>" . $xml . "</esbBody>");
            $data->appendChild($fragment);
        }
        $dataString = $data->ownerDocument->saveXML($data, LIBXML_NOEMPTYTAG);
        $signature = self::signPayload($dataString);
        $esbRequestRoot->appendChild($data);
        $esbRequestRoot->appendChild($doc->createElement("signature", $signature));
        $doc->appendChild($esbRequestRoot);
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = false;
        return $doc->saveXML($doc->documentElement, LIBXML_NOEMPTYTAG);
    }

    /**
     * @throws Exception
     */
    public static function verifyAndGetData($esbRequestBody)
    {

        Log::debug("1 ");
        if (self::$format == DataFormat::json) {
            Log::debug("2 ");
            $jsonPayload = EsbHelper::jsonDecode($esbRequestBody);
            // Log::debug($jsonPayload);
            $signature = $jsonPayload["signature"];
//            $signedData = EsbHelper::jsonEncode($data);
            $signedData = self::getSignedPayload($esbRequestBody);
            $data = EsbHelper::jsonDecode($signedData);
        } else {
            $doc = new SimpleXMLElement($esbRequestBody);
            $signature = $doc->signature;
            $signedData = self::format_xml($doc->data->saveXML());
            $data = $signedData;
        }
        Log::debug("Inafika 3 ");
        $valid = self::verifyPayload($signedData, $signature);
        Log::debug("validation check : ".$valid);
//        if ($valid != 1) {
//            return null;
//        }
        Log::debug("after verification function: ".json_encode($data));
        return $data;





    }

    /**
     * @throws EsbHelperException|DOMException
     */
    private static function asyncResponse(bool $success, $data, $requestId = null, $format = null)
    {
        if (!self::$accessToken) {
            $this->getEsbAccessToken();
        }
        $this->validateRequestParameters($requestId, $format, $data);

        if (self::$format == DataFormat::json) {
            $response = $this->createJsonResponse($success, $data, true);
        } else {
            $response = $this->createXmlResponse($success, $data, true);
        }

        return self::esbCurlRequest($response, self::$esbEngineUrl . "/async");
    }

    /**
     * @throws DOMException
     * @throws EsbHelperException
     */
    public static function asyncSuccessResponse($data, $requestId = null, $format = null)
    {
        return $this->asyncResponse(true, $data, $requestId, $format);
    }

    /**
     * @throws DOMException
     * @throws EsbHelperException
     */
    public static function asyncFailureResponse($data, $requestId = null, $format = null)
    {
        return $this->asyncResponse(false, $data, $requestId, $format);
    }


    // UTIL FUNCTIONS
    public static function signPayload($payload, $privateKey = null)
    {
        if ($privateKey) {
            self::$clientPrivateKey = $privateKey;
        }
        $signature = "";
        $privateKey = self::getPrivateKey(self::$clientPrivateKey);
        Log::debug("private-key".self::$clientPrivateKey);
        openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }

    public static function verifyPayload($payload, $signature, $publicKey = null)
    {
        if ($publicKey) {
            self::$esbPublicKey = $publicKey;
        }
        $publicKey = self::getPublicKey(self::$esbPublicKey);
        $signature = base64_decode($signature);
        Log::debug("signature");
        return openssl_verify($payload, $signature, $publicKey, OPENSSL_ALGO_SHA256);
    }

    private static function getPrivateKey($privKey)
    {
        $privKey = "-----BEGIN EC PRIVATE KEY-----\n" . $privKey . "\n-----END EC PRIVATE KEY-----\n";
        return openssl_get_privatekey($privKey);
    }

    private static function getPublicKey($pubKey)
    {
        $pubKey = "-----BEGIN PUBLIC KEY-----\n" . $pubKey . "\n-----END PUBLIC KEY-----\n";
        return openssl_get_publickey($pubKey);
    }

    private static function jsonEncode(array $data)
    {
        return json_encode($data, JSON_UNESCAPED_LINE_TERMINATORS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function jsonDecode(string $data)
    {
        return json_decode($data, true, 512, JSON_UNESCAPED_LINE_TERMINATORS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @throws EsbHelperException
     */
    private static function validateRequestParameters($apiCode, $format, $esbBody)
    {
        if ($apiCode) {
            self::$apiCode = $apiCode;
        }

        if ($esbBody) {
            self::$requestBody = $esbBody;
        }

        if ($format) {
            self::$format = $format;
        }

        if (!self::$apiCode) {
            throw new EsbHelperException("apiCode can not be null");
        }

        if (!self::$format) {
            throw new EsbHelperException("format can not be null");
        }
    }

    private static function _isValidXML($xml)
    {
        $doc = @simplexml_load_string($xml);
        if ($doc) {
            return true; //this is valid
        } else {
            return false; //this is not valid
        }
    }

    function format_xml($xml)
    {
        $sxe = simplexml_load_string($xml);
        $domElement = dom_import_simplexml($sxe);
        $domDocument = $domElement->ownerDocument;
        $domDocument->preserveWhiteSpace = false;
        $domDocument->formatOutput = false;
        $domDocument->loadXML($sxe->asXML(), LIBXML_NOBLANKS); // Fixes newlines omitted by DomNode::appendChild()
        return $domDocument->saveXML($domDocument->documentElement, LIBXML_NOEMPTYTAG);
    }

    /**
     * @param mixed $accessToken
     */
    public static function setAccessToken($accessToken): void
    {
        self::$accessToken = $accessToken;
    }

    /**
     * @param mixed|null $format
     */
    public static function setFormat($format): void
    {
        self::$format = $format;
    }

    /**
     * @param mixed|null $requestBody
     */
    public static function setRequestBody($requestBody): void
    {
        self::$requestBody = $requestBody;
    }

    private static function getSignedPayload($esbPayload)
    {
        $dataStartIndex = strpos($esbPayload, "{", strpos($esbPayload, "data"));
        $dataEndIndex = strripos($esbPayload, ',"signature"');
        return substr($esbPayload, $dataStartIndex, $dataEndIndex-8);
    }
}

abstract class DataFormat
{
    const xml = "xml";
    const json = "json";
}

class EsbHelperException extends Exception
{
    public function __construct($message = "", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
