<?php
$wsdl_url = "http://www.herongyang.com/Service/GetStockPrice_WSDL_11_SOAP_11_RPC.wsdl";
$client = new SoapClient($wsdl_url, array('trace' => TRUE));
print_r($client->__getTypes());
print_r($client->__getFunctions());
?>

