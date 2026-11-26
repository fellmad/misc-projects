<?php 
//$client = new SoapClient("http://localhost/php/soap/stockquote.wsdl");	// caused HANG

$client = new SoapClient("http://127.0.0.1/php/soap/stockquote.wsdl");
$client->__setLocation("http://127.0.0.1/php/soap/stockquoteserver.php");

print_r($client->__getTypes());
print_r($client->__getFunctions());
print($client->getQuote("ibm")); 

?> 

