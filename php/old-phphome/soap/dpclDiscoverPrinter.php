<?php
// <complexType name="DiscoverPrinterInput">
//  <sequence>
//      <element name="includeActions" type="xsd:boolean" minOccurs="1" maxOccurs="1" />
//      <any processContents="lax" minOccurs="0" maxOccurs="unbounded" />
//  </sequence>
//  <anyAttribute processContents="lax" />
// </complexType>

class DiscoverPrinterInput
{
    public $includeActions; // boolean
    public $any; // <anyXML>
}

class DiscoverPrinter
{
    public $discoverPrinterInput;
}

$client_options = array('soap_version' => SOAP_1_2, 'trace' => TRUE);
$client = new SoapClient("http://172.16.3.88/dpcl.wsdl", $client_options);

print_r($client->__getTypes());
print_r($client->__getFunctions());

$client->__setLocation("http://172.16.3.88:9100");

$discoverPrinter = new DiscoverPrinter();
$client->DiscoverPrinter(array($discoverPrinter));

?>


